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
								<i class="bi bi-save"></i>
								<span>Guardar</span>
							</button>
							<a class="btn btn-secondary d-inline-flex align-items-center gap-2">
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
											<input type="checkbox" id="part.{{ $maquinaParte->PART_ID }}" name="part.{{ $maquinaParte->PART_ID }}" 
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
													<button title="Editar Tarea" type="button" class="btn btn-outline-secondary d-inline-flex align-items-center">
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
        });
    </script>
@stop
