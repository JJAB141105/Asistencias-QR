<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Asistencia;
use App\Models\Empleado;
use App\Models\User;
use App\Models\Reposo;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

//solucionar problemas 

class AsistenciasController extends Controller
{
    //Asistencia.vue
    public function index(Request $request)
    {
        return Inertia::render('Supervisor/Asistencias', [
            'asistencias' => Asistencia::with('empleado', 'user')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->whereDate('asistencias.fecha_hora', Carbon::today())
                ->orderBy('asistencias.fecha_hora', 'desc')
                ->paginate(9),
            'totalAsistencias' => Asistencia::with('empleado')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->count(),
            'entradas' => Asistencia::where('tipo', '=', 'Entrada')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->count(),
            'salidas' => Asistencia::where('tipo', '=', 'Salida')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->count(),
            'entradasHoy' => Asistencia::where('tipo', '=', 'Entrada')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->whereDate('asistencias.fecha_hora', Carbon::today())
                ->count(),
            'salidasHoy' => Asistencia::where('tipo', '=', 'Salida')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->whereDate('asistencias.fecha_hora', Carbon::today())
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
                    ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                    ->where('empleados.id_supervisor', $request->user()->id)
                    ->whereDate('asistencias.fecha_hora', Carbon::today())
                    ->orderBy('asistencias.fecha_hora', 'desc')
                    ->paginate(9),
                'totalAsistencias' => Asistencia::with('empleado')
                    ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                    ->where('empleados.id_supervisor', $request->user()->id)
                    ->count(),
                'entradas' => Asistencia::where('tipo', '=', 'Entrada')
                    ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                    ->where('empleados.id_supervisor', $request->user()->id)
                    ->count(),
                'salidas' => Asistencia::where('tipo', '=', 'Salida')
                    ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                    ->where('empleados.id_supervisor', $request->user()->id)
                    ->count(),
                'entradasHoy' => Asistencia::where('tipo', '=', 'Entrada')
                    ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                    ->where('empleados.id_supervisor', $request->user()->id)
                    ->whereDate('asistencias.fecha_hora', Carbon::today())
                    ->count(),
                'salidasHoy' => Asistencia::where('tipo', '=', 'Salida')
                    ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                    ->where('empleados.id_supervisor', $request->user()->id)
                    ->whereDate('asistencias.fecha_hora', Carbon::today())
                    ->count(),
            ]);
        }

        return Inertia::render('Supervisor/Asistencias', [
            'asistencias' => Asistencia::with('empleado', 'user')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id') 
                ->where('empleados.id_supervisor', $request->user()->id)
                ->whereDate('asistencias.fecha_hora', Carbon::today())
                ->orderBy('asistencias.fecha_hora', 'desc')
                ->paginate(9),
            'totalAsistencias' => Asistencia::with('empleado')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->count(),
            'entradas' => Asistencia::where('tipo', '=', 'Entrada')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->count(),
            'salidas' => Asistencia::where('tipo', '=', 'Salida')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->count(),
            'entradasHoy' => Asistencia::where('tipo', '=', 'Entrada')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->whereDate('asistencias.fecha_hora', Carbon::today())
                ->count(),
            'salidasHoy' => Asistencia::where('tipo', '=', 'Salida')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->whereDate('asistencias.fecha_hora', Carbon::today())
                ->count(),
        ]);
    }

    //AsistenciaTotal.vue
    public function asistenciasTotal (Request $request)
    {
        return Inertia::render('Supervisor/AsistenciasTotal', [
            'asistencias' => Asistencia::with('empleado', 'user')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->orderBy('asistencias.fecha_hora', 'desc')
                ->paginate(9),
            'entradas' => Asistencia::where('tipo', '=', 'Entrada')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->count(),
            'salidas' => Asistencia::where('tipo', '=', 'Salida')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->count(),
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
                    ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                    ->where('empleados.id_supervisor', $request->user()->id)
                    ->orderBy('asistencias.fecha_hora', 'desc')
                    ->paginate(9),
                'entradas' => Asistencia::where('tipo', '=', 'Entrada')
                    ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                    ->where('empleados.id_supervisor', $request->user()->id)
                    ->count(),
                'salidas' => Asistencia::where('tipo', '=', 'Salida')
                    ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                    ->where('empleados.id_supervisor', $request->user()->id)
                    ->count(),
            ]);
        }

        return Inertia::render('Supervisor/AsistenciasTotal', [
            'asistencias' => Asistencia::with('empleado', 'user')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->orderBy('asistencias.fecha_hora', 'desc')
                ->paginate(9),
            'entradas' => Asistencia::where('tipo', '=', 'Entrada')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->count(),
            'salidas' => Asistencia::where('tipo', '=', 'Salida')
                ->join('empleados', 'asistencias.empleado_id', '=', 'empleados.id')
                ->where('empleados.id_supervisor', $request->user()->id)
                ->count(),
        ]);
    }

    //Escaner.vue
    public function asistenciasRecientes(Request $request) 
    {
        return Inertia::render('Supervisor/EscanerQR', [
            'asistenciasRecientes' => Asistencia::with('empleado')
                ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->whereDate('fecha_hora', Carbon::today())
                ->latest()
                ->take(7)
                ->get(),
            'entradasHoy' => Empleado::where('id_supervisor', $request->user()->id)
                ->join('asistencias', 'empleados.id', '=', 'asistencias.empleado_id')
                ->where('asistencias.tipo', 'Entrada')
                ->whereDate('asistencias.fecha_hora', Carbon::today())
                ->count(),
            'salidasHoy' => Empleado::where('id_supervisor', $request->user()->id)
                ->join('asistencias', 'empleados.id', '=', 'asistencias.empleado_id')
                ->where('asistencias.tipo', 'Salida')
                ->whereDate('asistencias.fecha_hora', Carbon::today())
                ->count(),
            'auth' => [
                'user' => $request->user(),
            ],
            'success' => session('success'),
        ]);
    }

    //Escaner.vue 
    public function recargaAsistenciaRecientes(Request $request)
    {
        return response()->json([
            'asistenciasRecientes' => Asistencia::with('empleado')
                ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->whereDate('fecha_hora', Carbon::today())
                ->latest()
                ->take(7)
                ->get(),
            'entradasHoy' => Empleado::where('id_supervisor', $request->user()->id)
                ->join('asistencias', 'empleados.id', '=', 'asistencias.empleado_id')
                ->where('asistencias.tipo', 'Entrada')
                ->whereDate('asistencias.fecha_hora', Carbon::today())
                ->count(),
            'salidasHoy' => Empleado::where('id_supervisor', $request->user()->id)
                ->join('asistencias', 'empleados.id', '=', 'asistencias.empleado_id')
                ->where('asistencias.tipo', 'Salida')
                ->whereDate('asistencias.fecha_hora', Carbon::today())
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

        //verificar si existe el empleado
        if (!$empleado) {
            return response()->json(['success' => false, 'message' => 'Empleado no encontrado.'], 404);
        }

        //verificar si el empleado pertenece al supervisor
        if ($empleado->id_supervisor !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Empleado no pertenece a este supervisor.'], 403);
        }

        // Verificar si el empleado está en reposo activo
        $reposoActivo = Reposo::where('empleado_id', $empleado->id)
            ->where('inicio', '<=', now())
            ->where('culminacion', '>=', now())
            ->exists();

        if ($reposoActivo) {
            return response()->json(['success' => false, 'message' => 'Empleado en reposo.'], 403);
        }

        // Verificar asistencias del día
        $asistenciasHoy = Asistencia::where('empleado_id', $empleado->id)
            ->whereDate('fecha_hora', today())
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
