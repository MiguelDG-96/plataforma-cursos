<?php

namespace App\Livewire;

use CodersFree\Shoppingcart\Facades\Cart;
use Livewire\Component;

class ManageShopingCart extends Component
{

    public function remove($rowId)
    {
        //@dump($rowId);
        Cart::instance('shopping');
        Cart::remove($rowId);

        $this->dispatch('cart-updated', Cart::content());
    }

    public function destroy()
    {
        Cart::instance('shopping');
        Cart::destroy();

    }

    public function render()
    {
        return view('livewire.manage-shoping-cart');
    }
}
