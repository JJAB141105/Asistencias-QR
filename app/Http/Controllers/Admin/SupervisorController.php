<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Inertia\Inertia;

class SupervisorController extends Controller
{
    public function index(Request $request)
    { 
        return Inertia::render('Admin/Supervisores', [
            'supervisores' => User::where('role', 'supervisor')
                ->orderBy('name', 'asc')
                ->paginate(9),
            'usuariosActivos' => DB::table('sessions')
                ->whereNotNull('user_id')
                ->pluck('user_id')
                ->unique(),
            'totalUsuariosActivos' => DB::table('sessions')
                ->whereNotNull('user_id')
                ->pluck('user_id')
                ->count(),
            'totalSupervisores' => User::where('role', 'supervisor')->count(),
            'auth' => [
                'user' => $request->user()
            ],
            'success' => session('success')
        ]);
    } 

    public function recarga(Request $request) 
    {
        if ($request->wantsJson()) {
            return response()->json([
                'supervisores' => User::where('role', 'supervisor')
                    ->orderBy('name', 'asc')
                    ->paginate(9),
                'usuariosActivos' => DB::table('sessions')
                    ->whereNotNull('user_id')
                    ->pluck('user_id')
                    ->unique(),
                'totalUsuariosActivos' => DB::table('sessions')
                    ->whereNotNull('user_id')
                    ->pluck('user_id')
                    ->count(),
                'totalSupervisores' => User::where('role', 'supervisor')->count(),
            ]);
        }
        return Inertia::render('Admin/Supervisores', [
            'supervisores' => User::where('role', 'supervisor')
                ->orderBy('name', 'asc')
                ->paginate(9),
            'usuariosActivos' => DB::table('sessions')
                ->whereNotNull('user_id')
                ->pluck('user_id')
                ->unique(),
            'totalUsuariosActivos' => DB::table('sessions')
                ->whereNotNull('user_id')
                ->pluck('user_id')
                ->count(),
            'totalSupervisores' => User::where('role', 'supervisor')->count(),
        ]);
    }

    public function anadir()
    {
        return Inertia::render('Admin/Anadir_Supervisor');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'supervisor',
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('admin.supervisores')->with('success', 'Supervisor registrado correctamente.');
    }

    public function editar(Request $request, User $supervisor)
    {
        return Inertia::render('Admin/EditarSupervisor', [
            'supervisor' => $supervisor,
        ]);
    }

    public function update(Request $request, User $supervisor)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $supervisor->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $supervisor->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? bcrypt($request->password) : $supervisor->password,
        ]);

        return redirect()->route('admin.supervisores')->with('success', 'Supervisor actualizado correctamente.');
    }

    public function destroy(User $supervisor)
    {
        $supervisor->delete();

        return redirect()->route('admin.supervisores')->with('success', 'Supervisor eliminado correctamente.');
    }

}
