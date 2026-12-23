<?php

namespace App\Livewire\Wishlist;

use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class WishlistIcon extends Component
{
    public $wishlist_count = null;

    public bool $home = false;

    public $wishlistProducts = [];

    protected $listeners = [
        'wishlist-update' => 'updateWishList',
    ];

    public function mount()
    {
        $this->updateWishList();
    }

    public function updateWishList()
    {
        $ids = $this->wishlistIds();
        $this->wishlist_count = $ids ? count($ids) : null;

        $this->wishlistProducts = $ids
            ? Product::query()->with('skus')->whereIn('id', $ids)->get()
            : collect();
    }

    public function remove($productId)
    {
        $ids = array_values(array_filter(
            $this->wishlistIds(),
            fn ($id) => (int) $id !== (int) $productId
        ));

        if ($ids) {
            Session::put('w_l', $ids);
        } else {
            Session::forget('w_l');
        }

        $this->updateWishList();
        $this->dispatch('wishlist-update');
    }

    public function render()
    {
        return view('livewire.wishlist.wishlist-icon-home', [
            'wishlist_count' => $this->wishlist_count,
        ]);
    }

    protected function wishlistIds(): array
    {
        if (! Session::has('w_l')) {
            return [];
        }

        $data = Session::get('w_l');
        if (! is_array($data)) {
            $data = [$data];
        }

        return array_values(array_filter($data, fn ($id) => $id !== null && $id !== ''));
    }
}
