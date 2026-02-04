<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NumeroModel extends Model
{
    protected $table = 'registros';
    protected $fillable = [
        'numero'
    ];
}
