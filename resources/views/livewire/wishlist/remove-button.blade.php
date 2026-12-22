<button
    type="button"
    wire:click="remove({{ $product_id }})"
    class="product-wishlist active-wishlist"
    aria-label="{{ __('Remove from favorites') }}"
>
    ×
</button>
