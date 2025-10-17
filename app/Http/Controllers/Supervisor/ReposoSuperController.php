<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Empleado;
use App\Models\Reposo;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReposoSuperController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Supervisor/Reposos', [
            'reposos' => Reposo::with('empleado')->latest()
                ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->paginate(9),
            'totalReposos' => Reposo::whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->count(),
            'reposoFinalizado' => Reposo::whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->whereDate('culminacion', '<', today())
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
                'reposos' => Reposo::with('empleado')->latest()
                    ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                    ->paginate(9),
                'totalReposos' => Reposo::whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                    ->count(),
                'reposoFinalizado' => Reposo::whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                    ->whereDate('culminacion', '<', today())
                    ->pluck('id'),
            ]);
        }

        return Inertia::render('Supervisor/Reposos', [
            'reposos' => Reposo::with('empleado')->latest()
                ->whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->paginate(9),
            'totalReposos' => Reposo::whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->count(),
            'reposoFinalizado' => Reposo::whereIn('empleado_id', Empleado::where('id_supervisor', $request->user()->id)->pluck('id'))
                ->whereDate('culminacion', '<', today())
                ->pluck('id'),
        ]);
    }
}
