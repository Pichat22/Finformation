<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hopital extends Model
{
    protected $table = 'hopitaux';  

    public function declarationnaissances(){
        return $this->hasMany(Declarationnaissance::class);
    
    } 
    public function communes(){
        return $this->belongsTo(Commune::class);
    }
}
