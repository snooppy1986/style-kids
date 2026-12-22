@php
    $locale = session()->get('locale') ?: app()->getLocale();
@endphp
<div class="spec-table">
    @foreach($characteristics as $characteristic)
        <div class="spec-row">
            <span>{{ $locale === 'ru' ? $characteristic->title_ru : ($characteristic->title_ua ?? $characteristic->title_ru) }}</span>
            <b>{{ $locale === 'ru' ? $characteristic->value_ru : ($characteristic->value_ua ?? $characteristic->value_ru) }}</b>
        </div>
    @endforeach
</div>
