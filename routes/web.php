<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AsistenciaController;
use App\Http\Controllers\Admin\ConfiguracionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmpleadosController;
use App\Http\Controllers\Admin\ExportarController;
use App\Http\Controllers\Admin\ReposoController;
use App\Http\Controllers\Admin\SupervisorController;
use App\Http\Controllers\Supervisor\DashboardSuperController;
use App\Http\Controllers\Supervisor\AsistenciasController;
use App\Http\Controllers\Supervisor\ConfiguracionSuperController;
use App\Http\Controllers\Supervisor\EmpleadoSuperController;
use App\Http\Controllers\Supervisor\ExportarSuperController;
use App\Http\Controllers\Supervisor\ReposoSuperController;
use App\Http\Controllers\ComentarioController;
use App\Models\User;

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//Rutas para admin
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

    //dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/recarga', [DashboardController::class, 'recarga'])->name('admin.recarga');


    //comentarios
    Route::get('/comentarios', [ComentarioController::class, 'index']);
    Route::post('/comentarios', [ComentarioController::class, 'store']);


    //escaner QR
    Route::get('/admin/escaner', [AsistenciaController::class, 'asistenciasRecientes'])->name('admin.escaner');
    Route::get('/admin/escaner/recarga', [AsistenciaController::class, 'recargaAsistenciaRecientes'])->name('admin.escaner.recarga');
    

    //reposos
    Route::get('/admin/reposos', [ReposoController::class, 'index'])->name('admin.reposos.index');
    Route::get('/admin/reposos/recarga', [ReposoController::class, 'repososRecarga'])->name('admin.reposos.recarga');
    Route::get('/admin/reposos/anadir', [ReposoController::class, 'anadir'])->name('admin.reposos.anadir');
    Route::post('/admin/reposos', [ReposoController::class, 'store'])->name('reposos.store');
    Route::get('/admin/reposos/{reposo}/editar', [ReposoController::class, 'editar'])->name('admin.reposos.editar');
    Route::put('/admin/reposos/{reposo}', [ReposoController::class, 'update'])->name('admin.reposos.update');
    Route::delete('/admin/reposo/{reposo}', [ReposoController::class, 'delete'])->name('admin.reposos.delete');


    //anadir empleados
    Route::get('/admin/empleados/anadir', [EmpleadosController::class, 'index'])->name('admin.empleados.anadir');
    Route::get('/admin/empleados/anadir', function () {
        return Inertia::render('Admin/Anadir_Empleado', [
            'supervisores' => User::get(),
        ]);
    })->name('admin.empleados.anadir');

    //editar empleados
    Route::put('/admin/empleados/{empleado}/update', [EmpleadosController::class, 'update'])->name('admin.empleados.update');
    Route::get('/admin/empleados/{empleado}/editar', [EmpleadosController::class, 'editar'])->name('admin.empleados.editar');

    //listar empleados
    Route::get('/admin/empleados', [EmpleadosController::class, 'index'])->name('admin.empleados');
    Route::get('/admin/empleados/recarga', [EmpleadosController::class, 'empleados'])->name('admin.empleados.recarga');
    Route::post('/admin/empleados', [EmpleadosController::class, 'store'])->name('admin.empleados.store');

    //datos empleados (obtener datos)
    Route::get('/admin/empleados/{empleado}/datos', [EmpleadosController::class, 'datos'])->name('admin.empleados.datos');
    Route::get('/admin/empleados/{empleado}/datos/recarga', [EmpleadosController::class, 'datosRecarga'])->name('admin.empleados.datos.recarga');

    //datos empleados (enviar qr)
    Route::post('/admin/empleados/{empleado}/qr/enviar', [EmpleadosController::class, 'enviarQR'])->name('admin.empleados.qr.enviar');

    //eliminar empleados
    Route::delete('/admin/empleados/{empleado}', [EmpleadosController::class, 'destroy'])->name('admin.empleados.destroy');


    //exportar datos
    Route::get('/admin/exportar', [ExportarController::class, 'index'])->name('admin.exportar');
    
    Route::get('/admin/exportar/empleados', [ExportarController::class, 'empleados'])->name('admin.exportar.empleados');
    Route::get('/admin/exportar/asistencias-hoy', [ExportarController::class, 'asistenciasHoy'])->name('admin.exportar.asistenciasHoy');
    Route::get('/admin/exportar/asistencias', [ExportarController::class, 'asistencias'])->name('admin.exportar.asistencias');
    Route::get('/admin/exportar/reposos', [ExportarController::class, 'reposos'])->name('admin.exportar.reposos');
    Route::get('/admin/exportar/supervisores', [ExportarController::class, 'supervisores'])->name('admin.exportar.supervisores');


    //asistencias
    Route::get('/admin/asistencias', [AsistenciaController::class, 'index'])->name('admin.asistencias');
    Route::get('/admin/asistencias/recarga', [AsistenciaController::class, 'asistencias'])->name('admin.asistencias.recarga');


    //asistencias Total
    Route::get('/admin/asistencias/total', [AsistenciaController::class, 'asistenciasTotal'])->name('admin.asistencias.total');
    Route::get('/admin/asistencias/total/recarga', [AsistenciaController::class, 'asistenciasTotalRecarga'])->name('admin.asistencias.total.recarga');


    //Supervisores
    Route::get('/admin/supervisores', [SupervisorController::class, 'index'])->name('admin.supervisores');
    Route::get('/admin/supervisores/recarga', [SupervisorController::class, 'recarga'])->name('admin.supervisores.recarga');
    Route::get('/admin/supervisores/anadir', [SupervisorController::class, 'anadir'])->name('admin.supervisores.anadir');
    Route::post('/admin/supervisores', [SupervisorController::class, 'store'])->name('admin.supervisores.store');
    Route::get('/admin/supervisores/{supervisor}/editar', [SupervisorController::class, 'editar'])->name('admin.supervisores.editar');
    Route::put('/admin/supervisores/{supervisor}', [SupervisorController::class, 'update'])->name('admin.supervisores.update');
    Route::delete('/admin/supervisores/{supervisor}', [SupervisorController::class, 'destroy'])->name('admin.supervisores.destroy');


    //Configuracion
    Route::get('/admin/configuracion', [ConfiguracionController::class, 'index'])->name('admin.configuracion');
    Route::post('/admin/configuracion/foto', [ConfiguracionController::class, 'actualizarFoto'])->name('admin.configuracion.foto');
    Route::put('/admin/configuracion/datos', [ConfiguracionController::class, 'actualizarDatos'])->name('admin.configuracion.datos');
    Route::put('/admin/configuracion/password', [ConfiguracionController::class, 'actualizarPassword'])->name('admin.configuracion.password');

});

//Rutas para supervisor
Route::middleware(['auth:sanctum', 'role:supervisor'])->group(function () {

    //dashboard
    Route::get('/supervisor/dashboard', [DashboardSuperController::class, 'index'])->name('supervisor.dashboard');
    Route::get('/supervisor/recarga', [DashboardSuperController::class, 'recarga'])->name('supervisor.recarga');


    //comentarios
    Route::get('/comentarios', [ComentarioController::class, 'index']);
    Route::post('/comentarios', [ComentarioController::class, 'store']);


    //escaner 
    Route::get('/supervisor/escaner', [AsistenciasController::class, 'asistenciasRecientes'])->name('supervisor.escaner');
    Route::get('/supervisor/escaner/recarga', [AsistenciasController::class, 'recargaAsistenciaRecientes'])->name('supervisor.escaner.recarga');
    Route::post('/supervisor/asistencia', [AsistenciasController::class, 'registrar'])->name('supervisor.asistencia');


    //listar empleados
    Route::get('/supervisor/empleados', [EmpleadoSuperController::class, 'index'])->name('supervisor.empleados');
    Route::get('/supervisor/empleados/recarga', [EmpleadoSuperController::class, 'empleados'])->name('supervisor.empleados.recarga');
    Route::post('/supervisor/empleados', [EmpleadoSuperController::class, 'store'])->name('supervisor.empleados.store');

    //datos empleados (obtener datos)
    Route::get('/supervisor/empleados/{empleado}/datos', [EmpleadoSuperController::class, 'datos'])->name('supervisor.empleados.datos');
    Route::get('/supervisor/empleados/{empleado}/datos/recarga', [EmpleadoSuperController::class, 'datosRecarga'])->name('supervisor.empleados.datos.recarga');

    //datos empleados (enviar qr)
    Route::post('/supervisor/empleados/{empleado}/qr/enviar', [EmpleadoSuperController::class, 'enviarQR'])->name('supervisor.empleados.qr.enviar');


    //exportar datos
    Route::get('/supervisor/exportar', [ExportarSuperController::class, 'index'])->name('supervisor.exportar');
    
    Route::get('/supervisor/exportar/empleados', [ExportarSuperController::class, 'empleados'])->name('supervisor.exportar.empleados');
    Route::get('/supervisor/exportar/asistencias-hoy', [ExportarSuperController::class, 'asistenciasHoy'])->name('supervisor.exportar.asistenciasHoy');
    Route::get('/supervisor/exportar/asistencias', [ExportarSuperController::class, 'asistencias'])->name('supervisor.exportar.asistencias');
    Route::get('/supervisor/exportar/reposos', [ExportarSuperController::class, 'reposos'])->name('supervisor.exportar.reposos');


    //reposos
    Route::get('/supervisor/reposos', [ReposoSuperController::class, 'index'])->name('supervisor.reposos.index');
    Route::get('/supervisor/reposos/recarga', [ReposoSuperController::class, 'repososRecarga'])->name('supervisor.reposos.recarga');

    
    //asistencias
    Route::get('/supervisor/asistencias', [AsistenciasController::class, 'index'])->name('supervisor.asistencias');
    Route::get('/supervisor/asistencias/recarga', [AsistenciasController::class, 'asistencias'])->name('supervisor.asistencias.recarga');


    //asistencias Total
    Route::get('/supervisor/asistencias/total', [AsistenciasController::class, 'asistenciasTotal'])->name('supervisor.asistencias.total');
    Route::get('/supervisor/asistencias/total/recarga', [AsistenciasController::class, 'asistenciasTotalRecarga'])->name('supervisor.asistencias.total.recarga');

    //Configuracion
    Route::get('/supervisor/configuracion', [ConfiguracionSuperController::class, 'index'])->name('supervisor.configuracion');
    Route::post('/supervisor/configuracion/foto', [ConfiguracionSuperController::class, 'actualizarFoto'])->name('supervisor.configuracion.foto');
    Route::put('/supervisor/configuracion/datos', [ConfiguracionSuperController::class, 'actualizarDatos'])->name('supervisor.configuracion.datos');
    Route::put('/supervisor/configuracion/password', [ConfiguracionSuperController::class, 'actualizarPassword'])->name('supervisor.configuracion.password');
});





//cerrar sesion
Route::post('/logout', function () {
    Auth::guard('web')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
});