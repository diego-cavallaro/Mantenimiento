<!DOCTYPE html>
    <html lang="es">
        <head>
            <meta charset="UTF-8">
                <title>FSC Desktop — Mockup</title>
                    <script src="https://cdn.tailwindcss.com"></script>
                        <link rel="preconnect" href="https://fonts.googleapis.com">
                        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
                        <style>
                            :root {
                            --bg: #11151c;
                            --surface: #1a212c;
                            --surface-2: #212a37;
                            --border: #2a3442;
                            --accent: #2f5fd1;
                            --accent-soft: #3d6ee8;
                            --steel: #8a93a3;
                            --text: #e6e9ee;
                            --text-muted: #8b95a5;
                            }
                            body { font-family: 'IBM Plex Sans', sans-serif; background: var(--bg); color: var(--text); }
                            .font-mono-fsc { font-family: 'IBM Plex Mono', monospace; }
                            .sidebar-item { transition: background-color .15s ease, color .15s ease; }
                            .sidebar-item:hover { background-color: var(--surface-2); }
                            .sidebar-item.active { background-color: var(--surface-2); border-left: 3px solid var(--accent); }
                        </style>
            </head>

<body class="h-screen overflow-hidden">
    <div class="flex h-full">

    <!-- SIDEBAR -->
    <aside class="w-60 flex-shrink-0 flex flex-col border-r" style="background-color: var(--surface); border-color: var(--border);">
        <div class="h-16 flex items-center gap-3 px-5 border-b" style="border-color: var(--border);">
        <div class="w-8 h-8 rounded flex items-center justify-center font-bold text-sm" style="background-color: var(--accent);">FSC</div>
        <div>
            <div class="text-sm font-semibold leading-tight">FSC Desktop</div>
            <div class="text-[11px] leading-tight" style="color: var(--text-muted);">Fundición San Cayetano</div>
        </div>
        </div>

        <nav class="flex-1 py-3">
        <div class="px-5 pb-2 text-[11px] uppercase tracking-wide" style="color: var(--text-muted); letter-spacing: 0.06em;">Operación</div>
        <a href="#" class="sidebar-item active flex items-center gap-3 px-5 py-2.5 text-sm font-medium">
            <svg class="w-4 h-4" style="color: var(--accent-soft);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
            Gestión de Menús
        </a>
        <a href="/Mantenimiento/ParqueMaquinas" class="sidebar-item flex items-center gap-3 px-5 py-2.5 text-sm" style="color: var(--text-muted);">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="12" rx="1"/><path d="M8 20h8M12 16v4"/></svg>
            Gestión de Máquinas
        </a>
        <a href="#" class="sidebar-item flex items-center gap-3 px-5 py-2.5 text-sm" style="color: var(--text-muted);">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="3"/><path d="M5 21v-1a7 7 0 0 1 14 0v1"/></svg>
            Maestros
        </a>

        </nav>
    </aside>

  <!-- MAIN COLUMN -->
  <div class="flex-1 flex flex-col min-w-0">

    <!-- TOP BAR -->
    <header class="h-16 flex-shrink-0 flex items-center justify-between px-6 border-b" style="background-color: var(--surface); border-color: var(--border);">
      <div>

      </div>

      <div class="flex items-center gap-2">

        <div class="w-px h-6 mx-2" style="background-color: var(--border);"></div>

        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-semibold" style="background-color: var(--accent);">{{ substr(auth()->user()->name, 0, 2) }}</div>
            <div class="leading-tight">
                <div class="text-sm font-medium">{{ auth()->user()->name }}</div>
                <div class="text-[11px]" style="color: var(--text-muted);">Administrador</div>
            </div>
        </div>
      </div>

    </header>

        <!-- CONTENT -->
        <main class="flex-1 overflow-auto flex items-center justify-center p-10">
        <div class="text-center max-w-md">
            <div class="w-20 h-20 mx-auto rounded-2xl flex items-center justify-center mb-6" style="background-color: var(--accent);">
            <span class="text-3xl font-bold">FSC</span>
            </div>
            <h1 class="text-xl font-semibold mb-2">Fundición San Cayetano</h1>
            <p class="text-sm" style="color: var(--text-muted);">Seleccioná una opción del menú lateral para comenzar a operar el sistema.</p>
        </div>
        </main>

        <!-- STATUS BAR -->
        <footer class="h-8 flex-shrink-0 flex items-center justify-between px-4 border-t text-[11px] font-mono-fsc" style="background-color: var(--surface); border-color: var(--border); color: var(--text-muted);">
            <span>Desktop — Mantenimiento</span>
            <span>v.2.0.0.0</span>
        </footer>

  </div>
</div>

</body>
</html>
