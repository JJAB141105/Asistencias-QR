<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;

class ConfiguracionSuperController extends Controller
{
    public function index(Request $request) 
    {
        return Inertia::render('Supervisor/Configuracion', [
            'auth' => [
                'user' => $request->user(),
            ] 
        ]);
    }

    public function actualizarFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg|max:5120', // Max 5MB
        ]);

        $nombreArchivo = $request->user()->name . '.jpg';
        $ruta = public_path('img/foto_perfil/' . $nombreArchivo);

        // Eliminar la foto anterior si existe
        if (File::exists($ruta)) {
            File::delete($ruta);
        }

        File::move($request->file('foto')->getRealPath(), public_path('img/foto_perfil/' . $nombreArchivo));

        return back()->with('success', 'Foto de perfil actualizada.');
    }

    public function actualizarDatos(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $request->user()->id,
        ]);

        $oldName = $request->user()->name;
        $newName = $request->name;

        $request->user()->update([
            'name' => $newName,
            'email' => $request->email,
        ]);

        if ($oldName !== $newName) {
            $oldPath = public_path('img/foto_perfil/' . $oldName . '.jpg');
            $newPath = public_path('img/foto_perfil/' . $newName . '.jpg');
            if (File::exists($oldPath)) {
                File::move($oldPath, $newPath);
            }
        }

        return back()->with('success', 'Datos actualizados correctamente.');
    }

    
    public function actualizarPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $request->user()->update([
            'password' => bcrypt($request->password),
        ]);

        return back()->with('success', 'Contrasena actualizada correctamente');
    }
}
