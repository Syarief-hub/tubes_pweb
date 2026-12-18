@extends('kasir.layout')

@section('konten')

    {{-- Pesan error validasi (misal uang kurang) --}}
    @if ($errors->any())
        <div class="bg-white border-l-4 border-chestnut rounded-lg px-4 py-3 mb-6">
            {{ $errors->first() }}
        </div>
    @endif

    <h2 class="text-2xl font-bold mb-6">Antrean Validasi Transfer</h2>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm mb-10">
        <table class="min-w-[760px] w-full text-left text-sm">
            <thead class="bg-caramel/20 font-semibold">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Meja</th>
                    <th class="px-4 py-3">Total Tagihan</th>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $pesanan)
                    <tr class="border-b border-almond hover:bg-almond/50">
                        <td class="px-4 py-3 font-mono font-semibold">{{ $pesanan->kode_unik }}</td>
                        <td class="px-4 py-3">{{ $pesanan->nama_pelanggan }}</td>
                        <td class="px-4 py-3">{{ $pesanan->no_meja }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $pesanan->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 space-x-2">
                            <button type="button"
                                    onclick="document.getElementById('validasi-{{ $pesanan->id }}').showModal()"
                                    class="bg-chestnut text-white rounded-lg px-3 py-1.5">
                                Validasi
                            </button>
                            <a href="/kasir/{{ $pesanan->id }}/edit"    
                               class="inline-block border border-caramel text-caramel rounded-lg px-3 py-1.5 hover:bg-caramel hover:text-white">
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-espresso/60">
                            Tidak ada pesanan menunggu validasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>      

    {{-- Modal validasi bukti transfer: satu modal per pesanan, di luar tabel --}}
    @foreach ($pesanans as $pesanan)
        <dialog id="validasi-{{ $pesanan->id }}" class="m-auto w-full max-w-5xl rounded-2xl text-espresso backdrop:bg-espresso/70">

            {{-- Header --}}
            <div class="bg-almond border-b border-caramel/30 flex items-center gap-3 px-7 py-5">
                {{-- Ikon perisai (dari lucide.dev) --}}
                <span class="bg-caramel/20 rounded-full p-2.5">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-chestnut">
                        <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>
                <h3 class="flex-1 text-xl font-semibold">Validasi Bukti Transfer — Pesanan {{ $pesanan->kode_unik }}</h3>
                <button type="button" onclick="this.closest('dialog').close()" class="text-3xl">&times;</button>
            </div>

            <div class="flex">
                {{-- Kiri: gambar bukti + tombol zoom --}}
                <div class="flex-1 bg-almond/50 p-7">
                    <div class="bg-white border border-caramel/30 rounded-xl p-5">
                        <div class="h-[360px] overflow-auto bg-almond rounded-lg">
                            @if ($pesanan->bukti_transfer)
                                <img src="{{ asset('storage/' . $pesanan->bukti_transfer) }}"
                                     alt="Bukti transfer {{ $pesanan->kode_unik }}"
                                     class="gambar-bukti w-full">
                            @else
                                <p class="pt-40 text-center text-espresso/60">Belum ada bukti transfer.</p>
                            @endif
                        </div>

                        <div class="flex justify-end mt-5">
                            <div class="flex items-center gap-4 border border-caramel/30 rounded-full px-5 py-2">
                                <button type="button" onclick="zoom(this, -25)" class="text-lg">−</button>
                                <span class="persen w-12 text-center">100%</span>
                                <button type="button" onclick="zoom(this, 25)" class="text-lg">+</button>
                                <span class="h-5 border-l border-caramel/30"></span>
                                <button type="button" onclick="zoom(this, 0)" class="font-semibold text-chestnut">Reset</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kanan: data pesanan --}}
                <div class="w-[420px] border-l border-caramel/30 p-7 space-y-4">
                    <div class="border border-caramel/30 rounded-xl px-5 py-4 space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-espresso/75">Nama Pelanggan</span>
                            <span class="font-semibold">{{ $pesanan->nama_pelanggan }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-espresso/75">No. Meja</span>
                            <span class="font-semibold">Meja {{ $pesanan->no_meja }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-espresso/75">Waktu</span>
                            <span class="font-semibold">{{ $pesanan->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</span>
                        </div>
                    </div>

                    <h4 class="font-semibold">Rincian Item</h4>
                    <div class="border border-caramel/30 rounded-xl px-5 divide-y divide-caramel/30 text-sm">
                        @foreach ($pesanan->details as $detail)
                            <div class="flex justify-between py-3">
                                <span>{{ $detail->qty }}x {{ $detail->menu->nama_menu }}</span>
                                <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach

                        {{-- Pajak 10% dari total item, sama dengan rumus checkout --}}
                        @php($pajak = (int) round($pesanan->details->sum('subtotal') * 0.10))
                        <div class="flex justify-between py-3 text-espresso/60">
                            <span>Pajak 10%</span>
                            <span>Rp {{ number_format($pajak, 0, ',', '.') }}</span>
                        </div>

                        {{-- Kode transfer = total tagihan - total item - pajak --}}
                        {{-- <div class="flex justify-between py-3 text-espresso/60">
                            <span>Kode transfer</span>
                            <span>+{{ max(0, $pesanan->total_tagihan - $pesanan->details->sum('subtotal') - $pajak) }}</span>
                        </div> --}}
                    </div>

                    <div class="border border-caramel/30 rounded-xl px-5 py-4 space-y-3 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-espresso/75">Total Tagihan Seharusnya</span>
                            <span class="text-lg font-bold">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</span>
                        </div>
                        {{-- Sistem tidak bisa membaca angka di gambar, jadi kasir yang mencocokkan --}}
                        <p class="border-t border-caramel/30 pt-3 text-espresso/75">
                            Cocokkan nominal di bukti transfer dengan total tagihan di atas.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Footer: tombol tolak & konfirmasi --}}
            <div class="bg-almond border-t border-caramel/30 flex justify-end gap-3 px-7 py-5">
                <form action="{{ route('kasir.tolak', $pesanan) }}" method="POST"
                      onsubmit="return confirm('Tolak bukti transfer? Pesanan {{ $pesanan->kode_unik }} akan dibatalkan.')">
                    @csrf
                    @method('PATCH')
                    <button class="bg-red-700 text-white font-semibold rounded-full px-8 py-3">✕ Tolak</button>
                </form>
                <form action="{{ route('kasir.konfirmasi', $pesanan) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="bg-green-700 text-white font-semibold rounded-full px-8 py-3">✓ Konfirmasi</button>
                </form>
            </div>
        </dialog>
    @endforeach

    {{-- ===== Antrean Bayar Tunai ===== --}}
    <h2 class="text-2xl font-bold mt-10 mb-6">Bayar di Kasir (Tunai)</h2>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-caramel/20 font-semibold">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Meja</th>
                    <th class="px-4 py-3">Total Tagihan</th>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tunais as $pesanan)
                    <tr class="border-b border-almond hover:bg-almond/50">
                        <td class="px-4 py-3 font-mono font-semibold">{{ $pesanan->kode_unik }}</td>
                        <td class="px-4 py-3">{{ $pesanan->nama_pelanggan }}</td>
                        <td class="px-4 py-3">{{ $pesanan->no_meja }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $pesanan->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 space-x-2">
                            <button type="button"
                                    onclick="document.getElementById('tunai-{{ $pesanan->id }}').showModal()"
                                    class="bg-chestnut text-white rounded-lg px-3 py-1.5">
                                Validasi
                            </button>
                            <a href="{{ route('kasir.edit', $pesanan) }}"
                               class="inline-block border border-caramel text-caramel rounded-lg px-3 py-1.5 hover:bg-caramel hover:text-white">
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-espresso/60">
                            Tidak ada pesanan tunai menunggu pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal bayar tunai: di luar tabel supaya HTML valid --}}
    @foreach ($tunais as $pesanan)
        <dialog id="tunai-{{ $pesanan->id }}" class="m-auto w-full max-w-5xl rounded-2xl text-espresso backdrop:bg-espresso/70">

            {{-- Header --}}
            <div class="bg-almond border-b border-caramel/30 flex items-center gap-3 px-7 py-5">
                {{-- Ikon dompet (dari lucide.dev) --}}
                <span class="bg-caramel/20 rounded-full p-2.5">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-chestnut">
                        <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/>
                        <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>
                    </svg>
                </span>
                <h3 class="flex-1 text-xl font-semibold">Validasi Pembayaran Tunai — Pesanan {{ $pesanan->kode_unik }}</h3>
                <button type="button" onclick="this.closest('dialog').close()" class="text-3xl">&times;</button>
            </div>

            {{-- Form membungkus isi + footer, karena input ada di kiri dan tombol submit di footer --}}
            <form action="{{ route('kasir.bayar-tunai', $pesanan) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="flex">
                    {{-- Kiri: input uang diterima --}}
                    <div class="flex-1 bg-almond/50 p-7">
                        <div class="h-full bg-white border border-caramel/30 rounded-xl p-6 space-y-5">
                            <div>
                                <p class="text-sm text-espresso/75">Total tagihan</p>
                                <p class="text-3xl font-bold text-chestnut">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</p>
                            </div>

                            <div class="border-t border-caramel/30 pt-5">
                                <label for="uang-{{ $pesanan->id }}" class="block text-sm font-semibold mb-2">Uang diterima</label>
                                <div class="flex items-center gap-3 border border-caramel/40 rounded-lg px-4 py-3 text-xl">
                                    <span class="text-espresso/50">Rp</span>
                                    {{-- Yang dilihat kasir: angka bertitik, misal 35.200 --}}
                                    <input type="text" inputmode="numeric" id="uang-{{ $pesanan->id }}"
                                           required placeholder="0" autocomplete="off"
                                           oninput="hitungKembalian(this, {{ $pesanan->total_tagihan }})"
                                           class="w-full font-semibold outline-none">
                                </div>
                                {{-- Yang dikirim ke server: angka asli tanpa titik, misal 35200 --}}
                                <input type="hidden" name="uang_diterima" class="uang-asli">
                            </div>

                            {{-- Teks & warnanya diubah oleh hitungKembalian() --}}
                            <p class="kembalian rounded-lg px-4 py-3 font-semibold bg-almond text-espresso/60">Masukkan nominal uang.</p>
                        </div>
                    </div>

                    {{-- Kanan: data pesanan --}}
                    <div class="w-[420px] border-l border-caramel/30 p-7 space-y-4">
                        <div class="border border-caramel/30 rounded-xl px-5 py-4 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-espresso/75">Nama Pelanggan</span>
                                <span class="font-semibold">{{ $pesanan->nama_pelanggan }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-espresso/75">No. Meja</span>
                                <span class="font-semibold">Meja {{ $pesanan->no_meja }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-espresso/75">Waktu</span>
                                <span class="font-semibold">{{ $pesanan->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</span>
                            </div>
                        </div>

                        <h4 class="font-semibold">Rincian Item</h4>
                        <div class="border border-caramel/30 rounded-xl px-5 divide-y divide-caramel/30 text-sm">
                            @foreach ($pesanan->details as $detail)
                                <div class="flex justify-between py-3">
                                    <span>{{ $detail->qty }}x {{ $detail->menu->nama_menu }}</span>
                                    <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="border border-caramel/30 rounded-xl px-5 py-4 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-espresso/75">Metode Bayar</span>
                                <span class="font-semibold">Tunai</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-espresso/75">Total Tagihan</span>
                                <span class="text-lg font-bold">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer: Tolak & Terima Bayar (aktif kalau uang cukup), sama seperti modal transfer --}}
                <div class="bg-almond border-t border-caramel/30 flex justify-end gap-3 px-7 py-5">
                    {{-- type="button": tidak mengirim form bayar, tapi mengirim form tolak di bawah --}}
                    <button type="button"
                            onclick="if (confirm('Tolak pesanan {{ $pesanan->kode_unik }}? Pelanggan belum membayar.')) document.getElementById('tolak-tunai-{{ $pesanan->id }}').submit()"
                            class="bg-red-700 text-white font-semibold rounded-full px-8 py-3">
                        ✕ Tolak
                    </button>
                    <button type="submit" disabled
                            class="bg-green-700 text-white font-semibold rounded-full px-8 py-3 disabled:opacity-40">
                        ✓ Terima Bayar
                    </button>
                </div>
            </form>

            {{-- Form tolak di luar form bayar, karena form tidak boleh di dalam form --}}
            <form id="tolak-tunai-{{ $pesanan->id }}" action="{{ route('kasir.tolak-tunai', $pesanan) }}" method="POST">
                @csrf
                @method('PATCH')
            </form>
        </dialog>
    @endforeach

    <script>
        // Tombol zoom di modal validasi: ubah lebar gambar (100% = normal)
        // ubah = +25 (perbesar), -25 (perkecil), 0 (reset)
        function zoom(tombol, ubah) {
            const dialog = tombol.closest('dialog');
            const gambar = dialog.querySelector('.gambar-bukti');
            const teks = dialog.querySelector('.persen');

            let persen = parseInt(teks.textContent) + ubah;
            if (ubah == 0) {
                persen = 100;   // reset
            }
            if (persen < 25) {
                persen = 25;    // batas paling kecil
            }

            teks.textContent = persen + '%';
            if (gambar) {
                gambar.style.width = persen + '%';
            }
        }

        // Dipanggil setiap kali angka di input "Uang diterima" berubah
        function hitungKembalian(input, total) {
            const form = input.closest('form');
            const teks = form.querySelector('.kembalian');
            const tombol = form.querySelector('[type=submit]');

            // Ambil angkanya saja, lalu tampilkan ulang dengan titik ribuan
            const angka = input.value.replace(/\D/g, '');
            const uang = parseInt(angka) || 0;
            input.value = angka ? uang.toLocaleString('id-ID') : '';
            form.querySelector('.uang-asli').value = angka ? uang : '';
            const selisih = uang - total;

            if (selisih < 0) {
                teks.textContent = 'Uang kurang Rp ' + Math.abs(selisih).toLocaleString('id-ID');
                teks.className = 'kembalian rounded-lg px-4 py-3 font-semibold bg-red-50 text-red-700';
                tombol.disabled = true;
            } else {
                teks.textContent = 'Kembalian: Rp ' + selisih.toLocaleString('id-ID');
                teks.className = 'kembalian rounded-lg px-4 py-3 font-semibold bg-green-50 text-green-700';
                tombol.disabled = false;
            }
        }
    </script>
@endsection