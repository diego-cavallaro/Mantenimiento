@extends('adminlte::page')

@section('title', $title ?? 'Gestion de OTs')

@section('content_header')
    <h2>@yield('page-title', 'Edición de OT')</h2>
@stop
|
@section('content')

	<link rel="stylesheet" href="/css/4.6.3/font-awesome.min.css" />
	<script src="/jquery/3.1.1/jquery.min.js"></script>

    <link href="/css/treeview.css" rel="stylesheet">

    <form action="{{route('mantenimiento.parquemaquinas')}}" method="GET">
        @csrf
        {{-- <button id="btnRefrescar" class="display:none">Refrescar</button> --}}
		<div class="container">
			<div class="panel panel-primary">
				<div class="panel-heading"><h2>OT: {{ $ordenTrabajo->ID }}</h2></div>
				<div class="panel-body p-1">
					<div class="row">
						<div class="card-body col-md-6 border rounded p-1">
							<h5>{{ $maquina->first()->ID }}</h5>
							{{-- <div class="overflow-auto flex-grow-1 pe-2" style="max-height: 400px;"> --}}
							<ul id="tree1">
								@foreach($maquinaPartes as $maquinaParte)
									<li>
										<input type="checkbox" id="{{ $maquinaParte->PART_ID }}" name="{{ $maquinaParte->PART_ID }}" 
										    {{ in_array($maquinaParte->PART_ID, $parteMaquinasOT) ? 'checked' : '' }}>
										{{ $maquinaParte->DESCRIPTION }}
										@if(count($maquinaParte->Partes))
											@include('manageChild',['childs' => $maquinaParte->Partes])
										@endif
									</li>
								@endforeach
							</ul>
							{{-- </div> --}}
						</div>
						<div class="card-body col-md-6 border rounded p-1">
							<div class="card-body border rounded p-1">
								<input type="checkbox" id="chkFechaProgramacion" {{is_null($ordenTrabajo->PROGRAMMING_DATE) ? '' : 'checked'}}/>
								<span>Con Fecha de Programación</span>
								<div class="panel-body">
									<input type="date" id="fechaProgramacion" name="fechaProgramacion" class="form-control" 
									   value="{{ is_null($ordenTrabajo->PROGRAMMING_DATE) ? '' : \Carbon\Carbon::parse($ordenTrabajo->PROGRAMMING_DATE)->format('Y-m-d') }}"
									   {{ is_null($ordenTrabajo->PROGRAMMING_DATE) ? 'disabled' : ''}}/>
								</div>
							</div>
							<div>
								<label for="tipoMantenimiento">Tipo Mantenimiento</label>
								<select id="tipoMantenimiento" name="tipoMantenimiento" class="form-control">
									@foreach ($tiposMantenimiento as $tipo)
										<option value="{{ $tipo->ID }}" {{$tipo->ID == $ordenTrabajo->MAINTENANCE_TYPE ? "selected" : ""}}>{{ $tipo->ID }}</option>
									@endforeach
								</select>
							</div>
							<div>
								<label for="tipoTrabajo">Tipo Trabajo</label>
								<select id="tipoTrabajo" name="tipoTrabajo" class="form-control">
									@foreach ($tiposTrabajo as $tipoTrabajo)
										<option value="{{ $tipoTrabajo->ID }}" {{$tipoTrabajo->ID == $ordenTrabajo->JOB_TYPE ? "selected" : ""}}>{{ $tipoTrabajo->ID }}</option>
									@endforeach
								</select>
							</div>
							<div>
								<label for="causa">Causa</label>
								<select id="causa" name="causa" class="form-control">
									@foreach ($causas as $causa)
										<option value="{{ $causa->ID }}" {{$causa->ID == $ordenTrabajo->ID_STOP_CAUSE ? "selected" : ""}}>{{ $causa->DESCRIPTION }}</option>
									@endforeach
								</select>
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
					<div class="row">
						<div class="card-body col-md-12 border rounded p-1">
							<label for="observaciones">Observaciones</label>
							<textarea id="observaciones" name="observaciones" class="form-control" rows	="4">{{ $ordenTrabajo->OBSERVATIONS }}</textarea>
						</div>
					</div>
					<div class="row">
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
						</div>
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
								<table id='extras'class="table table-bordered table-hover">
									<thead>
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
												<td class="text-end">{{$tarea->TASK_NO}}</td>
												{{-- <td>{{ $extra->Empleado->Apellido.", ".$extra->Empleado->Nombre }}</td> --}}
												<td class="text-truncate">{{ Carbon\Carbon::createFromDate($tarea->START_DATE)->format('d-m-Y') }}</td>
												<td class="text-truncate">{{ Carbon\Carbon::createFromDate($tarea->END_DATE)->format('d-m-Y') }} </td>
												<td title = "{{ $tarea->OBSERVATIONS }}">{{ Illuminate\Support\Str::limit($tarea->OBSERVATIONS, 50) }}</td>
												<td>{{$tarea->USER}}</td>
												<td class="text-truncate">{{ Carbon\Carbon::createFromDate($tarea->CLOSE_DATE)->format('d-m-Y') }}</td>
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
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin-custom.css') }}">
    @stack('styles')
@stop

@section('js')
    @stack('scripts')
    <script src="/js/treeview.js"></script>
@stop
