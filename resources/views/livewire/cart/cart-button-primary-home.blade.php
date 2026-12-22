@php
    $status = array_key_exists($productId, $productCart);
@endphp
<div>
    <button
        type="button"
        wire:click="addProductToCart({{ $productId }}, {{ $skuId }}, {{ $sizeValue }}, {{ $status }})"
        class="btn {{ $status ? 'btn-in-cart' : 'btn-primary' }}"
    >
        {{ $status ? __('Go to cart') : __('Buy') }}
    </button>
</div>
