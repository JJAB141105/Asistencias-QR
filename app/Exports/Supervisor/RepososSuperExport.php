<?php

namespace App\Exports\Supervisor;

use App\Models\Reposo;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RepososSuperExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    protected $supervisorId;

    public function __construct($supervisorId)
    {
        $this->supervisorId = $supervisorId;
    }

    public function query()
    {
        return Reposo::query()
            ->with('empleado')
            ->orderBy('inicio', 'desc')
            ->whereHas('empleado', function ($q) {
                $q->where('id_supervisor', $this->supervisorId);
            });
    }

    public function map($reposo): array
    {
        return [
            optional($reposo->empleado)->nombre ?? '',
            optional($reposo->empleado)->apellido ?? '',
            optional($reposo->empleado)->cedula ?? '',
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
            'Cédula',
            'Fecha Inicio',
            'Fecha Fin',
            'Motivo',
        ];
    }
}
