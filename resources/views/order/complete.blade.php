<x-app-layout>
    <main class="wrap page-main">
        <div class="paper-card order-complete">
            <div class="eyebrow">{{ __('Order') }}</div>
            <h1>{{ __('Thank you for your order') }}</h1>
            <p>{{ __('Order placed soon') }}</p>
            <a class="btn btn-primary" href="{{ route('main') }}">{{ __('Continue shopping') }}</a>
        </div>
    </main>
</x-app-layout>
