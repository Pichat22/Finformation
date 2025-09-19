<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registre extends Model
{
    public function declarationnaissances(){
        return $this->hasMany(Declarationnaissance::class);
    }
}
