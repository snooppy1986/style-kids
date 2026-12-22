@php
    $locale = session()->get('locale') ?: app()->getLocale();
@endphp
<nav class="cats" id="skCats">
    <a href="{{ route('main') }}">{{ __('Home') }}</a>
    @foreach($categories as $category)
        <a href="{{ route('category.show', ['id' => $category->id]) }}">
            {{ $locale === 'ru' ? $category->title_ru : $category->title_ua }}
        </a>
    @endforeach
    <a href="{{ route('main') }}#hits">{{ __('Top sales') }}</a>
    <a href="{{ route('main') }}#new">{{ __('New items') }}</a>
    <a href="{{ url('language/ua') }}" data-lang-link="ua">UA</a>
    <a href="{{ url('language/ru') }}" data-lang-link="ru">RU</a>
</nav>
