<header class="h-16 flex-shrink-0 flex items-center justify-between px-6 border-b bg-surface border-fsc-border">
    <div>
        <div class="text-sm font-semibold">{{ $title ?? 'Panel' }}</div>
        <div class="text-xs text-muted">{{ $subtitle ?? '' }}</div>
    </div>

    <div class="flex items-center gap-2">
        {{ $actions ?? '' }} {{-- slot para botones específicos de cada pantalla --}}
        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-semibold bg-accent">
            {{ auth()->user()->initials() }}
        </div>
        <span class="text-sm font-medium">{{ auth()->user()->name }}</span>
    </div>
</header>