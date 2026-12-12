<?php

namespace App\Livewire;

use App\Models\Szczyt;
use Livewire\Component;

class SzukajSzczytow extends Component
{
    public string $fraza = '';

    public function render()
    {
        $szczyty = Szczyt::query()
            ->with('pasmo')
            ->when($this->fraza !== '', function ($zapytanie) {
                $zapytanie->where('nazwa', 'like', '%'.$this->fraza.'%');
            })
            ->orderByDesc('wysokosc')
            ->get();

        return view('livewire.szukaj-szczytow', [
            'szczyty' => $szczyty,
        ]);
    }
}
