<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Zdobycie extends Model
{
    protected $table = 'zdobycia';

    protected $fillable = ['szczyt_id', 'data_zdobycia', 'notatka'];

    protected function casts(): array
    {
        return [
            'data_zdobycia' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function szczyt(): BelongsTo
    {
        return $this->belongsTo(Szczyt::class);
    }
}
