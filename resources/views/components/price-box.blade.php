<div class="price price-lg">
    @if(isset($sku->discount_price) && $sku->discount_price > 0)
        <s>{{ $sku->price }} ₴</s>
        <b>{{ $sku->discount_price }} ₴</b>
    @else
        <b>{{ $sku->price }} ₴</b>
    @endif
</div>
