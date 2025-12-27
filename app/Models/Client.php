<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    /******************* Categories Relations ****************/
    public function missions() {
        return $this->hasMany(Mission::class, 'client_id', 'id');
    }
}
