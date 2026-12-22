<div>
    @if($type=='button')
        <button
            type="button"
            wire:click.prevent="create({{ $product_id }})"
            class="btn btn-ghost {{ $selected ? 'is-wished' : '' }}"
        >
            {{ $selected ? '♥' : '♡' }} {{ __('Favourites') }}
        </button>
    @else
        <button
            type="button"
            wire:click.prevent="create({{ $product_id }})"
            class="product-wishlist {{ $selected ? 'active-wishlist' : '' }}"
            aria-label="{{ __('Favourites') }}"
        >
            {{ $selected ? '♥' : '♡' }}
        </button>
    @endif
</div>
