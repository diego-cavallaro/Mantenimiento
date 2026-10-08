<x-app-layout>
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
            @foreach($grupos as $index => $grupo)
                <div id="tab-{{ $grupo->ID }}" class="tab-pane {{ $index === 0 ? '' : 'hidden' }}">
                    @foreach($parqueMaquinas->where('GROUP_ID', $grupo->ID) as $maquina)
                        <span class="inline-flex items-center gap-1 border border-gray-300 rounded-md px-1 py-1 text-sm text-gray-800">
                           <img src={{ $maquina->STATUS == 1 ? asset('images/bullet_green.png') : asset('images/bullet_red.png') }} 
                            alt="Estado" class="object-cover">
                            {{ $maquina->ID }}
                        </span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <!-- Script sencillo para alternar las solapas -->
    <script>
        document.addEventListener('DOMContentLoaded', function () 
        {
            const buttons = document.querySelectorAll('.tab-btn');
            const panes = document.querySelectorAll('.tab-pane');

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