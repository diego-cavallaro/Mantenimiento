<?php

namespace app\Http\Controllers\Mantenimiento;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Mantenimiento\OrdenTrabajoTarea;

class OrdenTrabajoTareaController extends Controller
{
    public function nuevaTarea(int $otNro): View
    {

        return view('mantenimiento.ot.nuevaTarea');
    }

    public function store(Request $request)
    {
        // $validated = $request->validate([
        //     'titulo' => ['required', 'string', 'max:150'],
        //     'descripcion' => ['nullable', 'string'],
        // ]);

        // OrdenTrabajoTarea::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Registro guardado correctamente.');
    }

    public function modificarTarea(int $otNro, int $tareaNro): View
    {

        return view('mantenimiento.ot.modificarTarea');
    }

    public function update(Request $request, OrdenTrabajoTarea $tarea)
    {
        $updateUrl = route('mantenimiento.OT.tarea.update', $tarea);

        // $validated = $request->validate([
        //     'titulo' => ['required', 'string', 'max:150'],
        //     'descripcion' => ['nullable', 'string'],
        // ]);

        // $tarea->update($validated);

        return redirect()
            ->route('mantenimiento.OT.modificar', $tarea->WO_ID)
            ->with('success', 'Registro actualizado correctamente.');
    }    
}