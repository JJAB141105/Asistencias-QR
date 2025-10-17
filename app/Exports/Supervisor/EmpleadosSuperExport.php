<?php

namespace App\Exports\Supervisor;

use App\Models\Empleado;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class EmpleadosSuperExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    protected $supervisorId;

    public function __construct($supervisorId)
    {
        $this->supervisorId = $supervisorId;
    }

    public function query()
    {
        return Empleado::query()
            ->with('supervisor')
            ->orderBy('nombre', 'asc')
            ->where('id_supervisor', $this->supervisorId);
    }

    public function map($empleado): array
    {
        return [
            $empleado->nombre ?? '',
            $empleado->apellido ?? '',
            $empleado->cedula ?? '',
            $empleado->correo ?? '',
            $empleado->telefono ?? '',
            optional($empleado->supervisor)->name ?? '',
            $empleado->created_at?->format('Y-m-d') ?? '',
        ];
    }

    public function headings(): array
    {
        return [
            'Nombre',
            'Apellido',
            'Cédula',
            'Correo Electrónico',
            'Teléfono',
            'Supervisor',
            'Fecha de Registro',
        ];
    }
}

