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
        // dd($request->all());
        $validated = $request->validateWithBag('crearTarea', 
        [
            'fechaInicio' => ['required', 'date'],
            'descripcion' => ['required', 'string'],
        ], 
        [
            'fechaInicio.required' => 'La fecha de inicio es obligatoria.',
            'fechaInicio.date' => 'La fecha de inicio debe ser una fecha válida.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.string' => 'La descripción debe ser un texto válido.',
        ]);

        $nuevaTarea = new OrdenTrabajoTarea();
        $nuevaTarea->WO_ID = $request->input('otNro');
        $nuevaTarea->TASK_NO = OrdenTrabajoTarea::where('WO_ID', $request->input('otNro'))->max('TASK_NO') + 1;
        $nuevaTarea->START_DATE = Carbon::parse($request->input('fechaInicio'))->format('Ymd H:i:s');
        if ($request->filled('fechaFinalizado')) {
            $nuevaTarea->END_DATE = Carbon::parse($request->input('fechaFinalizado'))->format('Ymd H:i:s');
        }
        $nuevaTarea->OBSERVATIONS = $request->input('descripcion');
        $nuevaTarea->CREATE_DATE = Carbon::now()->format('Ymd H:i:s');
        $nuevaTarea->USER = Auth::user()->name;

        $nuevaTarea->save();

        return redirect()
            ->route('mantenimiento.OT.modificar', $request->input('otNro'))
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