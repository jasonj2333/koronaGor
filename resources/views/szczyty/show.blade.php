@extends('layouts.korona')

@section('tytul')
{{ $szczyt->nazwa }}
@endsection

@section('content')
    <p><a href="{{ route('szczyty.index') }}">Wróć do listy</a></p>

    @if (session('status'))
        <p class="komunikat">{{ session('status') }}</p>
    @endif

    <img class="zdjecie" src="{{ asset('img/szczyty/'.$szczyt->slug.'.jpg') }}" alt="{{ $szczyt->nazwa }}">
    <h1>{{ $szczyt->nazwa }}</h1>
    <p>{{ $szczyt->pasmo->nazwa }} · {{ $szczyt->wysokosc }} m n.p.m.</p>
    <p>{{ $szczyt->opis }}</p>

    <h2>Twoje wejście</h2>

    @auth
        @if ($mojeZdobycie)
            <p class="zdobyty">
                Zdobyty {{ $mojeZdobycie->data_zdobycia->format('d.m.Y') }}
                @if ($mojeZdobycie->notatka)
                    — {{ $mojeZdobycie->notatka }}
                @endif
            </p>
            <form method="post" action="{{ route('zdobycia.destroy', $mojeZdobycie) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="usun">Usuń to zdobycie</button>
            </form>
        @else
            <form class="formularz" method="post" action="{{ route('zdobycia.store', $szczyt) }}">
                @csrf
                <label>
                    Data wejścia
                    <input type="date" name="data_zdobycia" value="{{ old('data_zdobycia') }}">
                </label>
                @error('data_zdobycia')
                    <p class="blad">{{ $message }}</p>
                @enderror
                <label>
                    Notatka
                    <input type="text" name="notatka" value="{{ old('notatka') }}" maxlength="200">
                </label>
                @error('notatka')
                    <p class="blad">{{ $message }}</p>
                @enderror
                <button type="submit">Zapisz zdobycie</button>
            </form>
        @endif
    @else
        <p><a href="{{ route('login') }}">Zaloguj się</a>, żeby zapisać ten szczyt.</p>
    @endauth
@endsection