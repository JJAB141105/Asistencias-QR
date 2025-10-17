<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asistencia extends Model
{
    protected $fillable = [
        'empleado_id',
        'fecha_hora',
        'tipo',
    ];

    public function empleado() {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    public function user() 
    {
        return $this->belongsTo(User::class);
    }
}
