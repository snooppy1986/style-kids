@php
    $locale = session()->get('locale') ?: app()->getLocale();
    $slug = $locale === 'ru' ? $product->slug_ru : $product->slug_ua;
    $category = $product->categories->first();
    $thumb = $product->getThumbnail() ?: asset('assets/images/favicon-32x32.png');
@endphp
<article class="card">
    <div class="photo">
        <a href="{{ route('product.show', ['slug' => $slug]) }}">
            <img src="{{ $thumb }}" alt="{{ $product->shortTitle() }}">
        </a>
        @if($type == 'wishlist')
            <div class="wish-wrap">
                <livewire:wishlist.remove-button :product_id="$product->id" :key="'wishlist-remove-'.$product->id"/>
            </div>
        @else
            <div class="wish-wrap">
                <livewire:wishlist.wishlist-button :product_id="$product->id" :key="'wishlist-home-'.$product->id"/>
            </div>
        @endif
    </div>
    <div class="card-body">
        @if($category)
            <div class="meta">{{ $locale === 'ru' ? $category->title_ru : $category->title_ua }}</div>
        @endif
        <a href="{{ route('product.show', ['slug' => $slug]) }}">
            <h3>{{ $product->shortTitle() }}</h3>
        </a>
        <div class="colors">
            <span>{{ __('Colors') }}</span>
            <div class="swatches">
                @foreach($product->skus as $item)
                    <button
                        type="button"
                        wire:click="changeSku({{ $item->id }})"
                        class="swatch {{ $sku && $item->id == $sku->id ? 'active' : '' }}"
                        style="background-color: {{ $item->color }}"
                        aria-label="{{ __('Colors') }}"
                    ></button>
                @endforeach
            </div>
        </div>
        @if($sizes && count($sizes))
            <div class="sizes">
                <x-sizes-row :product="$product" :sizes="$sizes" :activeSize="$activeSize"/>
            </div>
        @endif
        <div class="price">
            @if($sku)
                @if($sku->discount_price)
                    <s>{{ $sku->price }} ₴</s>
                    <b>{{ $sku->discount_price }} ₴</b>
                @else
                    <b>{{ $sku->price }} ₴</b>
                @endif
            @endif
        </div>
        @if($sku)
            <livewire:cart.cart-button-primary
                :productId="$product->id"
                :skuId="$sku->id"
                :sizeValue="$activeSize['size_value'] ?? null"
                :key="'cart-home-'.$product->id.'-'.$sku->id"
            />
        @endif
    </div>
</article>
