<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Empleado extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'cedula',
        'telefono',
        'correo',
        'id_supervisor',
        'qr_code',
        'qr_path',
    ];

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'id_supervisor');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }

    public function empleado()
    {
        return $this->hasMany(Reposo::class);
    }
}