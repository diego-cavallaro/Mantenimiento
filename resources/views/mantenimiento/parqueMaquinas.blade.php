{{-- <x-app-layout> --}}
@extends('adminlte::page')

@section('title', $title ?? 'Gestion de Máquinas')

@section('content_header')
    <h1>@yield('page-title', 'Parque de Máquinas')</h1>
@stop

@section('content')
    <form action="{{ route('mantenimiento.parquemaquinas') }}" method="GET">
        @csrf
        <button id="btnRefrescar" type="submit" class="d-none">Refrescar</button>
    </form>

    <div class="card card-primary card-outline card-tabs">
        <div class="card-header p-0 pt-1 border-bottom-0">
            <ul class="nav nav-tabs" id="parqueTabs" role="tablist">
                @foreach($grupos as $index => $grupo)
                    <li class="nav-item" role="presentation">
                        <button
                            class="nav-link {{ $index === 0 ? 'active' : '' }}"
                            id="grupo-tab-{{ $index }}"
                            data-bs-toggle="tab"
                            data-bs-target="#tab-grupo-{{ $index }}"
                            type="button"
                            role="tab"
                            aria-controls="tab-grupo-{{ $index }}"
                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                            {{ $grupo->ID }}
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="card-body">
            <div class="tab-content" id="parqueTabsContent">
                @foreach($grupos as $index => $grupo)
                    <div
                        class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                        id="tab-grupo-{{ $index }}"
                        role="tabpanel"
                        aria-labelledby="grupo-tab-{{ $index }}"
                        tabindex="0">

                        @php
                            $maquinasPorCategoria = $parqueMaquinas
                                ->where('GROUP_ID', $grupo->ID)
                                ->groupBy(function ($maquina) {
                                    return $maquina->Categoria->DESCRIPTION ?? 'Sin Categoría';
                                });
                        @endphp

                        @forelse($maquinasPorCategoria as $categoriaNombre => $maquinas)
                            <div class="card card-outline card-secondary mb-3">
                                <div class="card-header py-2">
                                    <h3 class="card-title mb-0">{{ $categoriaNombre }}</h3>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($maquinas as $maquina)
                                            <span class="badge text-bg-light border fw-normal d-inline-flex align-items-center">
                                                <img src="{{ $maquina->STATUS == 1 ? asset('images/bullet_green.png') : asset('images/bullet_red.png') }}"
                                                    alt="Estado"
                                                    width="12"
                                                    height="12"
                                                    class="me-1">
                                                {{ $maquina->ID }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted mb-0">No hay máquinas en este grupo.</p>
                        @endforelse
                    </div>
                @endforeach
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
    <!-- Cargar SignalR -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/microsoft-signalr/8.0.0/signalr.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function ()
        {
            const urlHubApiNetCore = "{{ config('app.apiPushUrl') }}"; // URL de la API .NET 10

            // 1. Construir la conexión hacia el Hub SignalR de .NET Core 10
            const connection = new signalR.HubConnectionBuilder()
                .withUrl(urlHubApiNetCore
                , {
                    skipNegotiation: true,
                    transport: signalR.HttpTransportType.WebSockets
                }
                )
                .withAutomaticReconnect()
                .build();

            // 2. Escuchar el evento enviado desde 'OnQueryNotificationChanged'
            connection.on("ReceiveMachinesChange", function (data) {
                //console.log("Push recibido desde .NET 10:", data);
                //alert("Se reicbió con éxito a las notificaciones Push (.NET 10).");
                document.getElementById('btnRefrescar').click();
            });

            // 3. Iniciar la suscripción/conexión
            async function iniciarConexion() {
                try {
                    await connection.start();
                } catch (err) {
                    console.error("Error al conectar con SignalR Hub:", err);
                    setTimeout(iniciarConexion, 5000);
                }
            }

            iniciarConexion();
        });
    </script>
@stop
{{-- </x-app-layout> --}}