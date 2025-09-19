<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extaitnaissance extends Model
{
    public function declarationnaissances(){
        return $this->belongsTo(Declarationnaissance::class);
    }
}
