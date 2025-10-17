<div>
  {{-- Cabeçalho --}}
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h1 class="h3 page-title mb-1">Catálogo</h1>
      <p class="muted mb-0">Refine pelos filtros ao lado ou pesquise por <strong>nome</strong>, <strong>categoria</strong> e <strong>marca</strong>.</p>
    </div>
    <button type="button" class="btn btn-outline-secondary" wire:click="clearFilters">
      <i class="bi bi-x-circle me-1"></i> Limpar filtros
    </button>
  </div>

  {{-- Busca principal --}}
  <div class="position-relative search-pill mb-3">
    <i class="bi bi-search"></i>
    <input type="text" class="form-control" placeholder="Buscar por nome do produto..."
           wire:model.live.debounce.300ms="search">
  </div>

  {{-- Chips de filtros ativos --}}
  @if($search || $selectedCategories || $selectedBrands)
    <div class="d-flex flex-wrap gap-2 mb-3">
      @if($search)
        <span class="chip">
          Nome: “{{ $search }}”
          <i class="bi bi-x" wire:click="removeSearch" title="Remover"></i>
        </span>
      @endif
      @foreach($allCategories->whereIn('id', $selectedCategories) as $c)
        <span class="chip">
          Categoria: {{ $c->name }}
          <i class="bi bi-x" wire:click="removeCategory({{ $c->id }})" title="Remover"></i>
        </span>
      @endforeach
      @foreach($allBrands->whereIn('id', $selectedBrands) as $b)
        <span class="chip">
          Marca: {{ $b->name }}
          <i class="bi bi-x" wire:click="removeBrand({{ $b->id }})" title="Remover"></i>
        </span>
      @endforeach
    </div>
  @endif

  <div class="row g-4">
    <aside class="col-12 col-lg-3">
      <div class="filter-panel mb-3">
        <div class="filter-header">
          <span>Categorias</span>
          <a class="small text-decoration-none" href="#" wire:click.prevent="clearCategories">limpar</a>
        </div>
        <div class="filter-body">
          <input type="text" class="form-control form-control-sm mb-2"
                 placeholder="Filtrar categorias..."
                 wire:model.live.debounce.300ms="categoryQuery">
          <div class="filter-scroll">
            @foreach($allCategories->filter(fn($c) => $categoryQuery === '' ||
                    str_contains(mb_strtolower($c->name), mb_strtolower($categoryQuery))) as $c)
              <div class="form-check mb-1">
                <input class="form-check-input" type="checkbox" id="cat-{{ $c->id }}"
                       value="{{ $c->id }}" wire:model.live="selectedCategories">
                <label class="form-check-label" for="cat-{{ $c->id }}">{{ $c->name }}</label>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      {{-- Marcas --}}
      <div class="filter-panel">
        <div class="filter-header">
          <span>Marcas</span>
          <a class="small text-decoration-none" href="#" wire:click.prevent="clearBrands">limpar</a>
        </div>
        <div class="filter-body">
          <input type="text" class="form-control form-control-sm mb-2"
                 placeholder="Filtrar marcas..."
                 wire:model.live.debounce.300ms="brandQuery">
          <div class="filter-scroll">
            @foreach($allBrands->filter(fn($b) => $brandQuery === '' ||
                    str_contains(mb_strtolower($b->name), mb_strtolower($brandQuery))) as $b)
              <div class="form-check mb-1">
                <input class="form-check-input" type="checkbox" id="brand-{{ $b->id }}"
                       value="{{ $b->id }}" wire:model.live="selectedBrands">
                <label class="form-check-label" for="brand-{{ $b->id }}">{{ $b->name }}</label>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </aside>

    {{-- Grid de produtos --}}
    <section class="col-12 col-lg-9">
      @if ($products->isEmpty())
        <div class="alert alert-warning">Nenhum produto encontrado.</div>
      @else
        <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-xl-3">
          @foreach($products as $p)
            <div class="col">
              <div class="card product-card card-hover h-100">
                <div class="card-body">
                  <h3 class="h6 card-title mb-2 text-truncate" title="{{ $p->name }}">{{ $p->name }}</h3>
                  <div class="mb-2 d-flex gap-1 flex-wrap">
                    <span class="badge badge-soft">{{ $p->brand->name }}</span>
                    <span class="badge badge-soft">{{ $p->category->name }}</span>
                  </div>

                  <img src="https://picsum.photos/seed/{{ $p->id }}/600/400" alt="{{ $p->name }}"/>

                  <div class="d-flex align-items-center justify-content-between mt-3">
                    <small class="text-muted">ID #{{ $p->id }}</small>
                    <a href="#" class="link-primary small">ver detalhes</a>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4" wire:key="products-paginator">
          {{ $products->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
      @endif
    </section>
  </div>
</div>
