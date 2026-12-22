@php
    $locale = session()->get('locale') ?: app()->getLocale();
    $skuPrices = collect($products?->getCollection() ?? [])
        ->flatMap(fn ($product) => $product->skus->pluck('price'))
        ->filter(fn ($price) => $price !== null);
    $min_price = $skuPrices->min() ?? 0;
    $max_price = $skuPrices->max() ?? 10000;
    if ($min_price == $max_price) {
        $max_price = $min_price + 1;
    }
    $pageTitle = $page_type === 'new' ? __('New items') : ($page_type === 'hit' ? __('Top sales') : __('All products'));
@endphp

<main class="wrap page-main" id="top">
    <div class="page-head">
        <div>
            <div class="eyebrow">{{ __('Catalog') }}</div>
            <h1>{{ $pageTitle }}</h1>
        </div>
        <a class="chip" href="{{ route('category.index') }}">{{ __('All categories') }}</a>
    </div>

    <div class="shop-layout">
        <aside>
            <button class="btn btn-ghost btn-mobile-filter" type="button">{{ __('Filter') }}</button>
            <div class="filter-sidebar filter-panel d-none d-xl-flex">
                <div class="filter-head">
                    <h2>{{ __('Filter') }}</h2>
                    <button class="btn-mobile-filter-close icon-btn" type="button" aria-label="{{ __('Delete') }}">×</button>
                </div>
                <div class="filter-group">
                    <h3>{{ __('Categories') }}</h3>
                    <div class="filter-links">
                        @foreach($categories as $category)
                            <a href="{{ route('category.show', ['id' => $category->id]) }}">
                                <span>{{ $locale === 'ru' ? $category->title_ru : $category->title_ua }}</span>
                                @if(($category->recursive_products_count ?? $category->products->count()))
                                    <b>{{ $category->recursive_products_count ?? $category->products->count() }}</b>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="filter-group">
                    <h3>{{ __('Price') }}</h3>
                    <div wire:ignore id="slider" class="price-slider"></div>
                    <button type="button" onclick="sendPrice()" class="btn btn-primary">{{ __('Apply') }}</button>
                </div>
            </div>
        </aside>

        <section>
            <div class="toolbar">
                <label>
                    {{ __('Sort') }}
                    <select wire:change="sort($event.target.value)">
                        <option value="created_at asc">{{ __('For date') }}</option>
                        <option value="{{ $locale === 'ru' ? 'title_ru' : 'title_ua' }} asc">{{ __('Name') }} А-Я</option>
                        <option value="{{ $locale === 'ru' ? 'title_ru' : 'title_ua' }} desc">{{ __('Name') }} Я-А</option>
                        <option value="price asc">{{ __('From cheap to expensive') }}</option>
                        <option value="price desc">{{ __('From expensive to cheap') }}</option>
                    </select>
                </label>
            </div>

            @if(isset($products) && $products->count())
                <div class="grid grid-3">
                    @foreach($products as $product)
                        <livewire:product.product-item :product="$product" :key="$product->id" />
                    @endforeach
                </div>
                {{ $products->links() }}
            @else
                <div class="empty-state">{{ __('No products') }}</div>
            @endif
        </section>
    </div>
</main>

<script src="{{ asset('assets/plugins/nouislider/nouislider.min.js') }}"></script>
<script>
    "use strict";

    var slider = document.getElementById('slider');

    noUiSlider.create(slider, {
        start: [{{ $min_price }}, {{ $max_price }}],
        padding: [0, 0],
        step: 1,
        connect: true,
        behaviour: 'tap-drag',
        tooltips: true,
        format: {
            from: function(value) {
                return parseInt(value);
            },
            to: function(value) {
                return parseInt(value);
            }
        },
        range: {
            'min': {{ $min_price }},
            'max': {{ $max_price }}
        }
    });

    function sendPrice() {
        var sliderValue = slider.noUiSlider.get();
        window.Livewire.dispatch('priceRange', {range_price: sliderValue});
    }
</script>
