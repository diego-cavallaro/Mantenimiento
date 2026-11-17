<x-app-layout>
{{-- @extends('adminlte::page')

@section('title', $title ?? 'Gestion de Horas Extras')

@section('content_header')
    <h1>@yield('page-title', 'Edición de Horas')</h1>
@stop

@section('content') --}}
	{{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css" />
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script> --}}

	<link rel="stylesheet" href="/css/4.6.3/font-awesome.min.css" />
    <link href="/css/3.3.7/bootstrap.min.css" rel="stylesheet">
	<script src="/jquery/3.1.1/jquery.min.js"></script>

    <link href="/css/treeview.css" rel="stylesheet">

    <form action="{{route('mantenimiento.parquemaquinas')}}" method="GET">
        @csrf
        <button id="btnRefrescar" class="hidden">Refrescar</button>

		<div class="container">
			<div class="panel panel-primary">
				<div class="panel-heading"><h4>OT: {{ $ordenTrabajo->ID }}</h4></div>
				<div class="panel-body">
					<div class="row">
						<div class="col-md-6 border rounded">
							<h5>{{ $maquina->first()->ID }}</h5>
							{{-- <div class="overflow-auto flex-grow-1 pe-2" style="max-height: 400px;"> --}}
							<ul id="tree1">
								@foreach($maquinaPartes as $maquinaParte)
									<li>
										<input type="checkbox" name="{{ $maquinaParte->PART_ID }}">
										{{ $maquinaParte->DESCRIPTION }}
										@if(count($maquinaParte->Partes))
											@include('manageChild',['childs' => $maquinaParte->Partes])
										@endif
									</li>
								@endforeach
							</ul>
							{{-- </div> --}}
						</div>
						<div class="form-group col-md-6 border rounded">
							<div class="form-group border rounded">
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
						<div class="form-group col-md-12 border rounded">
							<label for="observaciones">Observaciones</label>
							<textarea id="observaciones" name="observaciones" class="form-control" rows	="4">{{ $ordenTrabajo->OBSERVATIONS }}</textarea>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 border rounded">
							<div class="row">
								<input type="checkbox" id="chkDeclararParada"/>
								<span>Declarar Parada</span>
							</div>
							<div class="row">
								<div class="col-md-6">
									<input type="date" id="fechaParada" name="fechaParada" class="form-control" disabled/>
								</div>
								<div class="col-md-6">
									<select id="estado" name="estado" class="form-control">
										@foreach ($estados as $estado)
											<option value="{{ $estado->ID }}" >{{ $estado->DESCRIPTION }}</option>
										@endforeach
									</select>
								</div>
							</div>
						</div>
						<div class="col-md-6 border rounded">
							<input type="checkbox" id="chkDeclararInicio"/>
							<span>Declarar Inicio</span>
							<div class="panel-body">
								<input type="date" id="fechaInicio" name="fechaInicio" class="form-control" disabled/>
							</div>
						</div>
					</div>
					<!-- Solapas -->
					<div class="max-w-4xl mx-auto mt-10">
						<!-- Botones de las Solapas -->
						<ul class="flex flex-wrap border-b border-gray-200" id="tabs-header">
							<li class="mr-2">
								<button 
									type="button"
									data-target="tab-Tareas"  
									class="tab-btn inline-block px-4 py-2 text-lg font-medium rounded-t-lg transition-colors bg-gray-200 text-gray-800 hover:bg-gray-300">
									Tareas Personal
								</button>
							</li>
							<li class="mr-2">
								<button 
									type="button"
									data-target="tab-OTSimilares"  
									class="tab-btn inline-block px-4 py-2 text-lg font-medium rounded-t-lg transition-colors bg-blue-600 text-black shadow-sm">
									OT Similares
								</button>
							</li>
						</ul>					
					</div>
					<div class="p-6 bg-white border border-t-0 border-gray-200 rounded-b-lg shadow-sm" id="tabs-content">
						<div id="tab-Tareas" class="tab-pane">
							<!-- Contenido de la solapa Tareas Personal -->
							<span>Aca van las Tareas</span>
							<table id='extras'class="table table-bordered table-hover">
								<thead>
									<th>Numero</th>
									<th>Fec.Inicio</th>
									<th>Fec.Fin</th>
									<th>Descripcion</th>
									<th>Creada Por</th>
									<th>Fecha Cierre</th>
									<th>Cerrada por</th>
								</thead>
								<tbody>
									@foreach ($ordenTrabajo->OrdenTrabajoTareas as $tarea)
										{{-- {{dd($extra->Empleado)}}; --}}
										<tr>
											<td>{{$tarea->TASK_NO}}</td>
											{{-- <td>{{ $extra->Empleado->Apellido.", ".$extra->Empleado->Nombre }}</td> --}}
											<td class="text-center">{{ Carbon\Carbon::createFromDate($tarea->START_DATE)->format('d-m-Y') }}</td>
											<td class="text-center">{{ Carbon\Carbon::createFromDate($tarea->END_DATE)->format('H:i:s') }} </td>
											<td class="text-center">{{ $tarea->OBSERVATIONS }}</td>
											<td>{{$tarea->USER}}</td>
											<td class="text-center">{{ Carbon\Carbon::createFromDate($tarea->CLOSE_DATE)->format('d-m-Y') }}</td>
											<td>{{$tarea->CLOSE_USER}}</td>
										</tr>
									@endforeach
								</tbody>
							</table>							
						</div>
						<div id="tab-OTSimilares" class="tab-pane hidden">
							<!-- Contenido de la solapa OT Similares -->
							<span>Aca las OTs similares</span>
						</div>
					</div>
				</div>
			</div>
		</div>
    </form>
{{-- @stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin-custom.css') }}">
    @stack('styles')
@stop

@section('js') --}}
    <script src="/js/treeview.js"></script>

    {{-- @stack('scripts') --}}
    <script>
		document.addEventListener('DOMContentLoaded', function () {
			// 1. Seleccionamos correctamente los elementos del DOM
			const buttons = document.querySelectorAll('.tab-btn');
			const panes = document.querySelectorAll('.tab-pane');

			buttons.forEach(button => {
				button.addEventListener('click', () => {
					const targetId = button.getAttribute('data-target');

					// 2. Ocultar todos los contenidos
					panes.forEach(pane => pane.classList.add('hidden'));

					// 3. Restaurar los estilos por defecto de todos los botones
					buttons.forEach(btn => {
						btn.classList.add('bg-blue-600', 'text-black', 'shadow-sm');
						btn.classList.remove('bg-gray-200', 'text-gray-800', 'hover:bg-gray-300');
					});

					// 4. Mostrar el contenido de la solapa seleccionada
					document.getElementById(targetId).classList.remove('hidden');

					// 5. Aplicar estilos activos al botón presionado
					button.classList.add('bg-gray-200', 'text-gray-800', 'hover:bg-gray-300');
					button.classList.remove('bg-blue-600', 'text-black', 'shadow-sm');
				});
			});
		});
    </script>
{{-- @stop --}}
</x-app-layout>