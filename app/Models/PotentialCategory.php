<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PotentialCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    // Perbaikan: Pastikan foreign key benar
    public function potentials(): HasMany
    {
        return $this->hasMany(VillagePotential::class, 'potential_category_id');
    }
}
