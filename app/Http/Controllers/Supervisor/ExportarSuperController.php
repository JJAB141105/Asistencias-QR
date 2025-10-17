<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Exports\Supervisor\EmpleadosSuperExport;
use App\Exports\Supervisor\AsistenciasHoySuperExport;
use App\Exports\Supervisor\AsistenciasSuperExport;
use App\Exports\Supervisor\RepososSuperExport;

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ExportarSuperController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Supervisor/Exportar',[
            'auth' => [
                'user' => $request->user()
            ]
        ]);
    }

    public function empleados(Request $request)
    {
        return Excel::download(new EmpleadosSuperExport($request->user()->id), 'empleados.xlsx');
    }

    public function asistenciasHoy(Request $request) 
    {
        return Excel::download(new AsistenciasHoySuperExport($request->user()->id), 'asistencias_hoy.xlsx');
    }

    public function asistencias(Request $request) 
    {
        return Excel::download(new AsistenciasSuperExport($request->user()->id), 'total_asistencias.xlsx');
    }

    public function reposos(Request $request) 
    {
        return Excel::download(new RepososSuperExport($request->user()->id), 'reposos.xlsx');
    }
}
