<x-app-layout>
    <form action="{{route('mantenimiento.parquemaquinas')}}" method="GET">
        @csrf
        <button id="btnRefrescar" class="hidden">Refrescar</button>
    </form>

    <div class="max-w-4xl mx-auto mt-10">
        <!-- Botones de las Solapas -->
        <ul class="flex flex-wrap border-b border-gray-200" id="tabs-header">
            @foreach($grupos as $index => $grupo)
                {{-- {{ dd($grupo->ID) }} --}}
                <li class="mr-2">
                    <button 
                        type="button"
                        data-target="tab-{{ $grupo->ID }}"  
                        class="tab-btn inline-block px-4 py-2 text-lg font-medium rounded-t-lg transition-colors
                        {{ $index === 0 ? 'bg-blue-600 text-red-950' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        {{ $grupo->ID }}
                    </button>
                </li>
            @endforeach
        </ul>

        <!-- Contenido de las Solapas -->
        <div class="p-6 bg-white border border-t-0 border-gray-200 rounded-b-lg shadow-sm" id="tabs-content">
            {{-- @foreach($grupos as $index => $grupo)
                <div id="tab-{{ $grupo->ID }}" class="tab-pane {{ $index === 0 ? '' : 'hidden' }}">
                    @foreach($parqueMaquinas->where('GROUP_ID', $grupo->ID) as $maquina)
                        <span class="inline-flex items-center gap-1 border border-gray-300 rounded-md px-1 py-1 text-sm text-gray-800">
                        <img src={{ $maquina->STATUS == 1 ? asset('images/bullet_green.png') : asset('images/bullet_red.png') }} 
                            alt="Estado" class="object-cover">
                            {{ $maquina->ID }}
                        </span>
                    @endforeach
                </div>
            @endforeach --}}
            @foreach($grupos as $index => $grupo)
                <div id="tab-{{ $grupo->ID }}" class="tab-pane {{ $index === 0 ? '' : 'hidden' }}">
                    
                    {{-- 1. Filtramos por grupo y agrupamos por la descripción de la categoría --}}
                    @php
                        $maquinasPorCategoria = $parqueMaquinas
                            ->where('GROUP_ID', $grupo->ID)
                            ->groupBy(function ($maquina) {
                                return $maquina->Categoria->DESCRIPTION ?? 'Sin Categoría';
                            });
                    @endphp

                    {{-- 2. Recorremos cada grupo de categorías --}}
                    @foreach($maquinasPorCategoria as $categoriaNombre => $maquinas)
                        <div class="border border-gray-200 rounded-lg p-4 mb-4 bg-white shadow-sm">
                            
                            {{-- Título de la categoría --}}
                            <span class="text-base font-bold text-gray-700 tracking-wider mb-3 pb-1 border-b border-gray-100">
                                {{ $categoriaNombre }}
                            </span>

                            {{-- Contenedor de las máquinas de esta categoría --}}
                            <div class="flex flex-wrap gap-2">
                                @foreach($maquinas as $maquina)
                                    <span class="inline-flex items-center gap-1 border border-gray-300 rounded-md px-2 py-1 text-sm text-gray-800 bg-gray-50">
                                        <img src="{{ $maquina->STATUS == 1 ? asset('images/bullet_green.png') : asset('images/bullet_red.png') }}" 
                                            alt="Estado" class="object-cover w-3 h-3">
                                        {{ $maquina->ID }}
                                    </span>
                                @endforeach
                            </div>

                        </div>
                    @endforeach

                </div>
            @endforeach            
        </div>
    </div>

    <!-- Cargar SignalR -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/microsoft-signalr/8.0.0/signalr.min.js"></script>

    <!-- Script sencillo para alternar las solapas -->
    <script>
        document.addEventListener('DOMContentLoaded', function () 
        {
            const urlHubApiNetCore = "http://VM-Pruebas/FSC/API/Mantenimiento/Hubs/Machines"; // URL de la API .NET 10

            const buttons = document.querySelectorAll('.tab-btn');
            const panes = document.querySelectorAll('.tab-pane');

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
                //$("#btnRefrescar").click();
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

            buttons.forEach(button => {
                button.addEventListener('click', () => {
                    const targetId = button.getAttribute('data-target');

                    // Ocultar todos los contenidos y restaurar estilos de botones
                    panes.forEach(pane => pane.classList.add('hidden'));
                    buttons.forEach(btn => {
                        btn.classList.remove('bg-blue-600', 'text-red');
                        btn.classList.add('bg-gray-100', 'text-gray-700');
                    });

                    // Mostrar el contenido seleccionado y activar el botón actual
                    document.getElementById(targetId).classList.remove('hidden');
                    button.classList.remove('bg-gray-100', 'text-gray-700');
                    button.classList.add('bg-blue-600', 'text-red');
                });
            });
        });
    </script>
</x-app-layout>