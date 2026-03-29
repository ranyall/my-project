<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EquipementRadio extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'technologie',
        'type_equipement',
        'fournisseur',
        'modele',
        'date_installation',
        'statut',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }
}
