@php
    $locale = session()->get('locale') ?: app()->getLocale();
    $phone = optional(optional($company_info)->phones)->first()?->value;
@endphp
<div class="topbar">{{ __('Home topbar') }}</div>
<header class="sk-header">
    <div class="wrap">
        <div class="header-row">
            <button class="menu-btn" id="skMenuBtn" type="button" aria-label="{{ __('Menu') }}">☰</button>
            <a class="brand" href="{{ route('main') }}" aria-label="Style Kids">
                <x-home-logo />
            </a>
            <livewire:search.main-search :home="true" />
            <div class="header-actions">
                <div class="lang">
                    <a href="{{ url('language/ua') }}" class="{{ $locale !== 'ru' ? 'active' : '' }}">UA</a>
                    <a href="{{ url('language/ru') }}" class="{{ $locale === 'ru' ? 'active' : '' }}">RU</a>
                </div>
                <livewire:wishlist.wishlist-icon :home="true" />
                <livewire:cart.cart-icon :home="true" />
            </div>
        </div>
        <livewire:menu.main :home="true" />
    </div>
</header>
