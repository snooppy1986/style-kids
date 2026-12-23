<?php

namespace App\Livewire\Product;

use App\Livewire\Concerns\ResolvesProductSize;
use App\Models\Size;
use Livewire\Component;

class ProductItem extends Component
{
    use ResolvesProductSize;

    public $product;

    public string $type = 'product';

    public $sku;

    public $colors = [];

    public $count = 1;

    public $sizes = null;

    public $activeSize;

    public bool $home = false;

    public function mount()
    {
        $this->product->loadMissing(['skus.sizes.size', 'categories', 'comments']);
        $this->sku = $this->product->skus->first();
        $this->syncSkuSizes($this->sku);
        $this->getColors($this->product);
    }

    public function getColors($products)
    {
        foreach ($products->skus as $sku) {
            $this->colors[$sku->id] = $sku->color;
        }
    }

    public function render()
    {
        return view('livewire.product.product-item-home');
    }

    public function changeSku($sku_id)
    {
        $this->sku = $this->product->skus()->where('id', '=', $sku_id)->first();
        $this->syncSkuSizes($this->sku);
    }

    public function changeSize($product_id, $size_id)
    {
        $this->activeSize = [
            'product_id' => $product_id,
            'size_id' => $size_id,
            'size_value' => Size::query()->where('id', '=', $size_id)->first()?->value,
        ];
    }
}
