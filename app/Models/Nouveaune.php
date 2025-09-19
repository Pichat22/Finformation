<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nouveaune extends Model
{
    public function declarationnaissances(){
        return $this->hasOne(Declarationnaissance::class);
    }
}
