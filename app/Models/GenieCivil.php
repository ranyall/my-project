<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GenieCivil extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'type_travaux',
        'date_debut',
        'date_fin',
        'responsable',
        'statut',
        'remarques',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }
}
