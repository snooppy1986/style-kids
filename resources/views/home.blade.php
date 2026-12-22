<x-app-layout>
    @php
        $locale = session()->get('locale') ?: app()->getLocale();
        $heroSlides = $slides->filter(fn ($slide) => $slide->active)->values();
        if ($heroSlides->isEmpty()) {
            $heroSlides = $slides->values();
        }
        $firstSlide = $heroSlides->first();
        $homeCategories = $categories
            ->filter(fn ($category) => $category->parent_id > 0 && $category->thumbnail)
            ->take(8)
            ->values();
        $slideTitle = function ($slide) use ($locale) {
            return trim(strip_tags($locale === 'ru' ? $slide->body_ru : $slide->body_ua));
        };
    @endphp

    <main class="wrap" id="top">
        <section class="hero">
            <div class="hero-copy">
                <div class="eyebrow">{{ __('New collection') }}</div>
                <h1 id="heroTitle">{{ $firstSlide ? $slideTitle($firstSlide) : __('Hero fallback title') }}</h1>
                <p class="lead" id="heroLead">{{ __('Hero lead') }}</p>
                <div class="hero-actions">
                    @if($firstSlide)
                        <a class="btn btn-primary" id="heroGo" href="{{ route('product.show', ['slug' => $firstSlide->product_slug]) }}">{{ __('Go to') }}</a>
                    @else
                        <a class="btn btn-primary" href="#hits">{{ __('See hits') }}</a>
                    @endif
                    <a class="btn btn-ghost" href="#new">{{ __('New items') }}</a>
                </div>
            </div>
            <div class="hero-photo" id="heroPhoto">
                @forelse($heroSlides as $key => $slide)
                    <img
                        class="{{ $key === 0 ? 'active' : '' }}"
                        src="{{ asset($slide->getImage()) }}"
                        alt="{{ $slideTitle($slide) }}"
                        data-title="{{ $slideTitle($slide) }}"
                        data-lead="{{ __('Hero lead') }}"
                        data-href="{{ route('product.show', ['slug' => $slide->product_slug]) }}"
                    />
                @empty
                    <img class="active" src="{{ asset('assets/images/favicon-32x32.png') }}" alt="Style Kids" />
                @endforelse
                <div class="hero-dots" id="heroDots"></div>
            </div>
        </section>

        <section class="benefits">
            <div class="benefit">
                <strong>{{ __('Delivery and returns') }}</strong>
                <span>{{ __('Free delivery') }}</span>
            </div>
            <div class="benefit">
                <strong>{{ __('Warranty and return money') }}</strong>
                <span>{{ __('Warranty return size') }}</span>
            </div>
            <div class="benefit">
                <strong>{{ __('Support 24/7') }}</strong>
                <span>{{ __('Support help size') }}</span>
            </div>
        </section>

        <section id="hits">
            <div class="section-head">
                <h2>{{ __('Top sales') }}</h2>
                <a href="{{ route('product.index') }}">{{ __('All products') }}</a>
            </div>
            <div class="grid">
                @foreach($hit_products as $product)
                    <livewire:product.product-item :product="$product" :home="true" :key="'hit-'.$product->id" />
                @endforeach
            </div>
        </section>

        <section id="new">
            <div class="section-head">
                <h2>{{ __('New items') }}</h2>
                <a href="{{ route('product.index', ['type' => 'new']) }}">{{ __('All new items') }}</a>
            </div>
            <div class="grid">
                @foreach($newProducts as $product)
                    <livewire:product.product-item :product="$product" :home="true" :key="'new-'.$product->id" />
                @endforeach
            </div>
        </section>

        <section id="cats-block">
            <div class="section-head">
                <h2>{{ __('Categories') }}</h2>
                <a href="{{ route('category.index') }}">{{ __('All categories') }}</a>
            </div>
            <div class="cat-grid">
                @foreach($homeCategories as $category)
                    <a class="cat-card" href="{{ route('category.show', ['id' => $category->id]) }}">
                        <img src="{{ asset($category->getThumbnail()) }}" alt="{{ $locale === 'ru' ? $category->title_ru : $category->title_ua }}" />
                        <span>{{ $locale === 'ru' ? $category->title_ru : $category->title_ua }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    </main>
</x-app-layout>
