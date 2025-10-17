<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Empleado;
use App\Models\Asistencia;
use App\Models\User;
use App\Models\Comentario;
use App\Models\Reposo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Dashboard', [
            'totalEmpleados' => Empleado::count(),
            'totalAsistencias' => Asistencia::whereDate('created_at', today())
                ->where('tipo', 'entrada')
                ->count(),
            'supervisores' => User::where('role', 'supervisor')->get(),
            'usuariosActivos' => DB::table('sessions')
                ->whereNotNull('user_id')
                ->pluck('user_id')
                ->unique(),
            'totalSupervisores' => User::where('role', 'supervisore')->count(),
            'comentarios' => Comentario::with('user')
                ->latest()  
                ->take(8)
                ->get(),
            'asistenciasRecientes' => Asistencia::with('empleado', 'user')
                ->latest()
                ->take(5)
                ->get(),
            'totalReposos' => Reposo::where(function($query) {
                $query->whereNull('culminacion')
                    ->orWhereDate('culminacion', '>=', today());
                })
                ->count(),
        ]);
    }

    public function recarga()
    {
        return response()->json([
            'totalEmpleados' => Empleado::count(),
            'totalAsistencias' => Asistencia::whereDate('created_at', today())
                ->where('tipo', 'entrada')
                ->count(),
            'supervisores' => User::where('role', 'supervisor')->get(),
            'usuariosActivos' => DB::table('sessions')
                ->whereNotNull('user_id')
                ->pluck('user_id')
                ->unique(),
            'totalSupervisores' => User::where('role', 'supervisor')->count(),
            'comentarios' => Comentario::with('user')
                ->latest()  
                ->take(8)
                ->get(),
            'asistenciasRecientes' => Asistencia::with('empleado', 'user')
                ->latest()
                ->take(5)
                ->get(),
            'totalReposos' => Reposo::where(function($query) {
                $query->whereNull('culminacion')
                    ->orWhereDate('culminacion', '>=', today());
            })->count(),
        ]);
    }
}
