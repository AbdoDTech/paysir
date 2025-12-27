<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livreur extends Model
{
    use HasFactory;

    
    /******************* Livreur Relations ****************/
    public function createdBy() {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function missions() {
        return $this->hasMany(Mission::class, 'livreur_id', 'id');
    }

    public function vehicle() {
        return $this->hasMany(Vehicle::class, 'livreur_id', 'id');
    }
}
