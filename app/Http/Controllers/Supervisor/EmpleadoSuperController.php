<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Empleado;
use App\Models\User;
use App\Models\Reposo;
use App\Models\Asistencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

class EmpleadoSuperController extends Controller
{
    //Empleados.vue
    public function index(Request $request) 
    {
        return Inertia::render('Supervisor/Empleados', [
            'empleados' => Empleado::where('id_supervisor', $request->user()->id)
                ->with('supervisor')
                ->orderBy('nombre', 'asc')
                ->paginate(9),
            'totalEmpleados' => Empleado::where('id_supervisor', $request->user()->id)
                ->count(),
            'reposos' => Reposo::whereDate('inicio', '<=', today())
                ->whereDate('culminacion', '>=', today())
                ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->count(),
            'empleadosConReposo' => Reposo::whereDate('inicio', '<=', today())
                ->whereDate('culminacion', '>', today())
                ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->pluck('empleado_id'),
            'reposoFinalizado' => Reposo:: whereDate('culminacion', '=', today())
                ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->pluck('empleado_id'),
            'auth' => [
                'user' => $request->user(),
            ],
            'success' => session('success'),
        ]);
    }

    //Empleados.vue
    public function empleados(Request $request)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'empleados' => Empleado::where('id_supervisor', $request->user()->id)
                    ->with('supervisor')
                    ->orderBy('nombre', 'asc')
                    ->paginate(9),
                'totalEmpleados' => Empleado::where('id_supervisor', $request->user()->id)
                    ->count(),
                'reposos' => Reposo::whereDate('inicio', '<=', today())
                    ->whereDate('culminacion', '>=', today())
                    ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                    ->count(),
                'empleadosConReposo' => Reposo::whereDate('inicio', '<=', today())
                    ->whereDate('culminacion', '>', today())
                    ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                    ->pluck('empleado_id'),
                'reposoFinalizado' => Reposo:: whereDate('culminacion', '=', today())
                    ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                    ->pluck('empleado_id'),
            ]);
        }

        return Inertia::render('Supervisor/Empleados', [
            'empleados' => Empleado::where('id_supervisor', $request->user()->id)
                ->with('supervisor')
                ->orderBy('nombre', 'asc')
                ->paginate(9),
            'totalEmpleados' => Empleado::where('id_supervisor', $request->user()->id)
                ->count(),
            'reposos' => Reposo::whereDate('inicio', '<=', today())
                ->whereDate('culminacion', '>=', today())
                ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->count(),
            'empleadosConReposo' => Reposo::whereDate('inicio', '<=', today())
                ->whereDate('culminacion', '>', today())
                ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->pluck('empleado_id'),
            'reposoFinalizado' => Reposo:: whereDate('culminacion', '=', today())
                ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->pluck('empleado_id'),
        ]);
    }

    //DatosEmpleado.vue
    public function datos(Empleado $empleado, Request $request)
    {
        return Inertia::render('Supervisor/DatosEmpleado', [
            'empleado' => $empleado,
            'supervisor' => User::where('id', $empleado->id_supervisor)->first(),
            'auth' => [
                'user' => $request->user(),
            ],
            'asistencias' => Asistencia::where('empleado_id', $empleado->id)
                ->orderBy('fecha_hora', 'desc')
                ->paginate(8),
            'entradas' => Asistencia::where('empleado_id', $empleado->id)
                ->where('tipo', 'Entrada')
                ->count(),
            'salidas' => Asistencia::where('empleado_id', $empleado->id)
                ->where('tipo', 'Salida')
                ->count(),
            'reposoActivo'=> Reposo::where('empleado_id', $empleado->id)
                ->whereDate('inicio', '<=', today())
                ->whereDate('culminacion', '>=', today())
                ->exists(),
            'reposoDetalle' => Reposo::where('empleado_id', $empleado->id)
                ->whereDate('inicio', '<=', today())
                ->whereDate('culminacion', '>=', today())
                ->first(),
            'success' => session('success'),
        ]);
    }

    //DatosEmpleado.vue
    public function datosRecarga (Empleado $empleado, Request $request)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'empleado' => $empleado,
                'supervisor' => User::where('id', $empleado->id_supervisor)->first(),
                'asistencias' => Asistencia::where('empleado_id', $empleado->id)
                    ->orderBy('fecha_hora', 'desc')
                    ->paginate(8),
                'entradas' => Asistencia::where('empleado_id', $empleado->id)
                    ->where('tipo', 'Entrada')
                    ->count(),
                'salidas' => Asistencia::where('empleado_id', $empleado->id)
                    ->where('tipo', 'Salida')
                    ->count(),
                'reposoActivo'=> Reposo::where('empleado_id', $empleado->id)
                    ->whereDate('inicio', '<=', today())
                    ->whereDate('culminacion', '>=', today())
                    ->exists(),
                'reposoDetalle' => Reposo::where('empleado_id', $empleado->id)
                    ->whereDate('inicio', '<=', today())
                    ->whereDate('culminacion', '>=', today())
                    ->first(),
            ]);
        }

        return Inertia::render('Supervisor/DatosEmpleado', [
            'empleado' => $empleado,
            'supervisor' => User::where('id', $empleado->id_supervisor)->first(),
            'asistencias' => Asistencia::where('empleado_id', $empleado->id)
                ->orderBy('fecha_hora', 'desc')
                ->paginate(8),
            'entradas' => Asistencia::where('empleado_id', $empleado->id)
                ->where('tipo', 'Entrada')
                ->count(),
            'salidas' => Asistencia::where('empleado_id', $empleado->id)
                ->where('tipo', 'Salida')
                ->count(),
            'reposoActivo'=> Reposo::where('empleado_id', $empleado->id)
                ->whereDate('inicio', '<=', today())
                ->whereDate('culminacion', '>=', today())
                ->exists(),
            'reposoDetalle' => Reposo::where('empleado_id', $empleado->id)
                ->whereDate('inicio', '<=', today())
                ->whereDate('culminacion', '>=', today())
                ->first(),
        ]);
    }

    //QR_Empleado.vue (Enviar QR al correo)
    public function enviarQR(Empleado $empleado)
    {
        if (!$empleado->correo) {
            return back()->with('error', 'El empleado no tiene correo registrado.');
        }

        \Mail::raw('Adjunto el código QR de asistencia.', function ($message) use ($empleado) {
            $message->to($empleado->correo)
                    ->subject('Código QR de asistencia')
                    ->attach(storage_path('app/public/' . $empleado->qr_path));
        });

        return back()->with('success', 'QR enviado al correo del empleado.');
    }
}
