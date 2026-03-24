<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Imagine extends Model
{
    protected $table = 'imagini';

    protected $fillable = ['imagine'];

    public function produse(): HasMany
    {
        return $this->hasMany(Produs::class, 'imagine_id');
    }

    /**
     * Returns the public URL of the image.
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/imagini/' . $this->imagine);
    }
}
