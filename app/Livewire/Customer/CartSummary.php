<?php

namespace App\Livewire\Customer;
use App\Models\Menu;
use Livewire\Component;
use Livewire\Attributes\On;

class CartSummary extends Component
{
    // Mendengarkan perubahan keranjang
    #[On('cart-updated')]
    public function refreshCart(string $message = ''): void
    {
        // Livewire akan merender ulang komponen ini.
    }

    public function render()
    {
        // 1. Mengambil keranjang dari Session
        $cart = session()->get('cart', []);

        if (!is_array($cart)) {
            $cart = [];
        }

        // 2. Mengambil ID menu yang valid
        $menuIds = array_values(array_unique(
            array_filter(
                array_map('intval', array_keys($cart)),
                fn ($id) => $id > 0
            )
        ));

        // 3. Mengambil harga menu dari database
        $menus = empty($menuIds)
            ? collect()
            : Menu::whereIn('id', $menuIds)
                ->get(['id', 'harga'])
                ->keyBy('id');

        $totalItems = 0;
        $totalBayar = 0;

        // 4. Menghitung jumlah dan total belanja
        foreach ($cart as $menuId => $item) {

            if (!is_array($item)) {
                continue;
            }

            $qty = filter_var(
                $item['qty'] ?? null,
                FILTER_VALIDATE_INT
            );

            $menu = $menus->get((int) $menuId);

            if ($qty === false || $qty < 1 || !$menu) {
                continue;
            }

            $totalItems += $qty;

            $totalBayar += (int) $menu->harga * $qty;
        }

        // 5. Mengirim data ke View
        return view('livewire.customer.cart-summary', compact(
            'totalItems',
            'totalBayar'
        ));
    }
}
