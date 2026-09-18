{{-- @extends('adminlte::page')

@section('title', $title ?? 'Mantenimiento')

@section('content_header')
    <h1>@yield('page-title', 'Parque de Máquinas')</h1>
@stop --}}

{{-- @section('content') --}}
    {{-- Dynamic content --}}
    <div class="card-body">
        <form action="{{ route('mantenimiento.parquemaquinas')}}" method="POST">
            @csrf
            @method("GET")
            <button type="submit" id="btnExport" class="btn btn-secondary">
                Exportar
            </button>

        </form>
    </div>
{{-- @stop --}}

{{-- @section('css')
    <link rel="stylesheet" href="{{ asset('css/admin-custom.css') }}">
    @stack('styles')
@stop --}}

{{-- @section('js')
    @stack('scripts')
    <script>

    </script>
@stop --}}