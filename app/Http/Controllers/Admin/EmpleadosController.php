<?php

namespace App\Http\Controllers\Admin;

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

class EmpleadosController extends Controller
{
    //Empleados.vue
    public function index(Request $request) 
    {
        return Inertia::render('Admin/Empleados', [
            'empleados' => Empleado::with('supervisor')
                ->orderBy('nombre', 'asc')
                ->paginate(9),
            'totalEmpleados' => Empleado::count(),
            'reposos' => Reposo::whereDate('inicio', '<=', today())
                ->whereDate('culminacion', '>=', today())
                ->count(),
            'empleadosConReposo' => Reposo::whereDate('inicio', '<=', today())
                ->whereDate('culminacion', '>', today())
                ->pluck('empleado_id'),
            'reposoFinalizado' => Reposo:: whereDate('culminacion', '=', today())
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
                'empleados' => Empleado::with('supervisor')
                    ->orderBy('nombre', 'asc')
                    ->paginate(9),
                'empleadosConReposo' => Reposo::whereDate('inicio', '<=', today())
                    ->whereDate('culminacion', '>', today())
                    ->pluck('empleado_id'),
                'reposoFinalizado' => Reposo:: whereDate('culminacion', '=', today())
                ->pluck('empleado_id'),
                'totalEmpleados' => Empleado::count(),
                'reposos' => Reposo::whereDate('inicio', '<=', today())
                    ->whereDate('culminacion', '>=', today())
                    ->count(),
            ]);
        }

        return Inertia::render('Admin/Empleados', [
            'empleados' => Empleado::with('supervisor')
                ->orderBy('nombre', 'asc')
                ->paginate(9),
            'empleadosConReposo' => Reposo::whereDate('inicio', '<=', today())
                ->whereDate('culminacion', '>', today())
                ->pluck('empleado_id'),
            'reposoFinalizado' => Reposo:: whereDate('culminacion', '=', today())
            ->pluck('empleado_id'),
            'totalEmpleados' => Empleado::count(),
            'reposos' => Reposo::whereDate('inicio', '<=', today())
                ->whereDate('culminacion', '>=', today())
                ->count(),
        ]);
    }

    //DatosEmpleado.vue
    public function datos(Empleado $empleado, Request $request)
    {
        return Inertia::render('Admin/DatosEmpleado', [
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

        return Inertia::render('Admin/DatosEmpleado', [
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

    //Anadir_Empleado.vue
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string',
            'apellido' => 'required|string',
            'cedula' => 'required|string|unique:empleados',
            'telefono' => 'required|string',
            'correo' => 'nullable|email|unique:empleados',
            'id_supervisor' => 'nullable|exists:users,id',
        ]);

        $empleado = Empleado::create($validated);

        $qrContent = $empleado->cedula;

        // Genera QR
        $qrImage = QrCode::format('png')->size(300)->margin(1)->generate($qrContent);
        $filename = 'qr_codes/' . $empleado->cedula . '.png';

        // Guardar en storage/app/public
        Storage::disk('public')->put($filename, $qrImage);

        // Copiar a public/storage manualmente
        $sourcePath = storage_path('app/public/' . $filename);
        $targetPath = public_path('storage/' . $filename);

        // Crear carpeta si no existe
        if (!File::exists(dirname($targetPath))) {
            File::makeDirectory(dirname($targetPath), 0755, true);
        }

        // Copiar archivo
        File::copy($sourcePath, $targetPath);

        // Guardar ruta en BD
        $empleado->qr_code = $qrContent;
        $empleado->qr_path = $filename;
        $empleado->save();

        return redirect()->route('admin.empleados')->with('success', 'Empleado registrado correctamente.');
    }

    public function editar (Request $request, Empleado $empleado)
    {
        return Inertia ::render('Admin/EditarEmpleado', [
            'empleado' => $empleado,
            'supervisores' => User::orderBy('name', 'asc')->get(),
        ]);
    }

    //DatosEmpleado.vue
    public function update(Request $request, Empleado $empleado)
    {
        $validated = $request->validate([
            'nombre' => 'required|string',
            'apellido' => 'required|string',
            'cedula' => 'required|string|unique:empleados,cedula,' . $empleado->id,
            'telefono' => 'required|string',
            'correo' => 'nullable|email|unique:empleados,correo,' . $empleado->id,
            'id_supervisor' => 'nullable|exists:users,id',
        ]);

        // Si la cédula ha cambiado o no tiene QR, regenerar el QR
        if ($request->cedula !== $empleado->cedula || !$empleado->qr_code) {

            // Eliminar QR desde storage/app/public
            if ($empleado->qr_path && Storage::disk('public')->exists($empleado->qr_path)) {
                Storage::disk('public')->delete($empleado->qr_path);
            }

            // Eliminar QR desde public/storage
            $publicPath = public_path('storage/' . $empleado->qr_path);
            if (File::exists($publicPath)) {
                File::delete($publicPath);
            }

            //Genera nuevo QR
            $qrContent = $request->cedula;
            $qrImage = QrCode::format('png')->size(300)->margin(1)->generate($qrContent);
            $filename = 'qr_codes/' . $request->cedula . '.png';

            // Guardar en storage/app/public
            Storage::disk('public')->put($filename, $qrImage);

            // Copiar a public/storage manualmente
            $sourcePath = storage_path('app/public/' . $filename);
            $targetPath = public_path('storage/' . $filename);

            // Crear carpeta si no existe
            if (!File::exists(dirname($targetPath))) {
                File::makeDirectory(dirname($targetPath), 0755, true);
            }

            // Copiar archivo
            File::copy($sourcePath, $targetPath);

            // Guardar ruta en BD
            $empleado->qr_code = $qrContent;
            $empleado->qr_path = $filename;
            $empleado->save();
        }

        $empleado->update($validated);

        return redirect()->route('admin.empleados', ['empleado' => $empleado->id])->with('success', 'Empleado actualizado correctamente.');
    }

    //Empleado.vue (Eliminar empleado)
    public function destroy(Empleado $empleado)
    {
        // Eliminar el archivo QR si existe
        $filename = $empleado->qr_path;

        // Eliminar desde storage/app/public
        if ($filename && Storage::disk('public')->exists($filename)) {
            Storage::disk('public')->delete($filename);
        }

        // Eliminar desde public/storage
        $publicPath = public_path('storage/' . $filename);
        if (File::exists($publicPath)) {
            File::delete($publicPath);
        }

        $empleado->delete();

        return redirect()->route('admin.empleados');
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
