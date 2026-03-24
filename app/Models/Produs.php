<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produs extends Model
{
    protected $table = 'produse';

    protected $fillable = [
        'nume',
        'pret',
        'imagine_id',
        'cantitate',
        'producator',
        'nota',
    ];

    protected $casts = [
        'pret'      => 'decimal:2',
        'cantitate' => 'integer',
        'nota'      => 'integer',
    ];

    public function imagine(): BelongsTo
    {
        return $this->belongsTo(Imagine::class, 'imagine_id');
    }
}
