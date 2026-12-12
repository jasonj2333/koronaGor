<div>
    <div class="filtry">
        <label>
            Szukaj
            <input type="search" wire:model.live="fraza" placeholder="np. Śnieżka">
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
