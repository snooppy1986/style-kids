<div>
    @if(count($products))
        <div class="grid">
            @foreach($products as $product)
                <livewire:product.product-item :product="$product" :type="'wishlist'" :key="$product->id"/>
            @endforeach
        </div>
    @else
        <div class="empty-state">{{ __('No products in wishlist') }}</div>
    @endif
</div>
