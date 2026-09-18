@extends('adminlte::page')

@section('title', $title ?? 'Mantenimiento')

@section('content_header')
    <h1>@yield('page-title', 'Inicio')</h1>
@stop

@section('content')
    {{-- Dynamic content --}}
    <div class="card-body">
        <form action="{{ route('mantenimiento.show')}}" method="POST">
            @csrf
            @method("POST")

        </form>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin-custom.css') }}">
    @stack('styles')
@stop

@section('js')
    @stack('scripts')
    <script>

    </script>
@stop            