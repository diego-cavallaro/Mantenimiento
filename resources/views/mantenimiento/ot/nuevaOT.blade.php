<x-app-layout>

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
    </form>

  	<div class="container">     
		<div class="panel panel-primary">
			<div class="panel-heading">Nueva OT</div>
	  		<div class="panel-body">
	  			<div class="row">
	  				<div class="col-md-6" >
	  					<h4>{{ $maquina->first()->ID }}</h4>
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
	  				</div>
					{{-- <div class="col-md-6">
						<input type="checkbox" id="chkFechaProgramacion">
						<span>Con Fecha de Programación</span>
						<div class="panel-body">
							<input type="date" id="fechaProgramacion" name="fechaProgramacion" class="form-control" disabled>
						</div>
						<div>
							<label for="tipoMantenimiento">Tipo Mantenimiento</label>
							<select id="tipoMantenimiento" name="tipoMantenimiento" class="form-control"/>
						</div>
						<div>
							<label for="tipoTrabajo">Tipo Trabajo</label>
							<select id="tipoTrabajo" name="tipoTrabajo" class="form-control"/>
						</div>
						<div>
							<label for="causa">Causa</label>
							<select id="causa" name="causa" class="form-control"/>
						</div>
					</div> --}}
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
				{{-- <div class="row">
					<div class="col-md-12">
						<label for="observaciones">Observaciones</label>
						<textarea id="observaciones" name="observaciones" class="form-control" rows	="4"></textarea>
					</div>
				</div> --}}
	  		</div>
        </div>
    </div>

    <script src="/js/treeview.js"></script>

    <script>

    </script>
</x-app-layout>