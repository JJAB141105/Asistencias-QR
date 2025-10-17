<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Empleado;
use App\Models\Reposo;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReposoController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Reposos', [
            'reposos' => Reposo::with('empleado')->latest()->paginate(9),
            'totalReposos' => Reposo::count(),
            'reposoFinalizado' => Reposo:: whereDate('culminacion', '<', today())
                ->pluck('id'),
            'auth' => [
                'user' => $request->user(),
            ],
            'success' => session('success'),
        ]);
    }

    public function repososRecarga(Request $request)
    {
        if($request->wantsJson()) {
            return response()->json([
                'reposos' => Reposo::with('empleado')->latest()->paginate(9),
                'reposoFinalizado' => Reposo::whereDate('culminacion', '<', today())
                    ->pluck('id'),
            ]);
        }

        return Inertia::render('Admin/Reposos', [
            'reposos' => Reposo::with('empleado')->latest()->paginate(9),
            'reposoFinalizado' => Reposo:: whereDate('culminacion', '<', today())
                ->pluck('id'),
        ]);
    }

    public function anadir(Request $request)
    {
        $empleadosConReposo = Reposo::whereDate('inicio', '<=', today())
            ->whereDate('culminacion', '>=', today())
            ->pluck('empleado_id');

        return Inertia::render('Admin/Anadir_Reposo',[
            'auth' => [
                'user' => $request->user(),
            ],
            'empleados' => Empleado::whereNotIn('id', $empleadosConReposo)
                ->with('supervisor')
                ->get(),
            'supervisores' => User::get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'inicio' => 'required|date',
            'culminacion' => 'nullable|date|after_or_equal:inicio',
            'motivo' => 'nullable|string|max:255',
        ]);

        Reposo::create($request->all());

        return redirect()->route('admin.reposos.index')->with('success', 'Reposo registrado correctamente.');
    }

    public function editar(Request $request, Reposo $reposo)
    {
        $empleadosConReposo = Reposo::whereDate('inicio', '<=', today())
            ->whereDate('culminacion', '>=', today())
            ->pluck('empleado_id');

        return Inertia::render('Admin/EditarReposo', [
            'auth' => [
                'user' => $request->user(),
            ],
            'reposo' => $reposo->with('empleado')->find($reposo->id),
            'empleados' => Empleado::whereNotIn('id', $empleadosConReposo)
                ->with('supervisor')
                ->get(),
            'supervisores' => User::get(),
        ]);
    }

    public function update(Request $request, Reposo $reposo)
    {
        $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'inicio' => 'required|date',
            'culminacion' => 'required|date|after_or_equal:inicio',
            'motivo' => 'nullable|string|max:255',
        ]);

        $reposo->update($request->all());

        return redirect()->route('admin.reposos.index');
    }

    public function delete(Reposo $reposo)
    {
        $reposo->delete();

        return redirect()->route('admin.reposos.index');
    }
}
