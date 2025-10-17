<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\Admin\EmpleadosExport;
use App\Exports\Admin\AsistenciasHoyExport;
use App\Exports\Admin\AsistenciasExport;
use App\Exports\Admin\RepososExport;
use App\Exports\Admin\SupervisoresExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ExportarController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Exportar',[
            'auth' => [
                'user' => $request->user()
            ]
        ]);
    }

    public function empleados()
    {
        return Excel::download(new EmpleadosExport, 'empleados.xlsx');
    }

    public function asistenciasHoy() 
    {
        return Excel::download(new AsistenciasHoyExport, 'asistencias_hoy.xlsx');
    }

    public function asistencias() 
    {
        return Excel::download(new AsistenciasExport, 'total_asistencias.xlsx');
    }

    public function reposos() 
    {
        return Excel::download(new RepososExport, 'reposos.xlsx');
    }

    public function supervisores()
    {
        return Excel::download(new SupervisoresExport, 'supervisores.xlsx');
    }
}
