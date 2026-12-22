<main class="wrap page-main">
    <div class="page-head">
        <div>
            <div class="eyebrow">{{ __('Catalog') }}</div>
            <h1>{{ __('Search for request') }}: "{{ $search }}"</h1>
        </div>
        <a class="chip" href="{{ route('product.index') }}">{{ __('All products') }}</a>
    </div>

    @if(isset($products) && $products->count())
        <div class="grid">
            @foreach($products as $product)
                <livewire:product.product-item :product="$product" :key="$product->id" />
            @endforeach
        </div>
        {{ $products->links() }}
    @else
        <div class="empty-state">{{ __('On request') }} "{{ $search }}" {{ __('nothing found') }}.</div>
    @endif
</main>
