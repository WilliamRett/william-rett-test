# Catálogo – Laravel + Livewire

Busca com **filtros combinados** (Nome **∧** Categorias **∧** Marcas), paginação, parâmetros persistentes (query string) e UI com Bootstrap.

![PHP](https://img.shields.io/badge/PHP-8.3-777BB3?logo=php)
![Laravel](https://img.shields.io/badge/Laravel-11-F9322C?logo=laravel)
![Livewire](https://img.shields.io/badge/Livewire-3-7E22CE)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-4169E1?logo=postgresql)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap)

---

## ✨ Funcionalidades

- Filtro por **nome do produto** (`LIKE/ILIKE`)
- Seleção de **múltiplas categorias** e **múltiplas marcas**
- Filtros **combinados** (Nome **E** Categoria **E** Marca)
- Parâmetros **persistentes** na URL (voltam após refresh)
- Botão **“Limpar filtros”**
- Paginação **Bootstrap 5**
- Seed de dados **100% via factories** (Brand/Category/Product)
- Testes de **feature** com Livewire

---

## 🧱 Stack

- **Laravel 11**, **PHP 8.3**
- **Livewire 3**
- **Bootstrap 5**
- **PostgreSQL 16**
- **Docker Compose** (Nginx + PHP-FPM + Postgres)

---

## 🚀 Quickstart (Docker – recomendado)

> **Requisitos:** Docker e Docker Compose instalados.

```bash
# subir containers (app, web, db)
docker compose up -d --build

# acompanhar o boot (instala deps, gera APP_KEY, aguarda DB, migrate, seed)
docker compose logs -f app
