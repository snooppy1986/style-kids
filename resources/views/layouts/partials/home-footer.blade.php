@php
    $locale = session()->get('locale') ?: app()->getLocale();
    $phone = optional(optional($company_info)->phones)->first()?->value;
    $address = $locale === 'ru'
        ? ($company_info->address_ru ?? '')
        : ($company_info->address_ua ?? '');
    $catalogCategories = \App\Models\Category::query()->whereNull('parent_id')->get();
@endphp
<footer class="sk-footer" id="sk-footer">
    <div class="wrap footer-grid">
        <div>
            <x-home-logo light />
            <p>{{ __('Footer about') }}</p>
            @if($address)
                <p>{{ $address }}</p>
            @endif
        </div>
        <div>
            <h4>{{ __('Buyers') }}</h4>
            <p>{{ __('Delivery nova ukr') }}</p>
            <p>{{ __('Exchange and return') }}</p>
            @if($phone)
                <p><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a></p>
            @endif
        </div>
        <div>
            <h4>{{ __('Catalog') }}</h4>
            @foreach($catalogCategories as $category)
                <p>
                    <a href="{{ route('category.show', ['id' => $category->id]) }}">
                        {{ $locale === 'ru' ? $category->title_ru : $category->title_ua }}
                    </a>
                </p>
            @endforeach
        </div>
    </div>
    <div class="wrap copy">© {{ date('Y') }} Style Kids</div>
</footer>
