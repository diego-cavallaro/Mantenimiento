@extends('adminlte::page')

@section('title', $title ?? 'Gestion de OTs')

@section('content_header')
    <h4>@yield('page-title', 'Edición de OT')</h4>
@stop
|
@section('content')

	<link rel="stylesheet" href="/css/4.6.3/font-awesome.min.css" />
	<script src="/jquery/3.1.1/jquery.min.js"></script>

    <link href="/css/treeview.css" rel="stylesheet">

    <form  action="{{ route('mantenimiento.OT.update')}}" method="POST">
        @csrf
        {{-- <button id="btnRefrescar" class="display:none">Refrescar</button> --}}
		<div class="container">
			@if (session('success'))
				<div class="alert alert-success alert-dismissible fade show" role="alert">
					{{ session('success') }}
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
				</div>
			@endif
			@if (session('error'))
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					{{ session('error') }}
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
				</div>
			@endif
			@if ($errors->editarTarea->any())
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<ul class="mb-0">
						@foreach ($errors->editarTarea->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
				</div>
			@endif
			<div class="panel panel-primary">
				<!-- Cabecera -->
				<div class="panel-body col-md-12 p-1">
					<div class="row border rounded">
						<div class="card-body col-md-7 d-flex align-items-center p-1">
							<h5 class="mb-0 text-truncate">OT: {{ $ordenTrabajo->ID." - ".$ordenTrabajo->ASSIGNED_TO }}</h5>
							<input type="hidden" id="otNro" name="otNro" value="{{ $ordenTrabajo->ID }}">
							{{-- @foreach($parteMaquinasOT as $parteMaquina)
								<input type="hidden" id="partList[]" name="partList[]" value="{{ $parteMaquina }}">
							@endforeach--}}
						</div>
						<div class="card-body text-end col-md-5 p-1">
							{{-- <a class="btn btn-primary d-inline-flex align-items-center gap-2">
								<i class="bi bi-save"></i>
								<span>Guardar</span>
							</a> --}}
							<button type="submit" id="btnGrabar" class="btn btn-primary d-inline-flex align-items-center gap-2" 
							    onclick="deshabilitaGraba(this);">
								<i class="bi bi-floppy"></i>
								<span>Guardar</span>
							</button>
							<a href="{{ route('mantenimiento.OT.consultaOTs') }}" class="btn btn-secondary d-inline-flex align-items-center gap-2">
								<i class="bi bi-x-circle"></i>
								<span>Cancelar</span>
							</a>
						</div>
					</div>
				</div>
				<div class="panel-body p-1">
					<div class="row">
						<div class="card-body col-md-6 border rounded p-1">
							<div class="d-flex align-items-center gap-2">
								<img src="{{ $maquina->first()->STATUS == 1 ? asset('images/bullet_green.png') : asset('images/bullet_red.png') }}"
 								 title="{{ is_null($maquina->first()->Estado) ? 'Trabajando' : $maquina->Estado->DESCRIPTION }}"
								 alt="Estado" width="24" height="24" class="me-1">
								<h5>{{ $maquina->first()->ID }}</h5>
							</div>
							{{-- <div class="overflow-auto flex-grow-1 pe-2" style="max-height: 400px;"> --}}
							<div class="overflow-auto" style="height: 350px;">
								<ul id="tree1">
									@foreach($maquinaPartes as $maquinaParte)
										<li>
											<input type="checkbox" id="part.{{ $maquinaParte->PART_ID }}" name="partes[]" value="{{ $maquinaParte->PART_ID }}"
												{{ in_array($maquinaParte->PART_ID, $parteMaquinasOT) ? 'checked' : '' }}>
											{{ $maquinaParte->DESCRIPTION }}
											@if(count($maquinaParte->Partes))
												@include('manageChild',['childs' => $maquinaParte->Partes])
											@endif
										</li>
									@endforeach
								</ul>
							</div>
						</div>
						<div class="col-md-6 border rounded p-1">
							{{-- Fila 1: Fecha de Programación y Tipo Mantenimiento --}}
							<div class="row g-2 mb-2 align-items-end">
								{{-- <div class="card-body col-md-6 border rounded p-1"> --}}
								<div class="form-check col-md-6 border rounded p-1">
									<input type="checkbox" id="chkFechaProgramacion" name="chkFechaProgramacion" onclick="marcarDesmarcar()" {{is_null($ordenTrabajo->PROGRAMMING_DATE) ? '' : 'checked'}}/>
									<span>Con Fecha de Programación</span>
									<div class="panel-body">
										<input type="date" id="fechaProgramacion" name="fechaProgramacion" class="form-control" style="width: 150px;"
										value="{{ is_null($ordenTrabajo->PROGRAMMING_DATE) ? '' : \Carbon\Carbon::parse($ordenTrabajo->PROGRAMMING_DATE)->format('Y-m-d') }}"
										{{ is_null($ordenTrabajo->PROGRAMMING_DATE) ? 'disabled' : ''}}/>
									</div>
								</div>
								<div class="card-body col-md-6 p-1">
									<label for="tipoMantenimiento">Tipo Mantenimiento</label>
									<select id="tipoMantenimiento" name="tipoMantenimiento" class="form-control" style="width: 150px;">
										@foreach ($tiposMantenimiento as $tipo)
											<option value="{{ $tipo->ID }}" {{$tipo->ID == $ordenTrabajo->MAINTENANCE_TYPE ? "selected" : ""}}>{{ $tipo->ID }}</option>
										@endforeach
									</select>
								</div>
							</div>
						    {{-- Fila 2: Tipo Trabajo y Causa --}}
							<div class="row g-2 align-items-end">
								<div class="col-md-6">
									<label for="tipoTrabajo">Tipo Trabajo</label>
									<select id="tipoTrabajo" name="tipoTrabajo" class="form-control" style="width: 150px;">
										@foreach ($tiposTrabajo as $tipoTrabajo)
											<option value="{{ $tipoTrabajo->ID }}" {{$tipoTrabajo->ID == $ordenTrabajo->JOB_TYPE ? "selected" : ""}}>{{ $tipoTrabajo->ID }}</option>
										@endforeach
									</select>
								</div>
								<div class="col-md-6">
									<label for="causa">Causa</label>
									<select id="causa" name="causa" class="form-control" style="width: 180px;">
										@foreach ($causas as $causa)
											<option value="{{ $causa->ID }}" {{$causa->ID == $ordenTrabajo->ID_STOP_CAUSE ? "selected" : ""}}>{{ $causa->DESCRIPTION }}</option>
										@endforeach
									</select>
								</div>
							</div>
							{{-- Fila 3: Observaciones --}}
							<div class="row g-2 align-items-end">
								<div class="card-body col-md-12 p-1">
									<label for="observaciones">Observaciones</label>
									<textarea id="observaciones" name="observaciones" class="form-control" rows	="8">{{ $ordenTrabajo->OBSERVATIONS }}</textarea>
								</div>
							</div>
						</div>
						{{-- <div class="col-md-6">
							<h3>Add New Category</h3>
								{!! Form::open(['route'=>'add.category']) !!}
									@if ($message = Session::get('success'))
										<div class="alert alert-success alert-block">
											<button type="button" class="close" data-dismiss="alert">×</button>	
												<strong>{{ $message }}</strong>
										</div>
									@endif
									<div class="form-group {{ $errors->has('title') ? 'has-error' : '' }}">
										{!! Form::label('Title:') !!}
										{!! Form::text('title', old('title'), ['class'=>'form-control', 'placeholder'=>'Enter Title']) !!}
										<span class="text-danger">{{ $errors->first('title') }}</span>
									</div>
									<div class="form-group {{ $errors->has('parent_id') ? 'has-error' : '' }}">
										{!! Form::label('Category:') !!}
										{!! Form::select('parent_id',$allCategories, old('parent_id'), ['class'=>'form-control', 'placeholder'=>'Select Category']) !!}
										<span class="text-danger">{{ $errors->first('parent_id') }}</span>
									</div>
									<div class="form-group">
										<button class="btn btn-success">Add New</button>
									</div>
								{!! Form::close() !!}
						</div> --}}
					</div>
					{{-- Se comenta ya que la gestión de parada de máquina se mudara a otro circuíto --}}
					{{-- <div class="row">
						<div class="card-body col-md-6 border rounded p-1">
							<input type="checkbox" id="chkDeclararParada"/>
							<span>Declarar Parada</span>
							<div class="row">
								<div class="col-md-6">
									<input type="date" id="fechaParada" name="fechaParada" class="form-control" 
									  value="{{ is_null($ultimaDetencion->STOP) ? '' : \Carbon\Carbon::parse($ultimaDetencion->STOP)->format('Y-m-d') }}"
									  disabled/>
								</div>
								<div class="col-md-6">
									<select id="estado" name="estado" class="form-control" disabled>
										@foreach ($estados as $estado)
											<option value="{{ $estado->ID }}" {{$estado->ID == $ultimaDetencion->STATUS ? "selected" : ""}}>{{ $estado->DESCRIPTION }}</option>
										@endforeach
									</select>
								</div>
							</div>
						</div>
						<div class="card-body col-md-6 border rounded p-1">
							<input type="checkbox" id="chkDeclararInicio"/>
							<span>Declarar Inicio</span>
							<div class="panel-body">
								<input type="date" id="fechaInicio" name="fechaInicio" class="form-control" 
								  value="{{ is_null($ultimaDetencion->START) ? '' : \Carbon\Carbon::parse($ultimaDetencion->START)->format('Y-m-d') }}"
								  disabled/>
							</div>
						</div> --}}
					</div>
					<div class="row">
						<!-- Solapas -->
						<ul class="nav nav-tabs mt-3" id="otTabs" role="tablist">
							<li class="nav-item" role="presentation">
								<button
									class="nav-link active"
									id="tareas-tab"
									data-bs-toggle="tab"
									data-bs-target="#tab-Tareas"
									type="button"
									role="tab"
									aria-controls="tab-Tareas"
									aria-selected="true">
									Tareas Personal
								</button>
							</li>
							<li class="nav-item" role="presentation">
								<button
									class="nav-link"
									id="similares-tab"
									data-bs-toggle="tab"
									data-bs-target="#tab-OTSimilares"
									type="button"
									role="tab"
									aria-controls="tab-OTSimilares"
									aria-selected="false">
									OT Similares
								</button>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="tab-content border rounded border-top-0 rounded-bottom p-1" id="otTabsContent">
							<div class="tab-pane fade show active" id="tab-Tareas" role="tabpanel" aria-labelledby="tareas-tab" tabindex="0">
								<!-- Contenido de la solapa Tareas Personal -->
								{{-- <span>Aca van las Tareas</span> --}}
								<table id='tareas'class="table table-bordered table-hover">
									<thead>
										<th>
											<!-- Botón Nueva -->
											<button title="Nueva Tarea" type="button" class="btn btn-outline-secondary d-inline-flex align-items-center"
											    data-bs-toggle="modal" data-bs-target="#crearTareaModal">
												<i class="bi bi-plus-circle"></i>
											</button>												
										</th>
										<th>N°</th>
										<th>Fec.Inicio</th>
										<th>Fec.Fin</th>
										<th>Descripcion</th>
										<th>Creada Por</th>
										<th>Fec.Cierre</th>
										<th>Cerrada por</th>
									</thead>
									<tbody>
										@foreach ($ordenTrabajo->OrdenTrabajoTareas as $tarea)
											{{-- {{dd($extra->Empleado)}}; --}}
											<tr>
												<td>
													<!-- Botón Editar -->
													<button title="Editar Tarea"
													        type="button"
													        class="btn btn-outline-secondary d-inline-flex align-items-center btn-editar-tarea"
													        data-url="{{ route('mantenimiento.OT.tarea.modificar', ['otNro' => $tarea->WO_ID, 'tareaNro' => $tarea->TASK_NO]) }}"
													        data-ot-nro="{{ $tarea->WO_ID }}"
													        data-task-no="{{ $tarea->TASK_NO }}">
														<i class="bi bi-pencil-square"></i>
													</button>													
												</td>
												<td class="text-end">{{$tarea->TASK_NO}}</td>
												{{-- <td>{{ $extra->Empleado->Apellido.", ".$extra->Empleado->Nombre }}</td> --}}
												<td class="text-truncate">{{ Carbon\Carbon::createFromDate($tarea->START_DATE)->format('d-m-Y') }}</td>
												<td class="text-truncate">{{ Carbon\Carbon::createFromDate($tarea->END_DATE)->format('d-m-Y') }} </td>
												<td title = "{{ $tarea->OBSERVATIONS }}">{{ Illuminate\Support\Str::limit($tarea->OBSERVATIONS, 50) }}</td>
												<td>{{$tarea->USER}}</td>
												<td class="text-truncate">{{ is_null($tarea->CLOSE_DATE) ? '' : Carbon\Carbon::createFromDate($tarea->CLOSE_DATE)->format('d-m-Y') }}</td>
												<td>{{$tarea->CLOSE_USER}}</td>
											</tr>
										@endforeach
									</tbody>
								</table>							
							</div>
							<div class="tab-pane fade" id="tab-OTSimilares" role="tabpanel" aria-labelledby="similares-tab" tabindex="0">
								<!-- Contenido de la solapa OT Similares -->
								<span>Aca las OTs similares</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
    </form>
	<!-- Modal Bootstrap 5 - Nueva Tarea -->
	<div class="modal fade" id="crearTareaModal" tabindex="-1" aria-labelledby="crearTareaModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<form id="crearTareaForm" action="{{ route('mantenimiento.OT.tarea.store') }}" method="POST" novalidate>
					@csrf

					<div class="modal-header">
						<h5 class="modal-title" id="crearTareaModalLabel">Nueva Tarea</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
					</div>

					<div class="modal-body">
						<div class="row g-3 mb-3">
							<div class="col-sm-6">
								<input type="hidden" id="otNro" name="otNro" value="{{ $ordenTrabajo->ID }}">
								<label for="fechaInicio" class="form-label">Fecha Inicio <span class="text-danger">*</span></label>
								<input type="datetime-local" id="fechaInicio" name="fechaInicio" 
								       class="form-control @error('fechaInicio', 'crearTarea') is-invalid @enderror" 
									   value="{{ old('fechaInicio', \Carbon\Carbon::now()->format('Y-m-d\TH:i:s')) }}"
									   required/>							
								<div id="fechaInicioFeedback" class="invalid-feedback">
									@error('fechaInicio', 'crearTarea'){{ $message }}@enderror
								</div>
							</div>

							<div class="col-sm-6">
								<label for="fechaFinalizado" class="form-label">Fecha Finalización</label>
								<input type="datetime-local" id="fechaFinalizado" name="fechaFinalizado" 
								       class="form-control" 
									   value="{{ old('fechaFinalizado', null) }}"/>							
							</div>
						</div>

						<div class="mb-3">
							<label for="descripcion" class="form-label">Descripción <span class="text-danger">*</span></label>
							<textarea
								id="descripcion"
								name="descripcion"
								rows="3"
								class="form-control @error('descripcion', 'crearTarea') is-invalid @enderror"
								required
							>{{ old('descripcion') }}</textarea>
							<div id="descripcionFeedback" class="invalid-feedback">
								@error('descripcion', 'crearTarea'){{ $message }}@enderror
							</div>
						</div>

						{{-- <div class="table-responsive w-100 border rounded" style="max-height: 220px; overflow-x: auto; overflow-y: auto;">
							<table id="trabajadores" class="table table-bordered table-hover mb-0 w-100 text-nowrap">
								<thead>
									<tr>
										<th>
											<!-- Botón Agregar Trabajador -->
											<button title="Agregar Trabajador" type="button" class="btn btn-outline-secondary d-inline-flex align-items-center">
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
									@foreach ($tareaTrabajadores ?? [] as $trabajador)
										<tr>
											<td>
												<!-- Botón Editar Trabajador -->
												<button title="Editar Trabajador" type="button" class="btn btn-outline-secondary d-inline-flex align-items-center">
													<i class="bi bi-pencil-square"></i>
												</button>
											</td>
											<td class="text-end">{{ $trabajador->EMPLOYEE_ID }}</td>
											<td>{{ '' }}</td>
											<td class="text-end">{{ $trabajador->WORKED_HOURS }}</td>
											<td class="text-end">{{ $trabajador->EXTRA_HOURS }}</td>
											<td class="text-end">{{ $trabajador->HIGH_HOURS }}</td>
											<td class="text-end">{{ $trabajador->DEPTH_HOURS }}</td>
											<td>{{ $trabajador->USER }}</td>
										</tr>
									@endforeach
								</tbody>
							</table>
						</div> --}}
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
			</div>
		</div>
	</div>

	<!-- Modal Bootstrap 5 - Editar Tarea -->
	<div class="modal fade" id="editarTarea" tabindex="-1" aria-labelledby="editarTareaLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content" id="editarTareaModalContent">
				<div class="modal-body text-center py-4">
					<div class="spinner-border text-primary" role="status">
						<span class="visually-hidden">Cargando...</span>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Modal Bootstrap 5 - Agregar Trabajador -->
	<div class="modal fade" id="agregarTrabajador" tabindex="-1" aria-labelledby="agregarTrabajadorLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<form id="agregarTrabajadorForm" novalidate>
					<div class="modal-header">
						<h5 class="modal-title" id="agregarTrabajadorLabel">Agregar Trabajador</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
					</div>

					<div class="modal-body">
						<div class="mb-3">
							<label for="agregarTrabajadorEmpleado" class="form-label">Trabajador <span class="text-danger">*</span></label>
							<select id="agregarTrabajadorEmpleado" class="form-select" required>
								<option value="">Seleccione un trabajador...</option>
							</select>
							<div id="agregarTrabajadorEmpleadoFeedback" class="invalid-feedback"></div>
						</div>

						<div class="row g-3">
							<div class="col-sm-6">
								<label for="agregarWorkedHours" class="form-label">Hs.Normales</label>
								<input type="text" inputmode="decimal" id="agregarWorkedHours" class="form-control" value="0"/>
								<div id="agregarWorkedHoursFeedback" class="invalid-feedback"></div>
							</div>
							<div class="col-sm-6">
								<label for="agregarExtraHours" class="form-label">Hs.Extras</label>
								<input type="text" inputmode="decimal" id="agregarExtraHours" class="form-control" value="0"/>
								<div id="agregarExtraHoursFeedback" class="invalid-feedback"></div>
							</div>
							<div class="col-sm-6">
								<label for="agregarHighHours" class="form-label">Hs.Altura</label>
								<input type="text" inputmode="decimal" id="agregarHighHours" class="form-control" value="0"/>
								<div id="agregarHighHoursFeedback" class="invalid-feedback"></div>
							</div>
							<div class="col-sm-6">
								<label for="agregarDepthHours" class="form-label">Hs.Profundidad</label>
								<input type="text" inputmode="decimal" id="agregarDepthHours" class="form-control" value="0"/>
								<div id="agregarDepthHoursFeedback" class="invalid-feedback"></div>
							</div>
						</div>
					</div>

					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
						<button type="submit" class="btn btn-primary">Guardar</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Modal Bootstrap 5 - Editar Trabajador -->
	<div class="modal fade" id="editarTrabajadores" tabindex="-1" aria-labelledby="editarTrabajadoresLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<form id="editarTrabajadoresForm" novalidate>
					<div class="modal-header">
						<h5 class="modal-title" id="editarTrabajadoresLabel">Editar Trabajador</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
					</div>

					<div class="modal-body">
						<div class="mb-3">
							<label for="editarTrabajadorEmpleado" class="form-label">Trabajador <span class="text-danger">*</span></label>
							<select id="editarTrabajadorEmpleado" class="form-select" required>
								<option value="">Seleccione un trabajador...</option>
							</select>
							<div id="editarTrabajadorEmpleadoFeedback" class="invalid-feedback"></div>
						</div>

						<div class="row g-3">
							<div class="col-sm-6">
								<label for="editarWorkedHours" class="form-label">Hs.Normales</label>
								<input type="text" inputmode="decimal" id="editarWorkedHours" class="form-control" value="0"/>
								<div id="editarWorkedHoursFeedback" class="invalid-feedback"></div>
							</div>
							<div class="col-sm-6">
								<label for="editarExtraHours" class="form-label">Hs.Extras</label>
								<input type="text" inputmode="decimal" id="editarExtraHours" class="form-control" value="0"/>
								<div id="editarExtraHoursFeedback" class="invalid-feedback"></div>
							</div>
							<div class="col-sm-6">
								<label for="editarHighHours" class="form-label">Hs.Altura</label>
								<input type="text" inputmode="decimal" id="editarHighHours" class="form-control" value="0"/>
								<div id="editarHighHoursFeedback" class="invalid-feedback"></div>
							</div>
							<div class="col-sm-6">
								<label for="editarDepthHours" class="form-label">Hs.Profundidad</label>
								<input type="text" inputmode="decimal" id="editarDepthHours" class="form-control" value="0"/>
								<div id="editarDepthHoursFeedback" class="invalid-feedback"></div>
							</div>
						</div>
					</div>

					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
						<button type="submit" class="btn btn-primary">Guardar</button>
					</div>
				</form>
			</div>
		</div>
	</div>
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin-custom.css') }}">
    @stack('styles')
@stop

@section('js')
    @stack('scripts')
    <script src="/js/treeview.js"></script>

	<script>
        function marcarDesmarcar()
        {
            var value = $('#chkFechaProgramacion').is(':checked');
			$('#fechaProgramacion').prop('disabled', !value);

			if (!value) 
			{
				$('#fechaProgramacion').val('');
			}			
		}

        function deshabilitaGraba(sender)
        {
            sender.disabled= true;
            sender.innerHTML = "<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span> Grabando...";
            sender.form.submit();
        }

        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('crearTareaModal');
            const form = document.getElementById('crearTareaForm');
            const fechaInicioInput = document.getElementById('fechaInicio');
            const fechaInicioFeedback = document.getElementById('fechaInicioFeedback');
            const descripcionInput = document.getElementById('descripcion');
            const descripcionFeedback = document.getElementById('descripcionFeedback');

            function setFieldError(input, feedbackEl, message) {
                if (message) {
                    input.classList.add('is-invalid');
                    feedbackEl.textContent = message;
                    return false;
                }
                input.classList.remove('is-invalid');
                feedbackEl.textContent = '';
                return true;
            }

            function validateFechaInicio() {
                const value = fechaInicioInput.value.trim();
                if (!value) {
                    return setFieldError(fechaInicioInput, fechaInicioFeedback, 'La fecha de inicio es obligatoria.');
                }
                if (Number.isNaN(Date.parse(value))) {
                    return setFieldError(fechaInicioInput, fechaInicioFeedback, 'La fecha de inicio debe ser una fecha válida.');
                }
                return setFieldError(fechaInicioInput, fechaInicioFeedback, '');
            }

            function validateDescripcion() {
                const value = descripcionInput.value.trim();
                if (!value) {
                    return setFieldError(descripcionInput, descripcionFeedback, 'La descripción es obligatoria.');
                }
                return setFieldError(descripcionInput, descripcionFeedback, '');
            }

            if (form) {
                form.addEventListener('submit', function (event) {
                    const isFechaInicioValid = validateFechaInicio();
                    const isDescripcionValid = validateDescripcion();

                    if (!isFechaInicioValid || !isDescripcionValid) {
                        event.preventDefault();
                        event.stopPropagation();

                        if (!isFechaInicioValid) {
                            fechaInicioInput.focus();
                        } else {
                            descripcionInput.focus();
                        }
                    }
                });

                fechaInicioInput.addEventListener('input', function () {
                    if (fechaInicioInput.classList.contains('is-invalid')) {
                        validateFechaInicio();
                    }
                });
                fechaInicioInput.addEventListener('change', function () {
                    if (fechaInicioInput.classList.contains('is-invalid')) {
                        validateFechaInicio();
                    }
                });

                descripcionInput.addEventListener('input', function () {
                    if (descripcionInput.classList.contains('is-invalid')) {
                        validateDescripcion();
                    }
                });
            }

            if (modalEl) {
                modalEl.addEventListener('hidden.bs.modal', function () {
                    setFieldError(fechaInicioInput, fechaInicioFeedback, '');
                    setFieldError(descripcionInput, descripcionFeedback, '');
                });

                @if ($errors->crearTarea->any())
                    if (window.bootstrap) {
                        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                @endif
            }

            // --- Edición de Tarea y Trabajadores ---
            const editarTareaModalEl = document.getElementById('editarTarea');
            const editarTareaModalContent = document.getElementById('editarTareaModalContent');
            const agregarTrabajadorModalEl = document.getElementById('agregarTrabajador');
            const editarTrabajadoresModalEl = document.getElementById('editarTrabajadores');
            let filaTrabajadorEnEdicion = null;

            function configureChildModalStacking(childModalEl) {
                if (!childModalEl) {
                    return;
                }

                childModalEl.addEventListener('show.bs.modal', function () {
                    childModalEl.style.zIndex = '1065';
                    setTimeout(function () {
                        const backdrops = document.querySelectorAll('.modal-backdrop');
                        if (backdrops.length > 1) {
                            backdrops[backdrops.length - 1].style.zIndex = '1060';
                        }
                    }, 0);
                });

                childModalEl.addEventListener('hidden.bs.modal', function () {
                    if (editarTareaModalEl && editarTareaModalEl.classList.contains('show')) {
                        document.body.classList.add('modal-open');
                        document.body.style.overflow = 'hidden';
                    }
                });
            }

            configureChildModalStacking(agregarTrabajadorModalEl);
            configureChildModalStacking(editarTrabajadoresModalEl);

            function bindTaskFormValidation(taskForm, inicioEl, inicioFeedback, descEl, descFeedback) {
                if (!taskForm || !inicioEl || !descEl) {
                    return;
                }

                const checkInicio = function () {
                    const value = inicioEl.value.trim();
                    if (!value) {
                        return setFieldError(inicioEl, inicioFeedback, 'La fecha de inicio es obligatoria.');
                    }
                    if (Number.isNaN(Date.parse(value))) {
                        return setFieldError(inicioEl, inicioFeedback, 'La fecha de inicio debe ser una fecha válida.');
                    }
                    return setFieldError(inicioEl, inicioFeedback, '');
                };

                const checkDesc = function () {
                    const value = descEl.value.trim();
                    if (!value) {
                        return setFieldError(descEl, descFeedback, 'La descripción es obligatoria.');
                    }
                    return setFieldError(descEl, descFeedback, '');
                };

                taskForm.addEventListener('submit', function (event) {
                    const validInicio = checkInicio();
                    const validDesc = checkDesc();

                    if (!validInicio || !validDesc) {
                        event.preventDefault();
                        event.stopPropagation();
                        (validInicio ? descEl : inicioEl).focus();
                    }
                });

                inicioEl.addEventListener('input', function () {
                    if (inicioEl.classList.contains('is-invalid')) {
                        checkInicio();
                    }
                });
                inicioEl.addEventListener('change', function () {
                    if (inicioEl.classList.contains('is-invalid')) {
                        checkInicio();
                    }
                });
                descEl.addEventListener('input', function () {
                    if (descEl.classList.contains('is-invalid')) {
                        checkDesc();
                    }
                });
            }

            function populateEmployeeSelectsFromTemplate() {
                const template = document.getElementById('editarTareaEmpleadosOptions');
                if (!template) {
                    return;
                }

                ['agregarTrabajadorEmpleado', 'editarTrabajadorEmpleado'].forEach(function (selectId) {
                    const selectEl = document.getElementById(selectId);
                    if (selectEl) {
                        selectEl.innerHTML = '';
                        selectEl.appendChild(template.content.cloneNode(true));
                    }
                });
            }

            function normalizeHourInput(rawValue) {
                const trimmed = (rawValue || '').trim();
                if (trimmed === '') {
                    return '0';
                }
                return trimmed.replace(',', '.');
            }

            function validateWorkerHourField(inputEl, feedbackEl) {
                const normalized = normalizeHourInput(inputEl.value);
                const parsed = Number(normalized);
                if (Number.isNaN(parsed) || parsed < 0) {
                    return setFieldError(inputEl, feedbackEl, 'Ingrese un número válido mayor o igual a 0.');
                }
                setFieldError(inputEl, feedbackEl, '');
                return true;
            }

            function isEmployeeAssigned(employeeId, excludedRow) {
                const tbody = document.querySelector('#trabajadores tbody');
                if (!tbody) {
                    return false;
                }

                return Array.from(tbody.querySelectorAll('tr')).some(function (row) {
                    if (excludedRow && row === excludedRow) {
                        return false;
                    }
                    const empInput = row.querySelector('.input-employee-id');
                    return empInput && String(empInput.value) === String(employeeId);
                });
            }

            function createHiddenInput(className, name, value) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.className = className;
                input.name = name;
                input.value = value;
                return input;
            }

            function appendWorkerRow(data) {
                const tbody = document.querySelector('#trabajadores tbody');
                if (!tbody) {
                    return;
                }

                const existingIndexes = Array.from(tbody.querySelectorAll('tr')).map(function (row) {
                    const parsed = parseInt(row.dataset.rowIndex || '0', 10);
                    return Number.isNaN(parsed) ? 0 : parsed;
                });
                const nextIndex = existingIndexes.length > 0 ? Math.max(...existingIndexes) + 1 : 0;

                const tr = document.createElement('tr');
                tr.dataset.rowIndex = String(nextIndex);

                const tdAction = document.createElement('td');
                const editBtn = document.createElement('button');
                editBtn.type = 'button';
                editBtn.title = 'Editar Trabajador';
                editBtn.className = 'btn btn-outline-secondary d-inline-flex align-items-center btn-editar-trabajador';
                const icon = document.createElement('i');
                icon.className = 'bi bi-pencil-square';
                editBtn.appendChild(icon);
                tdAction.appendChild(editBtn);

                tdAction.appendChild(createHiddenInput('input-is-new', `trabajadores[${nextIndex}][is_new]`, '1'));
                tdAction.appendChild(createHiddenInput('input-original-employee-id', `trabajadores[${nextIndex}][original_employee_id]`, ''));
                tdAction.appendChild(createHiddenInput('input-employee-id', `trabajadores[${nextIndex}][employee_id]`, data.employeeId));
                tdAction.appendChild(createHiddenInput('input-worked-hours', `trabajadores[${nextIndex}][worked_hours]`, data.workedHours));
                tdAction.appendChild(createHiddenInput('input-extra-hours', `trabajadores[${nextIndex}][extra_hours]`, data.extraHours));
                tdAction.appendChild(createHiddenInput('input-high-hours', `trabajadores[${nextIndex}][high_hours]`, data.highHours));
                tdAction.appendChild(createHiddenInput('input-depth-hours', `trabajadores[${nextIndex}][depth_hours]`, data.depthHours));
                tdAction.appendChild(createHiddenInput('input-user', `trabajadores[${nextIndex}][user]`, data.user));

                const cells = [
                    { className: 'text-end col-employee-id', text: data.employeeId },
                    { className: 'col-nombres', text: data.employeeName },
                    { className: 'text-end col-worked-hours', text: data.workedHours },
                    { className: 'text-end col-extra-hours', text: data.extraHours },
                    { className: 'text-end col-high-hours', text: data.highHours },
                    { className: 'text-end col-depth-hours', text: data.depthHours },
                    { className: 'col-user', text: data.user },
                ];

                tr.appendChild(tdAction);
                cells.forEach(function (cellInfo) {
                    const td = document.createElement('td');
                    td.className = cellInfo.className;
                    td.textContent = cellInfo.text;
                    tr.appendChild(td);
                });

                tbody.appendChild(tr);
            }

            function updateWorkerRow(row, data) {
                row.querySelector('.input-employee-id').value = data.employeeId;
                row.querySelector('.input-worked-hours').value = data.workedHours;
                row.querySelector('.input-extra-hours').value = data.extraHours;
                row.querySelector('.input-high-hours').value = data.highHours;
                row.querySelector('.input-depth-hours').value = data.depthHours;

                row.querySelector('.col-employee-id').textContent = data.employeeId;
                row.querySelector('.col-nombres').textContent = data.employeeName;
                row.querySelector('.col-worked-hours').textContent = data.workedHours;
                row.querySelector('.col-extra-hours').textContent = data.extraHours;
                row.querySelector('.col-high-hours').textContent = data.highHours;
                row.querySelector('.col-depth-hours').textContent = data.depthHours;
            }

            function setupWorkerModal(config) {
                const workerModalEl = document.getElementById(config.modalId);
                const workerForm = document.getElementById(config.formId);
                const selectEl = document.getElementById(config.selectId);
                const selectFeedback = document.getElementById(config.selectFeedbackId);
                const hourFields = config.hours.map(function (h) {
                    return {
                        key: h.key,
                        input: document.getElementById(h.inputId),
                        feedback: document.getElementById(h.feedbackId),
                    };
                });

                if (!workerModalEl || !workerForm) {
                    return;
                }

                workerModalEl.addEventListener('hidden.bs.modal', function () {
                    setFieldError(selectEl, selectFeedback, '');
                    hourFields.forEach(function (field) {
                        setFieldError(field.input, field.feedback, '');
                    });
                    if (config.isEdit) {
                        filaTrabajadorEnEdicion = null;
                    }
                });

                workerForm.addEventListener('submit', function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    const employeeId = selectEl.value.trim();
                    const excludedRow = config.isEdit ? filaTrabajadorEnEdicion : null;
                    let isValid = true;

                    if (!employeeId) {
                        isValid = setFieldError(selectEl, selectFeedback, 'Debe seleccionar un trabajador.');
                    } else if (isEmployeeAssigned(employeeId, excludedRow)) {
                        isValid = setFieldError(selectEl, selectFeedback, 'Este trabajador ya se encuentra asignado a la tarea.');
                    } else {
                        setFieldError(selectEl, selectFeedback, '');
                    }

                    hourFields.forEach(function (field) {
                        if (!validateWorkerHourField(field.input, field.feedback)) {
                            isValid = false;
                        }
                    });

                    if (!isValid) {
                        return;
                    }

                    const selectedOption = selectEl.options[selectEl.selectedIndex];
                    const editarTareaForm = document.getElementById('editarTareaForm');
                    const payload = {
                        employeeId: employeeId,
                        employeeName: selectedOption ? selectedOption.textContent.trim() : '',
                        workedHours: normalizeHourInput(hourFields[0].input.value),
                        extraHours: normalizeHourInput(hourFields[1].input.value),
                        highHours: normalizeHourInput(hourFields[2].input.value),
                        depthHours: normalizeHourInput(hourFields[3].input.value),
                        user: editarTareaForm ? (editarTareaForm.dataset.currentUser || '') : '',
                    };

                    if (config.isEdit && filaTrabajadorEnEdicion) {
                        updateWorkerRow(filaTrabajadorEnEdicion, payload);
                    } else {
                        appendWorkerRow(payload);
                    }

                    if (window.bootstrap) {
                        window.bootstrap.Modal.getOrCreateInstance(workerModalEl).hide();
                    }
                });
            }

            setupWorkerModal({
                modalId: 'agregarTrabajador',
                formId: 'agregarTrabajadorForm',
                selectId: 'agregarTrabajadorEmpleado',
                selectFeedbackId: 'agregarTrabajadorEmpleadoFeedback',
                isEdit: false,
                hours: [
                    { key: 'worked', inputId: 'agregarWorkedHours', feedbackId: 'agregarWorkedHoursFeedback' },
                    { key: 'extra', inputId: 'agregarExtraHours', feedbackId: 'agregarExtraHoursFeedback' },
                    { key: 'high', inputId: 'agregarHighHours', feedbackId: 'agregarHighHoursFeedback' },
                    { key: 'depth', inputId: 'agregarDepthHours', feedbackId: 'agregarDepthHoursFeedback' },
                ],
            });

            setupWorkerModal({
                modalId: 'editarTrabajadores',
                formId: 'editarTrabajadoresForm',
                selectId: 'editarTrabajadorEmpleado',
                selectFeedbackId: 'editarTrabajadorEmpleadoFeedback',
                isEdit: true,
                hours: [
                    { key: 'worked', inputId: 'editarWorkedHours', feedbackId: 'editarWorkedHoursFeedback' },
                    { key: 'extra', inputId: 'editarExtraHours', feedbackId: 'editarExtraHoursFeedback' },
                    { key: 'high', inputId: 'editarHighHours', feedbackId: 'editarHighHoursFeedback' },
                    { key: 'depth', inputId: 'editarDepthHours', feedbackId: 'editarDepthHoursFeedback' },
                ],
            });

            if (editarTareaModalContent) {
                editarTareaModalContent.addEventListener('click', function (event) {
                    const btnAgregar = event.target.closest('#btnAgregarTrabajador');
                    if (btnAgregar) {
                        document.getElementById('agregarTrabajadorEmpleado').value = '';
                        document.getElementById('agregarWorkedHours').value = '0';
                        document.getElementById('agregarExtraHours').value = '0';
                        document.getElementById('agregarHighHours').value = '0';
                        document.getElementById('agregarDepthHours').value = '0';

                        if (window.bootstrap && agregarTrabajadorModalEl) {
                            window.bootstrap.Modal.getOrCreateInstance(agregarTrabajadorModalEl).show();
                        }
                        return;
                    }

                    const btnEditarWorker = event.target.closest('.btn-editar-trabajador');
                    if (btnEditarWorker) {
                        const row = btnEditarWorker.closest('tr');
                        if (!row) {
                            return;
                        }
                        filaTrabajadorEnEdicion = row;
                        document.getElementById('editarTrabajadorEmpleado').value = row.querySelector('.input-employee-id')?.value || '';
                        document.getElementById('editarWorkedHours').value = row.querySelector('.input-worked-hours')?.value || '0';
                        document.getElementById('editarExtraHours').value = row.querySelector('.input-extra-hours')?.value || '0';
                        document.getElementById('editarHighHours').value = row.querySelector('.input-high-hours')?.value || '0';
                        document.getElementById('editarDepthHours').value = row.querySelector('.input-depth-hours')?.value || '0';

                        if (window.bootstrap && editarTrabajadoresModalEl) {
                            window.bootstrap.Modal.getOrCreateInstance(editarTrabajadoresModalEl).show();
                        }
                    }
                });
            }

            document.querySelectorAll('.btn-editar-tarea').forEach(function (button) {
                button.addEventListener('click', async function () {
                    const url = button.dataset.url;
                    if (!url || !editarTareaModalEl || !editarTareaModalContent) {
                        return;
                    }

                    editarTareaModalContent.innerHTML = '<div class="modal-body text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div></div>';

                    if (window.bootstrap) {
                        window.bootstrap.Modal.getOrCreateInstance(editarTareaModalEl, { focus: false }).show();
                    }

                    try {
                        const response = await fetch(url, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        });
                        if (!response.ok) {
                            throw new Error('No se pudo cargar la tarea.');
                        }
                        const html = await response.text();
                        editarTareaModalContent.innerHTML = html;

                        populateEmployeeSelectsFromTemplate();
                        bindTaskFormValidation(
                            document.getElementById('editarTareaForm'),
                            document.getElementById('editarFechaInicio'),
                            document.getElementById('editarFechaInicioFeedback'),
                            document.getElementById('editarDescripcion'),
                            document.getElementById('editarDescripcionFeedback')
                        );
                    } catch (error) {
						alert(error.message);
                        editarTareaModalContent.innerHTML = '<div class="modal-header"><h5 class="modal-title">Error</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div><div class="modal-body"><div class="alert alert-danger mb-0">No se pudieron cargar los datos de la tarea.</div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button></div>';
                    }
                });
            });
        });
    </script>
@stop
