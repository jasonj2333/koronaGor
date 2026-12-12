@extends('layouts.korona')

@section('tytul', 'Moja Korona')

@section('content')
    <h1>Moja Korona</h1>

    @if (session('status'))
        <p class="komunikat">{{ session('status') }}</p>
    @endif

    <p class="lead">Zdobyte: <strong>{{ $zdobycia->count() }} / {{ $wszystkie }}</strong></p>
    <div class="postep">
        <span style="width: {{ $procent }}%"></span>
    </div>

    <h2>Zdobyte szczyty</h2>
    @forelse ($zdobycia as $zdobycie)
        <div class="wiersz-zdobycia">
            <div>
                <a href="{{ route('szczyty.show', $zdobycie->szczyt) }}">{{ $zdobycie->szczyt->nazwa }}</a>
                <p class="meta">
                    {{ $zdobycie->szczyt->pasmo->nazwa }} · {{ $zdobycie->data_zdobycia->format('d.m.Y') }}
                    @if ($zdobycie->notatka)
                        · {{ $zdobycie->notatka }}
                    @endif
                </p>
            </div>
            <form method="post" action="{{ route('zdobycia.destroy', $zdobycie) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="usun">Usuń</button>
            </form>
        </div>
    @empty
        <p>Nie masz jeszcze żadnego szczytu. Otwórz kartę szczytu i zapisz wejście.</p>
    @endforelse

    <h2>Brakuje Ci</h2>
    <div class="siatka">
        @forelse ($brakujace as $szczyt)
            <x-karta-szczytu :szczyt="$szczyt" />
        @empty
            <p>Korona zamknięta. Masz wszystkie szczyty.</p>
        @endforelse
    </div>
@endsection