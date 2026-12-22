@php
    $locale = session()->get('locale') ?: app()->getLocale();
    $title = $locale === 'ru' ? $category->title_ru : $category->title_ua;
@endphp
<article class="cat-block">
    <a class="cat-card" href="{{ route('category.show', ['id' => $category->id]) }}">
        @if($category->getThumbnail())
            <img src="{{ asset($category->getThumbnail()) }}" alt="{{ $title }}">
        @endif
        <span>{{ $title }}</span>
    </a>
    @isset($category->descendants)
        @if($category->descendants->count())
            <div class="cat-children">
                @foreach($category->descendants as $child)
                    <a href="{{ route('category.show', ['id' => $child->id]) }}">
                        {{ $locale === 'ru' ? $child->title_ru : $child->title_ua }}
                        @if($child->products->count() > 0)
                            <b>{{ $child->products->count() }}</b>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    @endisset
</article>
