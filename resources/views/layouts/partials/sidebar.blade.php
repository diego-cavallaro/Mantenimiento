<aside class="w-60 flex-shrink-0 flex flex-col border-r bg-surface border-fsc-border">
    <div class="h-16 flex items-center gap-3 px-5 border-b border-fsc-border">
        <div class="w-8 h-8 rounded flex items-center justify-center font-bold text-sm bg-accent">FS</div>
        <div>
            <div class="text-sm font-semibold leading-tight">FSC Desktop</div>
            <div class="text-[11px] leading-tight text-muted">Fundición San Cayetano</div>
        </div>
    </div>

    <nav class="flex-1 py-3">
        {{-- podés recorrer un array de items o dejarlo fijo --}}
        <a href="{{ route('menus.index') }}"
           class="sidebar-item flex items-center gap-3 px-5 py-2.5 text-sm font-medium {{ request()->routeIs('menus.*') ? 'active' : '' }}">
            Gestión de Menús
        </a>
        <a href="{{ route('maquinas.index') }}" class="sidebar-item flex items-center gap-3 px-5 py-2.5 text-sm {{ request()->routeIs('maquinas.*') ? 'active' : '' }}">
            Gestión de Máquinas
        </a>
        <a href="{{ route('maestros.index') }}" class="sidebar-item flex items-center gap-3 px-5 py-2.5 text-sm {{ request()->routeIs('maestros.*') ? 'active' : '' }}">
            Maestros
        </a>
    </nav>
</aside>