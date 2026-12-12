<div>
    <div class="filtry">
        <label>
            Szukaj
            <input type="search" wire:model.live="fraza" placeholder="np. Śnieżka">
        </label>
        <label>
            Pasmo
            <select wire:model.live="pasmoId">
                <option value="">Wszystkie pasma</option>
                @foreach ($pasma as $pasmo)
                    <option value="{{ $pasmo->id }}">{{ $pasmo->nazwa }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <p class="meta">Znaleziono: {{ $szczyty->count() }}</p>

    <div class="siatka">
        @forelse ($szczyty as $szczyt)
            <x-karta-szczytu :szczyt="$szczyt" />
        @empty
            <p>Nic nie pasuje do filtra.</p>
        @endforelse
    </div>
</div>
