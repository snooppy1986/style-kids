@php
    $locale = session()->get('locale') ?: app()->getLocale();
@endphp
<div class="panel-anchor" x-data="{ open: false }" @click.outside="open = false">
    <button class="icon-btn" type="button" @click="open = !open" aria-label="{{ __('Favourites') }}" :aria-expanded="open.toString()">
        ♡
        @if($wishlist_count)
            <span class="badge-count">{{ $wishlist_count }}</span>
        @endif
    </button>
    <div class="mini-panel" :class="{ open: open }">
        <div class="mini-head">
            <h3>{{ __('Favourites') }}</h3>
            <span>{{ $wishlist_count ?: 0 }}</span>
        </div>
        @if($wishlist_count && $wishlistProducts && count($wishlistProducts))
            <div class="mini-list">
                @foreach($wishlistProducts as $product)
                    @php
                        $sku = $product->skus->first();
                        $price = $sku ? ($sku->discount_price ?: $sku->price) : 0;
                        $slug = $locale === 'ru' ? $product->slug_ru : $product->slug_ua;
                    @endphp
                    <div class="mini-item">
                        <a href="{{ route('product.show', ['slug' => $slug]) }}">
                            <img src="{{ $product->getThumbnail() }}" alt="{{ $product->shortTitle() }}">
                        </a>
                        <div>
                            <a href="{{ route('product.show', ['slug' => $slug]) }}">
                                <h4>{{ $product->shortTitle() }}</h4>
                            </a>
                            <b>{{ $price }} ₴</b>
                        </div>
                        <button class="mini-remove" type="button" wire:click.prevent="remove({{ $product->id }})" aria-label="{{ __('Delete') }}">×</button>
                    </div>
                @endforeach
            </div>
            <div class="mini-actions">
                <a class="btn btn-primary" href="{{ route('wishlist.show') }}">{{ __('Favourites') }}</a>
            </div>
        @else
            <div class="mini-empty">{{ __('No products in wishlist') }}</div>
        @endif
    </div>
</div>
