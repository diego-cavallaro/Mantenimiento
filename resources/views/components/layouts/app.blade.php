<!DOCTYPE html>
<html lang="es" class="dark">
    <head>
        <meta charset="UTF-8">
        <title>{{ $title ?? 'FSC Desktop' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    
    <body class="h-screen overflow-hidden bg-fsc">
        <div class="flex h-full">
            @include('layouts.partials.sidebar')

            <div class="flex-1 flex flex-col min-w-0">
                @include('layouts.partials.topbar', ['title' => $title ?? null, 'subtitle' => $subtitle ?? null, 'actions' => $actions ?? null])

                <main class="flex-1 overflow-auto p-6">
                    {{ $slot }}
                </main>

                @include('layouts.partials.status-bar')
            </div>
        </div>

        @livewireScripts
    </body>
</html>