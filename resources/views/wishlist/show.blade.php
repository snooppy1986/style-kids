<x-app-layout>
    <main class="wrap page-main">
        <div class="page-head">
            <div>
                <div class="eyebrow">{{ __('Favourites') }}</div>
                <h1>{{ __('Favourites') }}</h1>
            </div>
            <a class="chip" href="{{ route('product.index') }}">{{ __('All products') }}</a>
        </div>
        <livewire:wishlist.wishlist-grid />
    </main>
</x-app-layout>
