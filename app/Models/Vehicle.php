<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    /******************* Vehicle Relations ****************/
    public function livreur() {
        return $this->belongsTo(Livreur::class, 'livreur_id', 'id');
    }

}
