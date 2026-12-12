<?php

namespace App\Http\Controllers;

use App\Models\Szczyt;
use App\Models\Zdobycie;
use Illuminate\Http\Request;

class ZdobycieController extends Controller
{
    public function store(Request $request, Szczyt $szczyt){
        $dane = $request->validate([
            'data_zdobycia' => ['required', 'date', 'before_or_equal:today'],
            'notatka' => ['nullable', 'string', 'max:200'],
        ], [
            'data_zdobycia.required' => 'Podaj datę wejścia.',
            'data_zdobycia.date' => 'To nie jest poprawna data.',
            'data_zdobycia.before_or_equal' => 'Data nie może być z przyszłości.',
            'notatka.max' => 'Notatka może mieć najwyżej 200 znaków.',
        ]);

        $juzJest = $request->user()->zdobycia()->where('szczyt_id', $szczyt->id)->exists();

        if($juzJest){
            return back()->withInput()->withErrors(['data_zdobycia' => 'Ten szczyt jest już w twojej koronie']);
        }

        $request->user()->zdobycia()->create([
            'szczyt_id' => $szczyt->id,
            'data_zdobycia' => $dane['data_zdobycia'],
            'notatka' => $dane['notatka'] ?? null,
        ]);

        return redirect()->route('szczyty.show', $szczyt)->with('status', 'Zapisano zdobycie');
    }

    public function moja(Request $request)
    {
        $user = $request->user();

        $zdobycia = $user->zdobycia()
            ->with('szczyt.pasmo')
            ->orderByDesc('data_zdobycia')
            ->get();

        $wszystkie = Szczyt::query()->count();

        $brakujace = Szczyt::query()
            ->with('pasmo')
            ->whereDoesntHave('zdobycia', function ($zapytanie) use ($user) {
                $zapytanie->where('user_id', $user->id);
            })
            ->orderByDesc('wysokosc')
            ->get();

        $procent = 0;
        if ($wszystkie > 0) {
            $procent = round($zdobycia->count() / $wszystkie * 100);
        }

        return view('korona.moja', [
            'zdobycia' => $zdobycia,
            'wszystkie' => $wszystkie,
            'procent' => $procent,
            'brakujace' => $brakujace,
        ]);
    }

    public function destroy(Request $request, Zdobycie $zdobycie)
    {
        abort_unless($zdobycie->user_id === $request->user()->id, 403);

        $zdobycie->delete();

        return back()->with('status', 'Usunięto zdobycie.');
    }
}
