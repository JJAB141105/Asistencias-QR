<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reposo extends Model
{
    protected $fillable = [
        'empleado_id',
        'inicio',
        'culminacion',
        'motivo',
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }
}
