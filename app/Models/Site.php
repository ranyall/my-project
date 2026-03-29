<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Site extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_site',
        'adresse',
        'latitude',
        'longitude',
        'type_zone',
        'statut_site',
    ];

    public function projets()
    {
        return $this->hasMany(Project::class);
    }
}
