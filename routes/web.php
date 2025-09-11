<?php

use Livewire\Volt\Volt;
use Illuminate\Support\Facades\Route;



// Users will be redirected to this route if not logged in
Volt::route('/login', 'login')->name('login');
Volt::route('/register', 'register');


// Define the logout
Route::get('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
});

// Protected routes here
Route::middleware('auth')->group(function () {
    Volt::route('/', 'index')->name('home');

    Volt::route('/users', 'users.index');
    Volt::route('/users/create', 'users.create');
    Volt::route('/users/{user}/edit', 'users.edit');

    //funcionarios 
    Volt::route('/funcionarios', 'funcionarios.index');
    Volt::route('/funcionarios/create', 'funcionarios.create');
    Volt::route('/funcionarios/{funcionario}/edit', 'funcionarios.edit');
    Volt::route('/funcionarios/{funcionario}/show', 'funcionarios.show');

    Volt::route('/roles', 'roles.index');
    Volt::route('/roles/create', 'roles.create');
    Volt::route('/roles/{role}/edit', 'roles.edit');

    // Permisos
    Volt::route('/permisos', 'permisos.index')->name('permisos.index');
    Volt::route('/permisos/create', 'permisos.create')->name('permisos.create');
    Volt::route('/permisos/{permiso}/edit', 'permisos.edit')->name('permisos.edit')->where('permiso', '[0-9]+');
    // Show permiso (RESTful)
    Volt::route('/permisos/{permiso}', 'permisos.show')->name('permisos.show')->where('permiso', '[0-9]+');
    // Alias URL with '/show' for backward compatibility
    Volt::route('/permisos/{permiso}/show', 'permisos.show')->where('permiso', '[0-9]+');
    Volt::route('/permisos/{permiso}/aprobar', 'permisos.aprobar')->name('permisos.aprobar')->where('permiso', '[0-9]+');
    Volt::route('/permisos/calendario', 'permisos.calendario')->name('permisos.calendario');

    Volt::route('/bitacoras', 'bitacoras.index');
    Volt::route('/areas-trabajo', 'areas-trabajo.index');
    Volt::route('/areas-trabajo/create', 'areas-trabajo.create');
    Volt::route('/areas-trabajo/{area_trabajo}/edit', 'areas-trabajo.edit');

    // Rutas para cargos
    Volt::route('/cargos', 'cargos.index')->name('cargos.index');
    Volt::route('/cargos/create', 'cargos.create');
    Volt::route('/cargos/{cargo}/edit', 'cargos.edit');
    Volt::route('/cargos/{cargo}/show', 'cargos.show')->where('cargo', '[0-9]+');

    // Rutas para asignaciones de cargo/área
    Volt::route('/asignaciones', 'asignaciones.index')->name('asignaciones.index');
    Volt::route('/asignaciones/create', 'asignaciones.create');
    Volt::route('/asignaciones/{funcionarioCargo}/edit', 'asignaciones.edit');
    Volt::route('/asignaciones/create/{funcionario}', 'asignaciones.create-funcionario')->name('asignaciones.create');
    Volt::route('/asignaciones/{funcionario}/{cargo}/edit', 'asignaciones.edit-funcionario')->name('asignaciones.edit');

    // Documentos
    Volt::route('/documentos', 'documentos.index')->name('documentos.index');
    Volt::route('/documentos/create', 'documentos.create')->name('documentos.create');
    Volt::route('/documentos/{documento}', 'documentos.show')->name('documentos.show')->where('documento', '[0-9]+');
    Volt::route('/documentos/{documento}/edit', 'documentos.edit')->name('documentos.edit')->where('documento', '[0-9]+');
    Volt::route('/documentos/galeria', 'documentos.galeria')->name('documentos.galeria');
    Volt::route('/documentos/aprobacion', 'documentos.aprobacion')->name('documentos.aprobacion');
    Volt::route('/documentos/reporte', 'documentos.reporte')->name('documentos.reporte');
    // Perfil de funcionario con documentos
    Volt::route('/funcionarios/{funcionario}/perfil', 'funcionarios.perfil')->name('funcionarios.perfil');
    // Ruta para servir archivos de documentos privados
    Route::get('/documentos/archivo/{documento}', function (App\Models\Documento $documento) {
        // Servir desde el disco 'public'
        return Storage::disk('public')->response($documento->ruta);
    })->name('documentos.archivo');


    Volt::route('/dashboard', 'dashboard.index')->name('dashboard.index');
    // ... more
});
