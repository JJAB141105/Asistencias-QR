<?php

namespace App\Exports\Admin;

use App\Models\Asistencia;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Carbon\Carbon;

class AsistenciasHoyExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    public function query()
    {
        return Asistencia::query()
            ->with('empleado')
            ->whereDate('fecha_hora', Carbon::today())
            ->orderBy('fecha_hora', 'desc');
    }

    public function map($asistencia): array
    {
        return [
            $asistencia->empleado->nombre ?? '',
            $asistencia->empleado->apellido ?? '',
            $asistencia->empleado->cedula ?? '',
            $asistencia->tipo ?? '',
            $asistencia->fecha_hora ?? '',
        ];
    }

    public function headings(): array
    {
        return [
            'Nombre',
            'Apellido',
            'Cedula',
            'Tipo',
            'Fecha - Hora',
        ];
    }
}