<?php

namespace App\Livewire\Product;

use App\Livewire\Concerns\ResolvesProductSize;
use App\Models\Size;
use Livewire\Attributes\Title;
use Livewire\Component;

/*#[Title('Test Title')]*/
class ProductShow extends Component
{
    use ResolvesProductSize;

    public $product;

    public object $colors;

    public string $color;

    public $product_options = [];

    public $similar_products;

    public $sku;

    public object $sizes;

    /*public $size_id;*/
    public $opacity = false;

    public $key = 1;

    public $activeSize;

    protected $listeners = [
        'buyProduct',
        'actionBuy' => 'buyProduct',
    ];

    public function mount()
    {
        $this->count = 1;
        $this->getSku($this->product, $this->color);
        $this->getSizes();
        $this->syncSkuSizes($this->sku);
    }

    public function rendered()
    {
        $this->dispatch('contentChanged');
    }

    public function getSizes($size_id = null)
    {
        if ($size_id) {
            /* $this->size_id = $size_id;*/
            $this->dispatch('getSize', $size_id);
        }

    }

    public function getSku($product, $color)
    {
        if ($color) {
            $this->sku = $product->skus()
                ->where('color', '=', $color)
                ->first();
            $this->sizes = $this->sku
                ? $this->sku->sizes->load('size')->sortBy('size.value')
                : collect();

        } else {
            $this->sku = $product->skus->first();
            $this->sizes = $this->sku
                ? $this->sku->sizes->load('size')->sortBy('size.value')
                : collect();

            $this->colors = $this->product->skus->pluck('color');
        }
        /*dd($this->sizes);*/
    }

    public function changeAttribute($sku_id)
    {
        $sku = $this->product->skus();
        $this->sku = $sku->where('id', $sku_id)->first();
    }

    public function sizeVal($size_id)
    {
        $this->dispatch('getSize', intval($size_id));
    }

    public function render()
    {
        return view('livewire.product.product-show');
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
        /*dd($product_id, $size_id);*/
    }
}
