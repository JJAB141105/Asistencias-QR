<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EmpleadoController extends Controller
{
    public function index(Request $request)
    {
        $empleados = Empleado::all();
        return response()->json($empleados);
    }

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

        // Contenido del QR: puede ser solo la cédula o un enlace
        $qrContent = $empleado->cedula;

        // Generar imagen QR
        $qrImage = QrCode::format('png')->size(300)->margin(1)->generate($qrContent);
        $filename = 'qr_codes/' . $empleado->cedula . '.png';
        Storage::disk('public')->put($filename, $qrImage);

        // Guardar contenido y ruta
        $empleado->qr_code = $qrContent;
        $empleado->qr_path = $filename;
        $empleado->save();

        return response()->json($empleado);
    }

}
