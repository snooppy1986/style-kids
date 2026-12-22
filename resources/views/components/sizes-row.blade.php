<div class="col">
    <label class="form-label">{{ $product->type == 'cloth' ? __('Age group') : __('Size') }}</label>
    <div class="row">
        <div class="tags-box">
            @foreach($sizes as $item_size)
                @if($item_size->size)
                    <a wire:click="changeSize({{ $product->id }}, {{ $item_size->size->id }})"
                       href="javascript:;"
                       class="tag-link {{ ($activeSize['product_id'] ?? null) == $product->id && ($activeSize['size_id'] ?? null) == $item_size->size->id ? 'active-tag-link' : '' }}">
                        {{ $item_size->size->value }} {{ $product->type == 'cloth' ? trans_choice(session()->get('locale') ? session()->get('locale').'.years' : \Illuminate\Support\Facades\Lang::getLocale().'.years', $item_size->size->value) : '' }}
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</div>
