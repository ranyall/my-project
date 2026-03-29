<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'nom_projet',
        'date_debut',
        'date_fin_prevue',
        'date_fin_reelle',
        'budget',
        'statut_projet',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }
}
