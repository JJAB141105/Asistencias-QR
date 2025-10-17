<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Asistencia;
use App\Models\Empleado;
use App\Models\Comentario;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardSuperController extends Controller
{
    public function index(Request $request) 
    {
        return Inertia::render('Supervisor/Dashboard', [
            'totalEmpleados' => Empleado::where('id_supervisor', $request->user()->id)
                ->count(),
            'totalAsistencias' => Empleado::where('id_supervisor', $request->user()->id)
                ->join('asistencias', 'empleados.id', '=', 'asistencias.empleado_id')
                ->whereDate('asistencias.created_at', today())
                ->where('asistencias.tipo', 'entrada')
                ->count(),
            'comentarios' => Comentario::with('user')
                ->latest()
                ->take(8)
                ->get(),
            'asistenciasRecientes' => Asistencia::with('empleado')
                ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)
                ->pluck('id'))
                ->latest('created_at')
                ->take(5)
                ->get(),
            'totalReposos' => Empleado::where('id_supervisor', $request->user()->id)
                ->join('reposos', 'empleados.id', '=', 'reposos.empleado_id')
                ->where(function($query) {
                    $query->whereNull('reposos.culminacion')
                        ->orWhereDate('reposos.culminacion', '>=', today());
                })
                ->count(),
            'auth' => [
                'user' => $request->user(),
            ]
        ]);
    }

    public function recarga(Request $request)
    {
        return response()->json([
            'totalEmpleados' => Empleado::where('id_supervisor', $request->user()->id)
                ->count(),
            'totalAsistencias' => Empleado::where('id_supervisor', $request->user()->id)
                ->join('asistencias', 'empleados.id', '=', 'asistencias.empleado_id')
                ->whereDate('asistencias.created_at', today())
                ->where('asistencias.tipo', 'entrada')
                ->count(),
            'comentarios' => Comentario::with('user')
                ->latest()
                ->take(8)
                ->get(),
            'asistenciasRecientes' => Asistencia::with('empleado')
                ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)
                ->pluck('id'))
                ->latest('created_at')
                ->take(5)
                ->get(),
            'totalReposos' => Empleado::where('id_supervisor', $request->user()->id)
                ->join('reposos', 'empleados.id', '=', 'reposos.empleado_id')
                ->where(function($query) {
                    $query->whereNull('reposos.culminacion')
                        ->orWhereDate('reposos.culminacion', '>=', today());
                })
                ->count(),
        ]);
    }
}
