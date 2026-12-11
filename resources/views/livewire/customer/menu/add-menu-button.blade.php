<div>
    <button type="button" wire:click="add" wire:loading.attr="disabled" wire:target="add"
        class="flex items-center justify-center gap-1 rounded-full bg-[#a93800] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#913100] active:scale-95 disabled:cursor-wait disabled:opacity-60">

        {{-- Tampilan normal --}}
        <span wire:loading.remove wire:target="add">
            + Tambah
        </span>

        {{-- Tampilan ketika sedang diproses --}}
        <span wire:loading wire:target="add">
            <svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
        </span>
    </button>

    {{-- Pesan kesalahan --}}
    @error('menu')
        <p class="mt-1 text-xs text-red-500">
            {{ $message }}
        </p>
    @enderror
</div>
