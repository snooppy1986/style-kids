@php
    $locale = session()->get('locale') ?: app()->getLocale();
@endphp
<div class="panel-anchor" x-data="{ open: false }" @click.outside="open = false">
    <button class="icon-btn" type="button" @click="open = !open" aria-label="{{ __('Cart') }}" :aria-expanded="open.toString()">
        👜
        @if($numberOfProductsInCart)
            <span class="badge-count">{{ $numberOfProductsInCart }}</span>
        @endif
    </button>
    <div class="mini-panel" :class="{ open: open }">
        <div class="mini-head">
            <h3>{{ __('Cart') }}</h3>
            <span>
                {{ $numberOfProductsInCart
                    ? $numberOfProductsInCart.' '.trans_choice(($locale ?: 'ua').'.products', $numberOfProductsInCart)
                    : __('Empty cart') }}
            </span>
        </div>
        @if($numberOfProductsInCart)
            <div class="mini-list">
                @foreach($cartProducts as $product)
                    @php
                        $price = $product->skus->count()
                            ? ($product->skus[0]->discount_price ?: $product->skus[0]->price)
                            : 0;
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
                            <p>{{ $product->count }} × {{ $price }} ₴</p>
                            <b>{{ $price * $product->count }} ₴</b>
                        </div>
                        <button class="mini-remove" type="button" wire:click.prevent="remove({{ $product->id }})" aria-label="{{ __('Delete') }}">×</button>
                    </div>
                @endforeach
            </div>
            <div class="mini-foot">
                <strong>{{ __('Total') }}</strong>
                <strong>{{ $total_price }} ₴</strong>
            </div>
            <div class="mini-actions">
                <a class="btn btn-primary" href="{{ route('cart.index') }}">{{ __('Go to cart') }}</a>
            </div>
        @else
            <div class="mini-empty">{{ __('Empty cart') }}</div>
        @endif
    </div>
</div>
