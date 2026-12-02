<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mantenimiento\MantenimientoController;

Route::middleware
    (
        [
        'auth:sanctum',
        config('jetstream.auth_session'),
        'verified'
        ]
    )->group
        (
            function () 
                {
                    Route::get('/Mantenimiento/Inicio', [MantenimientoController::class, 'index'])->name('mantenimiento.show');
                    Route::get('/Mantenimiento/ParqueMaquinas', [MantenimientoController::class, 'parqueMaquinas'])->name('mantenimiento.parquemaquinas');
                    // Route::post('/Extras/FilterC/', [ExtraController::class, 'filterCarga'])->name('extras.filtercarga');
                    Route::get('/Mantenimiento/OT/Crear/{machineId}', [MantenimientoController::class, 'nuevaOT'])->name('mantenimiento.OT.nueva');
                    Route::get('/Mantenimiento/OT/Modificar/{otNro}', [MantenimientoController::class, 'modificarOT'])->name('mantenimiento.OT.modificar');
                    Route::post('/Mantenimiento/OT/Update', [MantenimientoController::class, 'update'])->name('mantenimiento.OT.update');
                    // Route::post('/Extras/Store', [ExtraController::class, 'store'])->name('extras.store');
                    // Route::get('/Extras/Eliminar/{rowId}', [ExtraController::class, 'eliminar'])->name('extras.eliminar');

                    // Route::get('/Extras/Aprobacion', [ExtraController::class, 'aprobacion'])->name('extras.aprobacion');
                    // Route::post('/Extras/FilterA/', [ExtraController::class, 'filterAprobacion'])->name('extras.filteraprobacion');
                    // Route::get('/Extras/Cierre', [ExtraController::class, 'cierre'])->name('extras.cierre');
                    // Route::post('/Extras/FilterCi/', [ExtraController::class, 'filterCierre'])->name('extras.filtercierre');

                    // Route::post('/Extras/Aprobar', [ExtraController::class, 'aprobar'])->name('extras.aprobar');
                    // Route::post('/Extras/Cerrar', [ExtraController::class, 'cerrar'])->name('extras.cerrar');

                    // Route::post('Extras/export/{fechaCierre}', [ExtraController::class, 'exportCierreToExcel'])->name('extras.export');

                    // Route::get('Extras/Cierres/', [ExtraController::class, 'historicoCierres'])->name('extras.historicocierres');
                    // Route::post('Extras/FilterCierre/', [ExtraController::class, 'historicoCierresFilter'])->name('extras.historicocierresfilter');
                }
            );