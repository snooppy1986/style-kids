@php
    $locale = session()->get('locale') ?: app()->getLocale();
@endphp
<main class="wrap page-main">
    <div class="page-head">
        <div>
            <div class="eyebrow">{{ __('Cart') }}</div>
            <h1>{{ __('Cart') }}</h1>
        </div>
        <a class="chip" href="{{ route('product.index') }}">{{ __('Continue shopping') }}</a>
    </div>

    <form wire:submit="saveOrder" class="cart-layout">
        <section class="paper-card">
            @if($products)
                @foreach($products as $key => $product)
                    @php
                        $slug = $locale === 'ru' ? $product['slug_ru'] : $product['slug_ua'];
                        $title = $locale === 'ru' ? $product['title_ru'] : $product['title_ua'];
                        $sizeValue = null;
                        if (isset($product['size_value'])) {
                            $sizeValue = is_object($product['size_value'])
                                ? $product['size_value']->value
                                : $product['size_value'];
                        }
                        $price = $product['first_skus']
                            ? ($product['first_skus']['discount_price'] ?: $product['first_skus']['price'])
                            : '';
                        $color = $product['first_skus']['color'] ?? '';
                    @endphp
                    <article class="cart-item" wire:key="cart-{{ $product['id'] }}">
                        <a href="{{ route('product.show', ['slug' => $slug]) }}">
                            <img src="{{ asset('storage/'.$product['thumbnail']) }}" alt="{{ $title }}">
                        </a>
                        <div class="cart-item-info">
                            <a href="{{ route('product.show', ['slug' => $slug]) }}">
                                <h3>{{ $title }}</h3>
                            </a>
                            @if($sizeValue)
                                <p>
                                    @if($product['type']=='cloth')
                                        {{ __('Age group') }}: {{ $sizeValue }}
                                        {{ trans_choice(($locale ?: 'ua').'.years', $sizeValue) }}
                                    @else
                                        {{ __('Size') }}: {{ $sizeValue }}
                                    @endif
                                </p>
                            @endif
                            <p class="cart-color">
                                {{ __('Colors') }}:
                                <span class="swatch" style="background-color: {{ $color }}"></span>
                            </p>
                            <b>{{ $price }} ₴</b>
                        </div>
                        <input
                            wire:change="updateCount({{ '\''.$key.'\'' }}, $event.target.value)"
                            type="number"
                            value="{{ $products_count[$key] }}"
                            min="1"
                        >
                        <div class="cart-item-actions">
                            <button wire:click.prevent="remove({{ '\''.$key.'\'' }})" class="btn btn-ghost" type="button">
                                {{ __('Delete') }}
                            </button>
                            <livewire:wishlist.wishlist-button :product_id="$product['id']" wire:key="w_{{ $key }}"/>
                        </div>
                    </article>
                @endforeach
            @else
                <div class="empty-state">{{ __('There are no products in the basket') }}</div>
            @endif

            <div class="cart-toolbar">
                <a href="{{ route('main') }}" class="btn btn-ghost">{{ __('Continue shopping') }}</a>
                @if($products)
                    <button wire:click.prevent="clearCart" class="btn btn-ghost" type="button">{{ __('Clear Cart') }}</button>
                @endif
            </div>
        </section>

        @if($products)
            <aside class="paper-card checkout-card">
                <h2>{{ __('Buyer Information') }}</h2>
                <label>
                    {{ __('Name') }}
                    <input wire:model.live="name" type="text" class="@error('name') is-invalid @enderror">
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label>
                    {{ __('Surname') }}
                    <input wire:model.live="surname" type="text" class="@error('surname') is-invalid @enderror">
                    @error('surname') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label>
                    {{ __('Phone number') }}
                    <input wire:model.live="phone" wire:keydown="editPhoneNumber" type="tel" class="@error('phone') is-invalid @enderror">
                    @error('phone') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label>
                    {{ __('Email') }}
                    <input wire:model.live="email" type="email" class="@error('email') is-invalid @enderror">
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <h2>{{ __('Method of delivery') }}</h2>
                <label>
                    {{ __('Delivery') }}
                    <select wire:change="deliveryType($event.target.value)">
                        <option value="" selected>{{ __('Select shipping method') }}</option>
                        @foreach($delivery_companies as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                </label>
                @if($areas)
                    <label>
                        {{ __('Region') }}
                        <livewire:bootstrap.bootstrap-select :areas="$areas" :type="'cities'"/>
                    </label>
                @endif
                @if($cities)
                    <label>
                        {{ __('City') }}
                        <livewire:bootstrap.bootstrap-select :areas="$cities" :type="'warehouses'" :key="$area_id"/>
                    </label>
                @endif
                @if($warehouses)
                    <label>
                        {{ __('Department') }}
                        <livewire:bootstrap.bootstrap-select :areas="$warehouses" :type="'set_warehouses'" :key="$city_id"/>
                    </label>
                @endif

                <div class="checkout-total">
                    <span>{{ __('Total') }}</span>
                    <strong>{{ $total_price }} ₴</strong>
                </div>
                <button class="btn btn-primary" type="submit">{{ __('Place an order') }}</button>
            </aside>
        @endif
    </form>
</main>
