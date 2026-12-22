@php
    $locale = session()->get('locale') ?: app()->getLocale();
@endphp
<div class="search">
    <input
        wire:model.live="search"
        wire:keydown="searchAction"
        wire:keydown.enter="searchPage"
        wire:click="searchAction"
        type="search"
        placeholder="{{ __('Search products') }}"
    >
    @if(isset($products) && $products->count())
        <button type="button" class="search-clear" wire:click.prevent="clear" aria-label="{{ __('Delete') }}">×</button>
    @endif
    <select wire:change="setCategory($event.target.value)" aria-label="{{ __('All categories') }}">
        <option value="null">{{ __('All categories') }}</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected($this->category == $category->id)>
                {{ $locale === 'ru' ? $category->title_ru : $category->title_ua }}
            </option>
        @endforeach
    </select>
    <button type="button" class="search-go" wire:click="searchPage">{{ __('Find') }}</button>

    @if(isset($products) && $products->count())
        <div class="search-box">
            @foreach($products as $product)
                <a href="{{ route('product.show', ['slug' => $locale === 'ru' ? $product->slug_ru : $product->slug_ua]) }}">
                    <div class="search-hit">
                        <img src="{{ $product->getThumbnail() }}" alt="">
                        <div>{{ $locale === 'ru' ? $product->title_ru : $product->title_ua }}</div>
                        <strong>
                            {{ $product->skus[0]->discount_price ? $product->skus[0]->discount_price : $product->skus[0]->price }} ₴
                        </strong>
                    </div>
                </a>
            @endforeach
            <button type="button" class="search-more" wire:click.prevent="searchPage">{{ __('Show all results') }}</button>
        </div>
    @elseif(isset($products) && !$products->count())
        <div class="search-box">
            <button type="button" class="search-more" wire:click.prevent="clear">{{ __('nothing found') }}</button>
        </div>
    @endif
</div>
