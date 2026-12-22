<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Collection;

trait ResolvesProductSize
{
    protected function syncSkuSizes($sku): void
    {
        if (! $sku) {
            $this->sizes = collect();
            $this->activeSize = [
                'product_id' => $this->product->id ?? null,
                'size_id' => null,
                'size_value' => null,
            ];

            return;
        }

        $sizes = $sku->sizes()->with('size')->get()
            ->filter(fn ($item) => $item->size)
            ->sortBy(fn ($item) => $item->size->value)
            ->values();

        $this->sizes = $sizes instanceof Collection ? $sizes : collect($sizes);

        $firstSize = $this->sizes->first();

        $this->activeSize = [
            'product_id' => $this->product->id,
            'size_id' => $firstSize?->size?->id,
            'size_value' => $firstSize?->size?->value,
        ];
    }
}
