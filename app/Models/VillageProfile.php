<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'village_name',
        'history',
        'vision',
        'mission',
        'head_of_village',
        'welcome_message',
        'map_embed_url',
        'address',
        'phone',
        'email',
        'logo',
        'organization_members', // Tambahan baru
    ];

    protected $casts = [
        'organization_members' => 'array', // Cast ke array untuk kemudahan manipulasi
    ];
}
