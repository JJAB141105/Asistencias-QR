<?php

namespace App\Exports\Admin;

use App\Models\Empleado;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;


class EmpleadosExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    public function query()
    {
        return Empleado::query()
        ->with('supervisor')
        ->orderBy('nombre', 'asc');
    }

    public function map($empleado): array
    {
        return [ 
            $empleado->nombre ?? '',
            $empleado->apellido ?? '',
            $empleado->cedula ?? '',
            $empleado->correo ?? '',
            $empleado->telefono ?? '',
            $empleado->supervisor->name ?? '',
            $empleado->created_at?->format('Y-m-d') ?? '',
        ];
    }

    public function headings(): array
    {
        return [
            'Nombre',
            'Apellido',
            'Cedula',
            'Correo Electronico',
            'Telefono',
            'Supervisor',
            'Fecha registro',
        ];
    }
}

