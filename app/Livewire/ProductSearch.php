<?php

namespace App\Livewire;


use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\Component;


#[Layout('layouts.app')]
class ProductSearch extends Component
{
    use WithPagination;

    public string $search = '';
    public array $selectedCategories = [];
    public array $selectedBrands = [];
    public string $categoryQuery = '';
    public string $brandQuery = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCategories' => ['as' => 'categories', 'except' => []],
        'selectedBrands' => ['as' => 'brands', 'except' => []],
    ];


    public function removeCategory(int $id): void
    {
        $this->selectedCategories = array_values(array_diff($this->selectedCategories, [$id]));
        $this->resetPage();
    }

    public function removeBrand(int $id): void
    {
        $this->selectedBrands = array_values(array_diff($this->selectedBrands, [$id]));
        $this->resetPage();
    }

    public function removeSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    public function clearCategories(): void
    {
        $this->selectedCategories = [];
        $this->resetPage();
    }

    public function clearBrands(): void
    {
        $this->selectedBrands = [];
        $this->resetPage();
    }


    public function updating($name, $value): void
    {
        if (in_array($name, ['search', 'selectedCategories', 'selectedBrands'], true)) {
            $this->resetPage();
        }
    }


    public function clearFilters(): void
    {
        $this->reset(['search', 'selectedCategories', 'selectedBrands']);
        $this->resetPage();
    }


    public function getProductsProperty()
    {
        $q = Product::query()->with(['brand', 'category']);
        if ($this->search !== '') {
            $q->where('name', 'ILIKE', '%' . $this->search . '%');
        }
        if (!empty($this->selectedCategories)) {
            $q->whereIn('category_id', $this->selectedCategories);
        }
        if (!empty($this->selectedBrands)) {
            $q->whereIn('brand_id', $this->selectedBrands);
        }


        return $q->orderBy('name')->paginate(12);
    }

    public function render()
    {
        return view('livewire.product-search', [
            'products' => $this->products,
            'allCategories' => Category::orderBy('name')->get(['id', 'name']),
            'allBrands' => Brand::orderBy('name')->get(['id', 'name']),
        ]);
    }
}
