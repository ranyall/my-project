<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contrat extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'fournisseur',
        'date_signature',
        'date_expiration',
        'montant',
        'projet_id',
    ];

    public function projet()
    {
        return $this->belongsTo(Project::class);
    }
}
