<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asistencia;
use App\Models\Empleado;
use App\Models\User;
use App\Models\Reposo; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;    
use Carbon\Carbon;

class AsistenciaController extends Controller
{
    //Asistencia.vue
    public function index(Request $request)
    {
        return Inertia::render('Admin/Asistencias', [
            'asistencias' => Asistencia::with('empleado', 'user')
                ->whereDate('fecha_hora', Carbon::today())
                ->orderBy('fecha_hora', 'desc')
                ->paginate(9),
            'totalAsistencias' => Asistencia::with('empleado')->count(),
            'entradas' => Asistencia::where('tipo', '=', 'Entrada')->count(),
            'salidas' => Asistencia::where('tipo', '=', 'Salida')->count(),
            'entradasHoy' => Asistencia::where('tipo', '=', 'Entrada')
                ->whereDate('fecha_hora', Carbon::today())
                ->count(),
            'salidasHoy' => Asistencia::where('tipo', '=', 'Salida')
                ->whereDate('fecha_hora', Carbon::today())
                ->count(),
            'auth' => [
                'user' => $request->user(),
            ],
        ]);
    }

    //Asistencia.vue
    public function asistencias(Request $request)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'asistencias' => Asistencia::with('empleado', 'user')
                    ->whereDate('fecha_hora', Carbon::today())
                    ->orderBy('fecha_hora', 'desc')
                    ->paginate(9),
                'totalAsistencias' => Asistencia::with('empleado')->count(),
                'entradas' => Asistencia::where('tipo', '=', 'Entrada')->count(),
                'salidas' => Asistencia::where('tipo', '=', 'Salida')->count(),
                'entradasHoy' => Asistencia::where('tipo', '=', 'Entrada')
                    ->whereDate('fecha_hora', Carbon::today())
                    ->count(),
                'salidasHoy' => Asistencia::where('tipo', '=', 'Salida')
                    ->whereDate('fecha_hora', Carbon::today())
                    ->count(),
            ]);
        }

        return Inertia::render('Admin/Asistencias', [
            'asistencias' => Asistencia::with('empleado', 'user')
                ->whereDate('fecha_hora', Carbon::today())
                ->orderBy('fecha_hora', 'desc')
                ->paginate(9),
            'totalAsistencias' => Asistencia::with('empleado')->count(),
            'entradas' => Asistencia::where('tipo', '=', 'Entrada')->count(),
            'salidas' => Asistencia::where('tipo', '=', 'Salida')->count(),
            'entradasHoy' => Asistencia::where('tipo', '=', 'Entrada')
                ->whereDate('fecha_hora', Carbon::today())
                ->count(),
            'salidasHoy' => Asistencia::where('tipo', '=', 'Salida')
                ->whereDate('fecha_hora', Carbon::today())
                ->count(),
        ]);
    }

    //AsistenciaTotal.vue
    public function asistenciasTotal (Request $request)
    {
        return Inertia::render('Admin/AsistenciasTotal', [
            'asistencias' => Asistencia::with('empleado', 'user')
                ->orderBy('fecha_hora', 'desc')
                ->paginate(9),
            'entradas' => Asistencia::where('tipo', '=', 'Entrada')->count(),
            'salidas' => Asistencia::where('tipo', '=', 'Salida')->count(),
            'auth' => [
                'user' => $request->user(),
            ],
        ]);
    }

    //AsistenciaTotal.vue
    public function asistenciasTotalRecarga (Request $request)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'asistencias' => Asistencia::with('empleado', 'user')
                    ->orderBy('fecha_hora', 'desc')
                    ->paginate(9),
                'entradas' => Asistencia::where('tipo', '=', 'Entrada')->count(),
                'salidas' => Asistencia::where('tipo', '=', 'Salida')->count(),
            ]);
        }

        return Inertia::render('Admin/AsistenciasTotal', [
            'asistencias' => Asistencia::with('empleado', 'user')
                ->orderBy('fecha_hora', 'desc')
                ->paginate(9),
            'entradas' => Asistencia::where('tipo', '=', 'Entrada')->count(),
            'salidas' => Asistencia::where('tipo', '=', 'Salida')->count(),
        ]);
    }

    //Escaner.vue
    public function asistenciasRecientes ()
    {
        return Inertia::render('Admin/EscanerQR', [
            'asistenciasRecientes' => Asistencia::with('empleado', 'user')
                ->whereDate('fecha_hora', Carbon::today())
                ->latest()
                ->take(7)
                ->get(),
            'entradasHoy' => Asistencia::where('tipo', '=', 'Entrada')
                ->whereDate('fecha_hora', Carbon::today())
                ->count(),
            'salidasHoy' => Asistencia::where('tipo', '=', 'Salida')
                ->whereDate('fecha_hora', Carbon::today())
                ->count(),
            'success' => session('success'),
        ]);
    }

    //Escaner.vue
    public function recargaAsistenciaRecientes ()
    {
        return response()->json([
            'asistenciasRecientes' => Asistencia::with('empleado', 'user')
                ->whereDate('fecha_hora', Carbon::today())
                ->latest()
                ->take(7)
                ->get(),
            'entradasHoy' => Asistencia::where('tipo', '=', 'Entrada')
                ->whereDate('fecha_hora', Carbon::today())
                ->count(),
            'salidasHoy' => Asistencia::where('tipo', '=', 'Salida')
                ->whereDate('fecha_hora', Carbon::today())
                ->count(),
        ]);
    }

    //Escaner.vue
    public function registrar(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string',
        ]);

        $cedula = $request->codigo;

        $empleado = Empleado::where('qr_code', $cedula)->first();

        if (!$empleado) {
            return response()->json(['success' => false, 'message' => 'Empleado no encontrado.'], 404);
        }

        // Verificar si el empleado está en reposo activo
        $ahora = Carbon::now();
        $reposoActivo = Reposo::where('empleado_id', $empleado->id)
            ->where('inicio', '<=', $ahora)
            ->where('culminacion', '>=', $ahora)
            ->exists();

        if ($reposoActivo) {
            return response()->json(['success' => false, 'message' => 'Empleado en reposo.'], 403);
        }

        // Verificar asistencias del día
        $hoy = Carbon::today();
        $asistenciasHoy = Asistencia::where('empleado_id', $empleado->id)
            ->whereDate('fecha_hora', $hoy)
            ->orderBy('fecha_hora')
            ->get();

        if ($asistenciasHoy->count() === 0) {
            $asistencia = Asistencia::create([
                'empleado_id' => $empleado->id,
                'fecha_hora' => now(),
                'tipo' => 'entrada',
            ]);
            $asistencia->load('empleado', 'user');

            return response()->json(['success' => true, 'message' => 'Entrada registrada.']);
        }

        if ($asistenciasHoy->count() === 1 && $asistenciasHoy->first()->tipo === 'Entrada') {
            Asistencia::create([
                'empleado_id' => $empleado->id,
                'fecha_hora' => now(),
                'tipo' => 'salida',
            ]);
            return response()->json(['success' => true, 'message' => 'Salida registrada.']);
        }

        return response()->json(['success' => false, 'message' => 'Ya se registro entrada y salida.'], 400);
    }
}