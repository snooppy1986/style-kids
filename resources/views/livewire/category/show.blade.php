@php
    $locale = session()->get('locale') ?: app()->getLocale();
    $categoryTitle = $locale === 'ru' ? $category->title_ru : $category->title_ua;
@endphp
@section('metatags')
    <x-meta_tags :data="$category" />
@endsection

<main class="wrap page-main" id="top">
    <div class="page-head">
        <div>
            <div class="eyebrow">{{ __('Catalog') }}</div>
            <h1>{{ $categoryTitle }}</h1>
        </div>
        <a class="chip" href="{{ route('category.index') }}">{{ __('All categories') }}</a>
    </div>

    @if(!empty($products) && (!is_array($products) ? $products->count() : count($products)))
        <div class="shop-layout">
            <aside>
                <button class="btn btn-ghost btn-mobile-filter" type="button">{{ __('Filter') }}</button>
                <div class="filter-sidebar filter-panel d-none d-xl-flex">
                    <div class="filter-head">
                        <h2>{{ __('Filter') }}</h2>
                        <button class="btn-mobile-filter-close icon-btn" type="button" aria-label="{{ __('Delete') }}">×</button>
                    </div>
                    @if($minPrice != $maxPrice)
                        <div class="filter-group">
                            <h3>{{ __('Price') }}</h3>
                            <div wire:ignore id="slider" class="price-slider"></div>
                            <button type="button" onclick="sendPrice()" class="btn btn-primary">{{ __('Apply') }}</button>
                        </div>
                    @endif
                    <div class="filter-group">
                        <h3>{{ __('Categories') }}</h3>
                        <div class="filter-links">
                            @foreach($categories as $item)
                                <a href="{{ route('category.show', ['id' => $item->id]) }}">
                                    <span>{{ $locale === 'ru' ? $item->title_ru : $item->title_ua }}</span>
                                    @if(($item->recursive_products_count ?? 0) > 0)
                                        <b>{{ $item->recursive_products_count }}</b>
                                    @endif
                                </a>
                            @endforeach
                        </div>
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
                <div class="grid grid-3">
                    @foreach($products as $product)
                        <livewire:product.product-item :product="$product" :key="'cat-'.$product->id" />
                    @endforeach
                </div>
                {{ $products->links() }}
            </section>
        </div>
    @else
        <div class="empty-state">{{ __('No products') }}</div>
    @endif
</main>

@script
    <script>
        $wire.on('scroll', ()=>{
            document.getElementById('top').scrollIntoView();
        })
    </script>
@endscript

@if($minPrice != $maxPrice)
<script src="{{ asset('assets/plugins/nouislider/nouislider.min.js') }}"></script>
<script>
    "use strict";

    var slider = document.getElementById('slider');

    if (slider) {
        noUiSlider.create(slider, {
            start: [
                {{ $minPrice && $minPrice != $maxPrice ? $minPrice : 0 }},
                {{ $maxPrice && $maxPrice != $minPrice ? $maxPrice : 1 }}
            ],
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
                'min': {{ $minPrice && $minPrice != $maxPrice ? $minPrice : 0 }},
                'max': {{ $maxPrice && $maxPrice != $minPrice ? $maxPrice : 1 }}
            }
        });
    }

    function sendPrice() {
        var sliderValue = slider.noUiSlider.get();
        window.Livewire.dispatch('priceRange', {range_price: sliderValue});
    }
</script>
@endif
