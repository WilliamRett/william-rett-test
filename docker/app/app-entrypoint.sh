#!/usr/bin/env sh
set -e

log() { printf '%s %s\n' "[entrypoint]" "$*"; }

APP_ROOT="/var/www/html"
DB_HOST="${DB_HOST:-db}"
DB_PORT="${DB_PORT:-5432}"

cd "$APP_ROOT"

mkdir -p storage/framework/{cache,data,sessions,testing,views} bootstrap/cache storage/logs
: > storage/logs/laravel.log || true

if [ ! -f .env ] && [ -f .env.example ]; then
  log "Criando .env a partir de .env.example"
  cp .env.example .env
fi

if ! grep -q "^APP_KEY=" .env || [ -z "$(grep '^APP_KEY=' .env | cut -d= -f2)" ]; then
  log "Gerando APP_KEY"
  php artisan key:generate --force || true
fi

if [ ! -f vendor/autoload.php ] && [ -f composer.json ]; then
  log "Instalando dependências (composer install)"
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if [ "${INSTALL_LIVEWIRE:-false}" = "true" ]; then
  if ! test -f vendor/livewire/livewire/composer.json; then
    log "Instalando Livewire (^3)"
    composer require livewire/livewire:^3 || true
  fi
fi

if [ "$(id -u)" = "0" ]; then
  log "Ajustando dono para www-data em storage/ e bootstrap/cache"
  chown -R www-data:www-data storage bootstrap/cache || true
fi
log "Ajustando permissões (ug+rwX) em storage/ e bootstrap/cache"
chmod -R ug+rwX storage bootstrap/cache || true

log "Aguardando DB em ${DB_HOST}:${DB_PORT}..."
ATTEMPTS=0
until nc -z "$DB_HOST" "$DB_PORT" >/dev/null 2>&1; do
  ATTEMPTS=$((ATTEMPTS+1))
  if [ "$ATTEMPTS" -gt 60 ]; then
    log "DB indisponível após 60 tentativas — abortando"
    exit 1
  fi
  sleep 1
done
log "DB OK"

log "Executando migrations (--force)"
php artisan migrate --force --seed || true

if [ "${SEED_ON_EVERY_START:-false}" = "true" ]; then
  log "Executando seed (sempre)"
  php artisan db:seed --force || true
else
  if [ ! -f storage/app/.seeded ]; then
    log "Executando seed (primeira vez)"
    php artisan db:seed --force || true
    mkdir -p storage/app && touch storage/app/.seeded || true
  else
    log "Seed já executado anteriormente (sentinela presente)"
  fi
fi

log "Otimizando caches e criando storage:link"
php artisan optimize || true
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true
php artisan storage:link || true

log "Inicialização concluída — iniciando processo: $*"
exec "$@"
