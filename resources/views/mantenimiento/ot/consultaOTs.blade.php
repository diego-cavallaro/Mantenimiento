@extends('adminlte::page')

@section('title', $title ?? 'Gestion de OTs')

@section('content_header')
    <h4>@yield('page-title', 'Consulta de Ordenes de Trabajo')</h4>
@stop

@section('content')
    {{-- Dynamic content --}}
    <div class="card-body">
        <form action="{{route('mantenimiento.OT.filterOTs')}}" method="POST">
            @csrf
            <div class="row">
                <div class="form-group col-md-3">
                    <label for="maquina">Maquina</label>
                    <select name="maquina" id="maquina" class="form-control" required onchange="refrescarPantalla()">
                       @foreach ($maquinas as $maquina)
                          <option value="{{ $maquina->ID }}" {{$maquina->ID == $idMaquina ? "selected" : ""}} >{{ $maquina->DESCRIPTION }}</option>
                       @endforeach
                    </select>
                </div>
                {{--------------------------------------------------------------------------------------------}}
                <div class="form-group col-md-2">
                   <label for="desde">Desde</label>
                   <input type="date" id="desde" name="desde" 
                          value="{{ Carbon\Carbon::parse($fechaDesde)->format('Y-m-d') }}" 
                          class="form-control" required onchange="refrescarPantalla()">
                </div>
                <div class="form-group col-md-2">
                   <label for="hasta">Hasta</label>
                   <input type="date" id="hasta" name="hasta" value="{{ Carbon\Carbon::parse($fechaHasta)->format('Y-m-d') }}" class="form-control" required onchange="refrescarPantalla()">
                </div>
                <div class="form-group col-md-3">
                    <label for="estado">Estado</label>
                    <select name="estado" id="estado" class="form-control" required onchange="refrescarPantalla()">
                       @foreach ($estadosOT as $key => $value)
                          <option value="{{ $key }}" {{$key == $estado ? "selected" : ""}} >{{ $value }}</option>
                       @endforeach
                    </select>
                </div>
                {{-- <div class="form-group col-md-3">
                </div>
                <div class="form-group col-md-2 text-right">
                    <a href="{{ route('extras.carga') }}" class="btn btn-primary">
                        Carga de Horas
                    </a>
                </div> --}}
                {{--------------------------------------------------------------------------------------------}}
            </div>
            <button id="btnRefrescar" type="submit" class="d-none">Refrescar</button>
        </form>
        <table id='doc'class="table table-bordered table-hover">
            <thead>
                <th></th>
                <th>OT</th>
                <th>Equipo</th>
                <th>Fecha Alta</th>
                <th>Usuario Alta</th>
                <th>Fecha Programacion</th>
                <th>Asignada A</th>
                <th>Observaciones</th>
                <th>Tipo Mant.</th>
                <th>Estado</th>
            </thead>
            <tbody>
                @foreach ($ordenesTrabajo as $orden)
                    {{-- {{dd($orden->Empleado)}}; --}}
                    <tr>
                        <td class="text-center">
                            <!-- Botón Editar -->
                            <a href="{{ route('mantenimiento.OT.modificar', ['otNro' => $orden->ID]) }}"
                               title="Editar OT"
                               class="btn btn-outline-secondary d-inline-flex align-items-center">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </td>
                        <td>{{$orden->ID}}</td>
                        <td>{{ $orden->MACHINE_ID }}</td>
                        <td class="text-center">{{ Carbon\Carbon::createFromDate($orden->CREATE_DATE)->format('d-m-Y') }}</td>
                        <td>{{$orden->USER}}</td>
                        <td class="text-center">{{ is_null($orden->PROGRAMMING_DATE) ? '' : Carbon\Carbon::createFromDate($orden->PROGRAMMING_DATE)->format('d-m-Y') }}</td>
                        <td>{{$orden->ASSIGNED_TO}}</td>
                        <td title = "{{ $orden->OBSERVATIONS }}">{{ Illuminate\Support\Str::limit($orden->OBSERVATIONS, 50) }}</td>
                        <td>{{$orden->JOB_TYPE}}</td>
                        <td>{{$orden->STATUS}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <hr>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin-custom.css') }}">
    @stack('styles')
@stop

@section('js')
    @stack('scripts')
    <script>
        function refrescarPantalla()
        {
            document.getElementById('btnRefrescar').click();
        }
    </script>
@stop