@php
    $esErrorEstaTarea = isset($errors) && $errors->editarTarea->any()
        && (string) old('otNro') === (string) $tarea->WO_ID
        && (string) old('taskNo') === (string) $tarea->TASK_NO;
    $fechaInicioDefault = $tarea->START_DATE
        ? \Carbon\Carbon::parse($tarea->START_DATE)->format('Y-m-d\TH:i:s')
        : '';
    $fechaFinalizadoDefault = $tarea->END_DATE
        ? \Carbon\Carbon::parse($tarea->END_DATE)->format('Y-m-d\TH:i:s')
        : '';
    $fechaInicioValue = $esErrorEstaTarea ? old('fechaInicio', $fechaInicioDefault) : $fechaInicioDefault;
    $fechaFinalizadoValue = $esErrorEstaTarea ? old('fechaFinalizado', $fechaFinalizadoDefault) : $fechaFinalizadoDefault;
    $descripcionValue = $esErrorEstaTarea ? old('descripcion', $tarea->OBSERVATIONS) : $tarea->OBSERVATIONS;
    $empleadosPorId = ($empleados ?? collect())->keyBy('ID');
    $formatNombreEmpleado = static function ($empleado): string {
        if (!$empleado) {
            return '';
        }
        $apellido = trim((string) ($empleado->LAST_NAME ?? ''));
        $nombre = trim((string) ($empleado->FIRST_NAME ?? ''));
        if ($apellido !== '' && $nombre !== '') {
            return $apellido . ', ' . $nombre;
        }

        return $apellido !== '' ? $apellido : $nombre;
    };
@endphp

<form id="editarTareaForm"
      action="{{ route('mantenimiento.OT.tarea.update', ['otNro' => $tarea->WO_ID, 'tareaNro' => $tarea->TASK_NO]) }}"
      method="POST"
      data-current-user="{{ Auth::user()?->name ?? '' }}"
      novalidate>
    @csrf
    @method('PUT')

    <input type="hidden" id="editarOtNro" name="otNro" value="{{ $tarea->WO_ID }}">
    <input type="hidden" id="editarTaskNo" name="taskNo" value="{{ $tarea->TASK_NO }}">

    <div class="modal-header">
        <h5 class="modal-title" id="editarTareaLabel">Editar Tarea #{{ $tarea->TASK_NO }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
    </div>

    <div class="modal-body">
        @if ($esErrorEstaTarea && $errors->editarTarea->has('general'))
            <div class="alert alert-danger" role="alert">
                {{ $errors->editarTarea->first('general') }}
            </div>
        @endif

        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label for="editarFechaInicio" class="form-label">Fecha Inicio <span class="text-danger">*</span></label>
                <input type="datetime-local" id="editarFechaInicio" name="fechaInicio"
                       class="form-control @if($esErrorEstaTarea && $errors->editarTarea->has('fechaInicio')) is-invalid @endif"
                       value="{{ $fechaInicioValue }}"
                       required/>
                <div id="editarFechaInicioFeedback" class="invalid-feedback">
                    @if($esErrorEstaTarea && $errors->editarTarea->has('fechaInicio')){{ $errors->editarTarea->first('fechaInicio') }}@endif
                </div>
            </div>

            <div class="col-sm-6">
                <label for="editarFechaFinalizado" class="form-label">Fecha Finalización</label>
                <input type="datetime-local" id="editarFechaFinalizado" name="fechaFinalizado"
                       class="form-control @if($esErrorEstaTarea && $errors->editarTarea->has('fechaFinalizado')) is-invalid @endif"
                       value="{{ $fechaFinalizadoValue }}"/>
                <div id="editarFechaFinalizadoFeedback" class="invalid-feedback">
                    @if($esErrorEstaTarea && $errors->editarTarea->has('fechaFinalizado')){{ $errors->editarTarea->first('fechaFinalizado') }}@endif
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label for="editarDescripcion" class="form-label">Descripción <span class="text-danger">*</span></label>
            <textarea
                id="editarDescripcion"
                name="descripcion"
                rows="3"
                class="form-control @if($esErrorEstaTarea && $errors->editarTarea->has('descripcion')) is-invalid @endif"
                required
            >{{ $descripcionValue }}</textarea>
            <div id="editarDescripcionFeedback" class="invalid-feedback">
                @if($esErrorEstaTarea && $errors->editarTarea->has('descripcion')){{ $errors->editarTarea->first('descripcion') }}@endif
            </div>
        </div>

        <div class="table-responsive w-100 border rounded" style="max-height: 220px; overflow-x: auto; overflow-y: auto;">
            <table id="trabajadores" class="table table-bordered table-hover mb-0 w-100 text-nowrap">
                <thead>
                    <tr>
                        <th>
                            <!-- Botón Agregar Trabajador -->
                            <button id="btnAgregarTrabajador" title="Agregar Trabajador" type="button" class="btn btn-outline-secondary d-inline-flex align-items-center">
                                <i class="bi bi-plus-circle"></i>
                            </button>
                        </th>
                        <th>Legajo</th>
                        <th>Nombres</th>
                        <th>Hs.Normales</th>
                        <th>Hs.Extras</th>
                        <th>Hs.Altura</th>
                        <th>Hs.Profundidad</th>
                        <th>Propietario</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($esErrorEstaTarea && is_array(old('trabajadores')))
                        @foreach (old('trabajadores') as $index => $trabajador)
                            @php
                                $empleado = $empleadosPorId->get($trabajador['employee_id'] ?? null);
                                $nombreEmpleado = $formatNombreEmpleado($empleado);
                            @endphp
                            <tr data-row-index="{{ $index }}">
                                <td>
                                    <!-- Botón Editar Trabajador -->
                                    <button title="Editar Trabajador" type="button" class="btn btn-outline-secondary d-inline-flex align-items-center btn-editar-trabajador">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <input type="hidden" class="input-is-new" name="trabajadores[{{ $index }}][is_new]" value="{{ $trabajador['is_new'] ?? '0' }}">
                                    <input type="hidden" class="input-original-employee-id" name="trabajadores[{{ $index }}][original_employee_id]" value="{{ $trabajador['original_employee_id'] ?? '' }}">
                                    <input type="hidden" class="input-employee-id" name="trabajadores[{{ $index }}][employee_id]" value="{{ $trabajador['employee_id'] ?? '' }}">
                                    <input type="hidden" class="input-worked-hours" name="trabajadores[{{ $index }}][worked_hours]" value="{{ $trabajador['worked_hours'] ?? 0 }}">
                                    <input type="hidden" class="input-extra-hours" name="trabajadores[{{ $index }}][extra_hours]" value="{{ $trabajador['extra_hours'] ?? 0 }}">
                                    <input type="hidden" class="input-high-hours" name="trabajadores[{{ $index }}][high_hours]" value="{{ $trabajador['high_hours'] ?? 0 }}">
                                    <input type="hidden" class="input-depth-hours" name="trabajadores[{{ $index }}][depth_hours]" value="{{ $trabajador['depth_hours'] ?? 0 }}">
                                    <input type="hidden" class="input-user" name="trabajadores[{{ $index }}][user]" value="{{ $trabajador['user'] ?? '' }}">
                                </td>
                                <td class="text-end col-employee-id">{{ $trabajador['employee_id'] ?? '' }}</td>
                                <td class="col-nombres">{{ $nombreEmpleado }}</td>
                                <td class="text-end col-worked-hours">{{ $trabajador['worked_hours'] ?? 0 }}</td>
                                <td class="text-end col-extra-hours">{{ $trabajador['extra_hours'] ?? 0 }}</td>
                                <td class="text-end col-high-hours">{{ $trabajador['high_hours'] ?? 0 }}</td>
                                <td class="text-end col-depth-hours">{{ $trabajador['depth_hours'] ?? 0 }}</td>
                                <td class="col-user">{{ $trabajador['user'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    @else
                        @foreach ($tareaTrabajadores ?? [] as $index => $trabajador)
                            @php
                                $nombreEmpleado = $formatNombreEmpleado($trabajador->Empleado ?? null);
                            @endphp
                            <tr data-row-index="{{ $index }}">
                                <td>
                                    <!-- Botón Editar Trabajador -->
                                    <button title="Editar Trabajador" type="button" class="btn btn-outline-secondary d-inline-flex align-items-center btn-editar-trabajador">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <input type="hidden" class="input-is-new" name="trabajadores[{{ $index }}][is_new]" value="0">
                                    <input type="hidden" class="input-original-employee-id" name="trabajadores[{{ $index }}][original_employee_id]" value="{{ $trabajador->EMPLOYEE_ID }}">
                                    <input type="hidden" class="input-employee-id" name="trabajadores[{{ $index }}][employee_id]" value="{{ $trabajador->EMPLOYEE_ID }}">
                                    <input type="hidden" class="input-worked-hours" name="trabajadores[{{ $index }}][worked_hours]" value="{{ $trabajador->WORKED_HOURS }}">
                                    <input type="hidden" class="input-extra-hours" name="trabajadores[{{ $index }}][extra_hours]" value="{{ $trabajador->EXTRA_HOURS }}">
                                    <input type="hidden" class="input-high-hours" name="trabajadores[{{ $index }}][high_hours]" value="{{ $trabajador->HIGH_HOURS }}">
                                    <input type="hidden" class="input-depth-hours" name="trabajadores[{{ $index }}][depth_hours]" value="{{ $trabajador->DEPTH_HOURS }}">
                                    <input type="hidden" class="input-user" name="trabajadores[{{ $index }}][user]" value="{{ $trabajador->USER }}">
                                </td>
                                <td class="text-end col-employee-id">{{ $trabajador->EMPLOYEE_ID }}</td>
                                <td class="col-nombres">{{ $nombreEmpleado }}</td>
                                <td class="text-end col-worked-hours">{{ $trabajador->WORKED_HOURS }}</td>
                                <td class="text-end col-extra-hours">{{ $trabajador->EXTRA_HOURS }}</td>
                                <td class="text-end col-high-hours">{{ $trabajador->HIGH_HOURS }}</td>
                                <td class="text-end col-depth-hours">{{ $trabajador->DEPTH_HOURS }}</td>
                                <td class="col-user">{{ $trabajador->USER }}</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle"></i>
            Cancelar
        </button>
        <button type="submit" class="btn btn-primary" onclick="deshabilitaGraba(this);">
            <i class="bi bi-floppy"></i>
            Guardar
        </button>
    </div>
</form>

<template id="editarTareaEmpleadosOptions">
    <option value="">Seleccione un trabajador...</option>
    @foreach ($empleados ?? [] as $empleado)
        <option value="{{ $empleado->ID }}">{{ $formatNombreEmpleado($empleado) }}</option>
    @endforeach
</template>
