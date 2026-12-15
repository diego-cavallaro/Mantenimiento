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
use Illuminate\Support\Facades\Log;
use App\Models\Mantenimiento\Empleado;
use App\Models\Mantenimiento\OrdenTrabajoTarea;
use App\Models\Mantenimiento\TareaTrabajador;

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

    /**
     * Carga la vista de edición de una tarea filtrando por WO_ID y TASK_NO,
     * junto con sus trabajadores y el catálogo completo de empleados.
     */
    public function modificarTarea(int $otNro, int $tareaNro): View
    {
        $tarea = OrdenTrabajoTarea::with(['TareaTrabajadores.Empleado'])
            ->where('WO_ID', $otNro)
            ->where('TASK_NO', $tareaNro)
            ->firstOrFail();

        $tareaTrabajadores = $tarea->TareaTrabajadores;

        $empleados = Empleado::orderBy('LAST_NAME')
            ->orderBy('FIRST_NAME')
            ->get();

        return view('mantenimiento.ot.modificarTarea', compact('tarea', 'tareaTrabajadores', 'empleados'));
    }

    /**
     * Actualiza la tarea y persiste las modificaciones y altas de trabajadores asociados.
     */
    public function update(Request $request, int $otNro, int $tareaNro): RedirectResponse
    {
        $tarea = OrdenTrabajoTarea::where('WO_ID', $otNro)
            ->where('TASK_NO', $tareaNro)
            ->firstOrFail();

        $trabajadoresNormalizados = $this->normalizarTrabajadores($request->input('trabajadores', []));
        $request->merge(['trabajadores' => $trabajadoresNormalizados]);

        $validated = $request->validateWithBag(
            'editarTarea',
            [
                'fechaInicio' => ['required', 'date'],
                'fechaFinalizado' => ['nullable', 'date'],
                'descripcion' => ['required', 'string'],
                'trabajadores' => ['nullable', 'array'],
                'trabajadores.*.is_new' => ['required', 'in:0,1'],
                'trabajadores.*.original_employee_id' => ['nullable', 'string'],
                'trabajadores.*.employee_id' => ['required', 'string'],
                'trabajadores.*.worked_hours' => ['required', 'numeric', 'min:0'],
                'trabajadores.*.extra_hours' => ['required', 'numeric', 'min:0'],
                'trabajadores.*.high_hours' => ['required', 'numeric', 'min:0'],
                'trabajadores.*.depth_hours' => ['required', 'numeric', 'min:0'],
            ],
            [
                'fechaInicio.required' => 'La fecha de inicio es obligatoria.',
                'fechaInicio.date' => 'La fecha de inicio debe ser una fecha válida.',
                'fechaFinalizado.date' => 'La fecha de finalización debe ser una fecha válida.',
                'descripcion.required' => 'La descripción es obligatoria.',
                'descripcion.string' => 'La descripción debe ser un texto válido.',
                'trabajadores.*.employee_id.required' => 'Debe seleccionar un trabajador en todas las filas.',
                'trabajadores.*.worked_hours.numeric' => 'Las horas normales deben ser numéricas.',
                'trabajadores.*.worked_hours.min' => 'Las horas normales no pueden ser negativas.',
                'trabajadores.*.extra_hours.numeric' => 'Las horas extras deben ser numéricas.',
                'trabajadores.*.extra_hours.min' => 'Las horas extras no pueden ser negativas.',
                'trabajadores.*.high_hours.numeric' => 'Las horas en altura deben ser numéricas.',
                'trabajadores.*.high_hours.min' => 'Las horas en altura no pueden ser negativas.',
                'trabajadores.*.depth_hours.numeric' => 'Las horas en profundidad deben ser numéricas.',
                'trabajadores.*.depth_hours.min' => 'Las horas en profundidad no pueden ser negativas.',
            ]
        );

        $trabajadores = $validated['trabajadores'] ?? [];
        $employeeIds = collect($trabajadores)->pluck('employee_id')->map(fn ($id) => (string) $id);

        if ($employeeIds->count() !== $employeeIds->unique()->count()) {
            return redirect()
                ->route('mantenimiento.OT.modificar', $tarea->WO_ID)
                ->withErrors(['general' => 'No puede asignar el mismo trabajador más de una vez en la misma tarea.'], 'editarTarea')
                ->withInput();
        }

        $connection = DB::connection($tarea->getConnectionName());
        $connection->beginTransaction();

        try {
            OrdenTrabajoTarea::where('WO_ID', $tarea->WO_ID)
                ->where('TASK_NO', $tarea->TASK_NO)
                ->update([
                    'START_DATE' => Carbon::parse($validated['fechaInicio'])->format('Ymd H:i:s'),
                    'END_DATE' => !empty($validated['fechaFinalizado'])
                        ? Carbon::parse($validated['fechaFinalizado'])->format('Ymd H:i:s')
                        : null,
                    'OBSERVATIONS' => $validated['descripcion'],
                ]);

            $this->sincronizarTrabajadores($tarea, $trabajadores);

            $connection->commit();
        } catch (\DomainException $e) {
            $connection->rollBack();

            return redirect()
                ->route('mantenimiento.OT.modificar', $tarea->WO_ID)
                ->withErrors(['general' => $e->getMessage()], 'editarTarea')
                ->withInput();
        } catch (\Throwable $e) {
            $connection->rollBack();
            Log::error('Error al actualizar la tarea de OT', [
                'wo_id' => $tarea->WO_ID,
                'task_no' => $tarea->TASK_NO,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('mantenimiento.OT.modificar', $tarea->WO_ID)
                ->withErrors(['general' => 'Ocurrió un error al actualizar la tarea y sus trabajadores.'], 'editarTarea')
                ->withInput();
        }

        return redirect()
            ->route('mantenimiento.OT.modificar', $tarea->WO_ID)
            ->with('success', 'Registro actualizado correctamente.');
    }

    /**
     * Normaliza los valores de horas y campos de trabajadores antes de validar.
     */
    private function normalizarTrabajadores(mixed $trabajadores): array
    {
        if (!is_array($trabajadores)) {
            return [];
        }

        return collect($trabajadores)
            ->map(function ($row) {
                if (!is_array($row)) {
                    return [];
                }

                $row['is_new'] = (string) ($row['is_new'] ?? '0');
                $row['original_employee_id'] = isset($row['original_employee_id']) ? trim((string) $row['original_employee_id']) : '';
                $row['employee_id'] = isset($row['employee_id']) ? trim((string) $row['employee_id']) : '';

                foreach (['worked_hours', 'extra_hours', 'high_hours', 'depth_hours'] as $campo) {
                    $valor = $row[$campo] ?? null;
                    $texto = $valor === null ? '' : trim((string) $valor);
                    $row[$campo] = $texto === '' ? '0' : str_replace(',', '.', $texto);
                }

                return $row;
            })
            ->values()
            ->all();
    }

    /**
     * Actualiza trabajadores existentes e inserta los nuevos para la tarea.
     */
    private function sincronizarTrabajadores(OrdenTrabajoTarea $tarea, array $trabajadores): void
    {
        $existentes = [];
        $nuevos = [];

        foreach ($trabajadores as $row) {
            if (($row['is_new'] ?? '0') === '0' && ($row['original_employee_id'] ?? '') !== '') {
                $existentes[] = $row;
            } else {
                $nuevos[] = $row;
            }
        }

        $this->actualizarTrabajadoresExistentes($tarea, $existentes);

        $usuarioActual = Auth::user()?->name ?? '';

        foreach ($nuevos as $row) {
            $yaExiste = TareaTrabajador::where('WO_ID', $tarea->WO_ID)
                ->where('TASK_NO', $tarea->TASK_NO)
                ->where('EMPLOYEE_ID', $row['employee_id'])
                ->exists();

            if ($yaExiste) {
                throw new \DomainException("El trabajador con legajo {$row['employee_id']} ya se encuentra asignado a la tarea.");
            }

            $nuevoTrabajador = new TareaTrabajador();
            $nuevoTrabajador->WO_ID = $tarea->WO_ID;
            $nuevoTrabajador->TASK_NO = $tarea->TASK_NO;
            $nuevoTrabajador->EMPLOYEE_ID = $row['employee_id'];
            $nuevoTrabajador->WORKED_HOURS = (float) $row['worked_hours'];
            $nuevoTrabajador->EXTRA_HOURS = (float) $row['extra_hours'];
            $nuevoTrabajador->HIGH_HOURS = (float) $row['high_hours'];
            $nuevoTrabajador->DEPTH_HOURS = (float) $row['depth_hours'];
            $nuevoTrabajador->USER = $usuarioActual;
            $nuevoTrabajador->save();
        }
    }

    /**
     * Actualiza registros existentes en WORK_ORDER_WORKERS evitando colisiones si cambia EMPLOYEE_ID.
     */
    private function actualizarTrabajadoresExistentes(OrdenTrabajoTarea $tarea, array $existentes): void
    {
        if (empty($existentes)) {
            return;
        }

        $pendientes = [];

        foreach ($existentes as $row) {
            if ((string) $row['employee_id'] === (string) $row['original_employee_id']) {
                TareaTrabajador::where('WO_ID', $tarea->WO_ID)
                    ->where('TASK_NO', $tarea->TASK_NO)
                    ->where('EMPLOYEE_ID', $row['original_employee_id'])
                    ->update([
                        'WORKED_HOURS' => (float) $row['worked_hours'],
                        'EXTRA_HOURS' => (float) $row['extra_hours'],
                        'HIGH_HOURS' => (float) $row['high_hours'],
                        'DEPTH_HOURS' => (float) $row['depth_hours'],
                    ]);
            } else {
                $pendientes[] = $row;
            }
        }

        // Actualiza primero los cambios cuyo nuevo EMPLOYEE_ID no está ocupado actualmente en BD
        while (!empty($pendientes)) {
            $progreso = false;

            foreach ($pendientes as $idx => $row) {
                $ocupado = TareaTrabajador::where('WO_ID', $tarea->WO_ID)
                    ->where('TASK_NO', $tarea->TASK_NO)
                    ->where('EMPLOYEE_ID', $row['employee_id'])
                    ->exists();

                if (!$ocupado) {
                    TareaTrabajador::where('WO_ID', $tarea->WO_ID)
                        ->where('TASK_NO', $tarea->TASK_NO)
                        ->where('EMPLOYEE_ID', $row['original_employee_id'])
                        ->update([
                            'EMPLOYEE_ID' => $row['employee_id'],
                            'WORKED_HOURS' => (float) $row['worked_hours'],
                            'EXTRA_HOURS' => (float) $row['extra_hours'],
                            'HIGH_HOURS' => (float) $row['high_hours'],
                            'DEPTH_HOURS' => (float) $row['depth_hours'],
                        ]);
                    unset($pendientes[$idx]);
                    $progreso = true;
                }
            }

            if (!$progreso) {
                // Ciclo de intercambio entre trabajadores existentes (p. ej. A -> B y B -> A)
                $originalesPendientes = collect($pendientes)->pluck('original_employee_id')->map(fn ($id) => (string) $id)->all();
                $conflictosExternos = collect($pendientes)->first(function ($row) use ($originalesPendientes) {
                    return !in_array((string) $row['employee_id'], $originalesPendientes, true);
                });

                if ($conflictosExternos !== null) {
                    throw new \DomainException("El trabajador con legajo {$conflictosExternos['employee_id']} ya se encuentra asignado a la tarea.");
                }

                $registrosPrevios = TareaTrabajador::where('WO_ID', $tarea->WO_ID)
                    ->where('TASK_NO', $tarea->TASK_NO)
                    ->whereIn('EMPLOYEE_ID', $originalesPendientes)
                    ->get()
                    ->keyBy('EMPLOYEE_ID');

                TareaTrabajador::where('WO_ID', $tarea->WO_ID)
                    ->where('TASK_NO', $tarea->TASK_NO)
                    ->whereIn('EMPLOYEE_ID', $originalesPendientes)
                    ->delete();

                foreach ($pendientes as $row) {
                    $previo = $registrosPrevios->get($row['original_employee_id']);
                    $trabajador = new TareaTrabajador();
                    $trabajador->WO_ID = $tarea->WO_ID;
                    $trabajador->TASK_NO = $tarea->TASK_NO;
                    $trabajador->EMPLOYEE_ID = $row['employee_id'];
                    $trabajador->WORKED_HOURS = (float) $row['worked_hours'];
                    $trabajador->EXTRA_HOURS = (float) $row['extra_hours'];
                    $trabajador->HIGH_HOURS = (float) $row['high_hours'];
                    $trabajador->DEPTH_HOURS = (float) $row['depth_hours'];
                    $trabajador->USER = $previo->USER ?? ($row['user'] ?? (Auth::user()?->name ?? ''));
                    $trabajador->save();
                }

                break;
            }
        }
    }
}