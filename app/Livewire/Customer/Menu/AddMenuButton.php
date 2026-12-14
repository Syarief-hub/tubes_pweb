<?php

namespace App\Livewire\Customer\Menu;
use App\Models\Menu;
use Livewire\Component;
use Livewire\Attributes\Locked;

class AddMenuButton extends Component
{
    // ID menu yang diterima dari kartu katalog
    #[Locked]
    public int $menuId;

    // Menerima ID menu ketika komponen dibuat
    public function mount(int $menuId): void
    {
        $this->menuId = $menuId;
    }


    // Logika menambahkan menu ke keranjang
    public function add(): void
    {
        // Menghapus pesan error sebelumnya
        $this->resetErrorBag('menu');

        // 1. Mengambil data menu dari database
        $menu = Menu::find($this->menuId);

        // 2. Memeriksa apakah menu ditemukan
        if (!$menu) {
            $this->addError('menu', 'Menu tidak ditemukan.');
            return;
        }

        // 3. Memeriksa ketersediaan menu
        if (!$menu->is_available) {
            $this->addError('menu', 'Menu sedang habis.');
            return;
        }

        // 4. Mengambil keranjang dari Session
        $cart = session()->get('cart', []);

        // Memastikan data keranjang berbentuk array
        if (!is_array($cart)) {
            $cart = [];
        }

        // 5. Mengambil jumlah menu sebelumnya
        $currentQty = (int) ($cart[$menu->id]['qty'] ?? 0);

        // 6. Menambahkan jumlah menu
        $cart[$menu->id] = [
            'qty' => $currentQty + 1
        ];

        // 7. Menyimpan kembali ke Session
        session()->put('cart', $cart);

        // 8. Memberitahu komponen lain bahwa cart berubah
        $this->dispatch('cart-updated');
    }
    

    public function render()
    {
        return view('livewire.customer.menu.add-menu-button');
    }
}

