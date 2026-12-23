<?php

namespace App\Livewire\Modal;

use App\Livewire\Concerns\ResolvesProductSize;
use App\Models\Product;
use LivewireUI\Modal\ModalComponent;

class ShowProductModal extends ModalComponent
{
    use ResolvesProductSize;

    public Product $product;

    public $sizes;

    public $sku;

    public $activeSize;

    public $colors;

    public $key = 0;

    public function mount(Product $product)
    {
        $this->product = $product;
        $this->product->loadMissing(['skus.sizes.size']);
        $this->sku = $this->product->skus->first();
        $this->syncSkuSizes($this->sku);
    }

    public function render()
    {
        return view('livewire.modal.show-product-modal', ['product' => $this->product]);
    }

    public function getSizes($size_id = null)
    {
        if ($size_id) {
            $skusIds = $this->product
                ->skus
                ->pluck('sizes', 'color')
                ->collapse()
                ->where('size_id', $size_id)
                ->pluck('sku_id');
            $this->colors = $this->product->skus->whereIn('id', $skusIds)->pluck('color');

            return $this->colors;
        }
        $this->sizes = $this->product->skus->pluck('sizes')->collapse()->unique('size_id')->pluck('size');
        $this->colors = $this->product->skus->pluck('color');
    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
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
        ];
        /*dd($product_id, $size_id);*/
    }
}
