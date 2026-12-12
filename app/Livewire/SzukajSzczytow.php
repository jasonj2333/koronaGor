<?php

namespace App\Livewire;

use App\Models\Pasmo;
use App\Models\Szczyt;
use Livewire\Component;

class SzukajSzczytow extends Component
{
    public string $fraza = '';

    public string $pasmoId = '';

    public function render()
    {
        $szczyty = Szczyt::query()
            ->with('pasmo')
            ->when($this->fraza !== '', function ($zapytanie) {
                $zapytanie->where('nazwa', 'like', '%'.$this->fraza.'%');
            })
            ->when($this->pasmoId !== '', function ($zapytanie) {
                $zapytanie->where('pasmo_id', $this->pasmoId);
            })
            ->orderByDesc('wysokosc')
            ->get();

        return view('livewire.szukaj-szczytow', [
            'szczyty' => $szczyty,
            'pasma' => Pasmo::query()->orderBy('nazwa')->get(),
        ]);
    }
}
