<?php

namespace App\Exports\Supervisor;

use App\Models\Asistencia;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AsistenciasHoySuperExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    protected $supervisorId;

    public function __construct($supervisorId)
    {
        $this->supervisorId = $supervisorId;
    }

    public function query()
    {
        return Asistencia::query()
            ->with('empleado')
            ->orderBy('fecha_hora', 'desc')
            ->whereHas('empleado', function ($q) {
                $q->where('id_supervisor', $this->supervisorId);
            })
            ->whereDate('fecha_hora', today());
    }

    public function map($asistencia): array
    {
        return [
            optional($asistencia->empleado)->nombre ?? '',
            optional($asistencia->empleado)->apellido ?? '',
            optional($asistencia->empleado)->cedula ?? '',
            $asistencia->tipo ?? '',
            $asistencia->fecha_hora ?? '',
        ];
    }

    public function headings(): array
    {
        return [
            'Nombre',
            'Apellido',
            'Cédula',
            'Tipo',
            'Fecha - Hora',
        ];
    }
}

