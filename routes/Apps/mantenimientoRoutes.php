<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mantenimiento\OrdenTrabajoController;
use App\Http\Controllers\Mantenimiento\OrdenTrabajoTareaController;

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
                Route::get('/Mantenimiento/OT/ConsultaOTs', [OrdenTrabajoController::class, 'ConsultaOTs'])->name('mantenimiento.OT.consultaOTs');
                Route::post('/Mantenimiento/OT/Filter', [OrdenTrabajoController::class, 'filterOTs'])->name('mantenimiento.OT.filterOTs');
                Route::get('/Mantenimiento/ParqueMaquinas', [OrdenTrabajoController::class, 'parqueMaquinas'])->name('mantenimiento.parquemaquinas');
                //------------------------------------------ Ordenes de Trabajo ------------------------------------------
                // Route::post('/Extras/FilterC/', [ExtraController::class, 'filterCarga'])->name('extras.filtercarga');
                Route::get('/Mantenimiento/OT/Crear/{machineId}', [OrdenTrabajoController::class, 'nuevaOT'])->name('mantenimiento.OT.nueva');
                Route::get('/Mantenimiento/OT/Modificar/{otNro}', [OrdenTrabajoController::class, 'modificarOT'])->name('mantenimiento.OT.modificar');
                Route::post('/Mantenimiento/OT/Update', [OrdenTrabajoController::class, 'update'])->name('mantenimiento.OT.update');
                //------------------------------------------ Tareas de Ordenes de Trabajo ----------------------------------
                Route::get('/Mantenimiento/OT/Tarea/Crear/{otNro}', [OrdenTrabajoTareaController::class, 'nuevaTarea'])->name('mantenimiento.OT.tarea.crear');
                Route::post('/Mantenimiento/OT/Tarea/Store', [OrdenTrabajoTareaController::class, 'store'])->name('mantenimiento.OT.tarea.store');
                Route::get('/Mantenimiento/OT/Tarea/Modificar/{otNro}/{tareaNro}', [OrdenTrabajoTareaController::class, 'modificarTarea'])->name('mantenimiento.OT.tarea.modificar');
                Route::put('/Mantenimiento/OT/Tarea/Update/{otNro}/{tareaNro}', [OrdenTrabajoTareaController::class, 'update'])->name('mantenimiento.OT.tarea.update');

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