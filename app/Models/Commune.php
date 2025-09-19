<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    public function hopitals(){
        return $this->hasMany(Hopital::class);
    
    } 
}
