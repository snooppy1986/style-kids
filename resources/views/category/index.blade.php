<x-app-layout>
    <main class="wrap page-main">
        <div class="page-head">
            <div>
                <div class="eyebrow">{{ __('Catalog') }}</div>
                <h1>{{ __('All categories') }}</h1>
            </div>
            <a class="chip" href="{{ route('product.index') }}">{{ __('All products') }}</a>
        </div>
        <div class="cat-list">
            @foreach($categories as $category)
                <x-category-card-item :category="$category"/>
            @endforeach
        </div>
    </main>
</x-app-layout>
