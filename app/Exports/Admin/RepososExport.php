<?php

namespace App\Exports\Admin;

use App\Models\Reposo;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RepososExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    public function query()
    {
        return Reposo::query()
            ->with('empleado')
            ->orderBy('inicio', 'desc');
    }

    public function map($reposo): array
    {
        return [
            $reposo->empleado->nombre ?? '',
            $reposo->empleado->apellido ?? '',
            $reposo->inicio ?? '',
            $reposo->culminacion ?? '',
            $reposo->motivo ?? '',
        ];
    }

    public function headings(): array
    {
        return [
            'Nombre',
            'Apellido',
            'Fecha Inicio',
            'Fecha Culminacion',
            'Motivo',
        ];
    }
}