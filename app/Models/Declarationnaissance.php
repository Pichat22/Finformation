<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Declarationnaissance extends Model
{
    public function users(){
        return $this->belongsTo(User::class);
    }
    public function nouveaunes(){
        return $this->belongsTo(Nouveaune::class);
    }
    public function registrenaissances(){
        return $this->belongsTo(Registrenaissance::class);
    }

    public function hopitals(){
        return $this->belongsTo(Hopital::class);
    }
    public function extraitnaissances(){
        return $this->hasOne(Extraitnaissance::class);
    }
}
