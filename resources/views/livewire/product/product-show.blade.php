@php
    $locale = session()->get('locale') ?: app()->getLocale();
    $gallery = $product->productGallery;
@endphp
@section('metatags')
    <x-meta_tags :data="$product" />
@endsection

<main class="wrap page-main" wire:ignore.self>
    <div class="page-head">
        <div>
            <div class="eyebrow">{{ __('Catalog') }}</div>
            <h1>{{ $product->shortTitle() }}</h1>
        </div>
        <a class="chip" href="{{ route('product.index') }}">{{ __('All products') }}</a>
    </div>

    <section class="product-detail {{ $opacity ? 'product-opacity' : '' }}">
        <div class="product-gallery-wrap" wire:ignore>
            @if($gallery && count($gallery))
                <div class="product-gallery owl-carousel owl-theme" data-slider-id="1">
                    @foreach($gallery as $slide)
                        <div class="item">
                            <img src="{{ asset($slide->getImage()) }}" alt="{{ $product->shortTitle() }}">
                        </div>
                    @endforeach
                </div>
                <div class="owl-thumbs" data-slider-id="1">
                    @foreach($gallery as $slide)
                        <button class="owl-thumb-item" type="button">
                            <img src="{{ asset($slide->getImage()) }}" alt="">
                        </button>
                    @endforeach
                </div>
            @else
                <img class="product-fallback" src="{{ $product->getThumbnail() }}" alt="{{ $product->shortTitle() }}">
            @endif
        </div>

        <div class="product-info paper-card">
            <h2>{{ $product->shortTitle() }}</h2>
            @if($product->comments()->count())
                <p class="muted">{{ $product->comments()->count() }} {{ __('Reviews') }}</p>
            @endif
            <x-price-box :sku="$sku"/>
            @if($product->shortBody())
                <p class="product-lead">{!! $product->shortBody() !!}</p>
            @endif
            <dl class="product-meta">
                <div>
                    <dt>{{ __('Code product') }}</dt>
                    <dd>{{ $sku->code }}</dd>
                </div>
                <div>
                    <dt>{{ __('Delivery') }}</dt>
                    <dd>{{ __('New post') }}, {{ __('Ukr post') }}</dd>
                </div>
            </dl>

            <div class="product-options">
                <label>
                    {{ __('Qty') }}
                    <input
                        onclick="getCount()"
                        type="number"
                        id="count"
                        value="1"
                        min="1"
                    >
                </label>
                @if($sizes->count())
                    <div class="sizes sizes-lg">
                        <x-sizes-row :product="$product" :sizes="$sizes" :activeSize="$activeSize"/>
                    </div>
                @endif
                <div class="colors">
                    <span>{{ __('Colors') }}</span>
                    <div class="swatches">
                        @foreach($product->skus as $item)
                            <button
                                type="button"
                                wire:click="changeSku({{ $item->id }})"
                                class="swatch {{ $item->id == $sku->id ? 'active' : '' }}"
                                style="background-color: {{ $item->color }}"
                                aria-label="{{ __('Colors') }}"
                            ></button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="product-actions">
                <livewire:cart.cart-button-primary
                    :productId="$product->id"
                    :skuId="$sku->id"
                    :sizeValue="$activeSize['size_value'] ?? null"
                />
                <livewire:wishlist.wishlist-button :product_id="$product->id" :type="'button'"/>
            </div>
        </div>
    </section>

    <section class="paper-card product-tabs" x-data="{ tab: 'description' }">
        <div class="tab-nav">
            <button type="button" class="chip" :class="{ active: tab === 'description' }" @click="tab = 'description'">{{ __('Description') }}</button>
            <button type="button" class="chip" :class="{ active: tab === 'specs' }" @click="tab = 'specs'">{{ __('Characteristics') }}</button>
            <button type="button" class="chip" :class="{ active: tab === 'reviews' }" @click="tab = 'reviews'">{{ count($product->comments) }} {{ __('Reviews') }}</button>
        </div>
        <div class="tab-pane" x-show="tab === 'description'">
            <p>{!! $locale === 'ru' ? $product->body_ru : $product->body_ua !!}</p>
        </div>
        <div class="tab-pane" x-show="tab === 'specs'" x-cloak>
            <x-product-option-table :characteristics="$product->productCharacteristics"></x-product-option-table>
        </div>
        <div class="tab-pane" x-show="tab === 'reviews'" x-cloak>
            <livewire:comment.comment :model="$product" :key="'comment-'.$product->id" />
        </div>
    </section>

    @if($similar_products->count())
        <section>
            <div class="section-head">
                <h2>{{ __('Similar products') }}</h2>
            </div>
            <div class="grid">
                @foreach($similar_products as $similar)
                    <livewire:product.product-item :product="$similar" :key="'similar-'.$similar->id"/>
                @endforeach
            </div>
        </section>
    @endif
</main>

<script>
    function getCount(){
        let count = document.getElementById('count').value;
        Livewire.dispatch('getCount', {count: count})
    }

    function initProductGallery() {
        if (!window.jQuery || !$('.product-gallery').length || $('.product-gallery').hasClass('owl-loaded')) {
            return;
        }
        $('.product-gallery').owlCarousel({
            loop: true,
            margin: 10,
            nav: false,
            dots: false,
            thumbs: true,
            thumbsPrerendered: true,
            items: 1
        });
    }

    document.addEventListener('livewire:init', () => {
        initProductGallery();
        Livewire.on('update_input_count', () => {
            const input = document.getElementById('count');
            if (input) input.value = 1;
        });
    })
    document.addEventListener('livewire:navigated', initProductGallery);
    if (document.readyState !== 'loading') initProductGallery();
</script>
