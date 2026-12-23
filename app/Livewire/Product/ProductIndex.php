<?php

namespace App\Livewire\Product;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sku;
use Livewire\Component;
use Livewire\WithPagination;

class ProductIndex extends Component
{
    use WithPagination;

    public $page_type;

    public $categories;

    public $price_max = 10000;

    public $price_min = 0;

    public $orderColumn = 'created_at';

    public $sortOrder = 'asc';

    public $listeners = ['priceRange'];

    public function mount()
    {
        $this->categories = Category::query()
            ->withCount('recursiveProducts')
            ->whereNotNull('parent_id')
            ->get();
    }

    public function updated()
    {
        $this->resetPage();
    }

    public function priceRange($range_price)
    {
        $this->price_min = $range_price[0];
        $this->price_max = $range_price[1];
    }

    public function sort($column_name)
    {
        $order_params = explode(' ', $column_name);
        $this->orderColumn = $order_params[0];
        $this->sortOrder = $order_params[1] ?? 'asc';
    }

    public function paginationView()
    {
        return 'livewire.pagination.custom-pagination-links-view';
    }

    public function render()
    {
        $query = Product::query()
            ->where('active', 1)
            ->whereHas('skus', function ($skuQuery) {
                $skuQuery->whereBetween('price', [$this->price_min, $this->price_max]);
            })
            ->with(['skus.sizes.size', 'comments', 'categories']);

        if (in_array($this->page_type, ['hit', 'new'], true)) {
            $flag = $this->page_type;
            $query->whereHas('skus', function ($skuQuery) use ($flag) {
                $skuQuery->where($flag, 1);
            });
        }

        $sortOrder = $this->sortOrder === 'desc' ? 'desc' : 'asc';

        if ($this->orderColumn === 'price') {
            $query->orderBy(
                Sku::query()
                    ->select('price')
                    ->whereColumn('skus.product_id', 'products.id')
                    ->orderBy('price', $sortOrder)
                    ->limit(1),
                $sortOrder
            );
        } else {
            $column = match ($this->orderColumn) {
                'title', 'title_ru' => 'title_ru',
                'title_ua' => 'title_ua',
                default => 'created_at',
            };
            $query->orderBy($column, $sortOrder);
        }

        $products = $query->paginate(15);

        return view('livewire.product.product-index', compact('products'));
    }
}
