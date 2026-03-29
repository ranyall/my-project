<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Electrification extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'type_alimentation',
        'puissance',
        'nb_batteries',
        'a_groupe_secours',
        'date_installation',
        'statut',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }
}
