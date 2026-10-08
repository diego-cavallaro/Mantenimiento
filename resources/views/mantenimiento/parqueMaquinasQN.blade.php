<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Notificaciones en Tiempo Real - Laravel 12</title>
        <!-- Tailwind CSS (Incluido en Laravel por defecto) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 p-8">

        <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
            <h1 class="text-2xl font-bold mb-4 text-gray-800">Notificaciones en Tiempo Real</h1>
            
            <!-- Estado de la conexión -->
            <div id="estado-conexion" class="mb-4 p-3 rounded bg-yellow-100 text-yellow-800">
                Conectando con el servidor de notificaciones (.NET 10)...
            </div>

            <!-- Lista donde se renderizan los Push recibidos -->
            <div class="border-t pt-4">
                <h2 class="text-lg font-semibold mb-2">Historial de Eventos:</h2>
                <ul id="lista-notificaciones" class="space-y-2">
                    <li class="text-gray-500 italic">Esperando eventos de SQL Server Query Notification...</li>
                </ul>
            </div>
        </div>

        <!-- Cargar SignalR -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/microsoft-signalr/8.0.0/signalr.min.js"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function () 
            {
                const urlHubApiNetCore = "http://VM-Pruebas/FSC/API/Mantenimiento/Hubs/Machines"; // URL de la API .NET 10
                //const urlHubApiNetCore = "https://localhost:7212/FSC/Hubs/Machines";
                const contenedorEstado = document.getElementById("estado-conexion");
                const listaNotificaciones = document.getElementById("lista-notificaciones");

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
                    console.log("Push recibido desde .NET 10:", data);

                    // Limpiar mensaje por defecto si existe
                    if (listaNotificaciones.children[0]?.classList.contains('italic')) {
                        listaNotificaciones.innerHTML = '';
                    }

                    // Crear elemento de la lista para mostrar la alerta
                    const li = document.createElement("li");
                    li.className = "p-3 bg-blue-50 border-l-4 border-blue-500 text-blue-900 rounded shadow-sm";
                    li.innerHTML = `
                        <p class="font-bold">${data.mensaje}</p>
                        <span class="text-xs text-gray-500">Tipo: ${data.tipo} | Fecha: ${new Date(data.fecha).toLocaleTimeString()}</span>
                    `;

                    listaNotificaciones.prepend(li);
                });

                // 3. Iniciar la suscripción/conexión
                async function iniciarConexion() {
                    try {
                        await connection.start();
                        contenedorEstado.className = "mb-4 p-3 rounded bg-green-100 text-green-800";
                        contenedorEstado.textContent = "Suscrito con éxito a las notificaciones Push (.NET 10).";
                    } catch (err) {
                        console.error("Error al conectar con SignalR Hub:", err);
                        contenedorEstado.className = "mb-4 p-3 rounded bg-red-100 text-red-800";
                        contenedorEstado.textContent = "Error al conectar con la API de .NET 10. Reintentando... Err Detail: " + err.message;
                        setTimeout(iniciarConexion, 5000);
                    }
                }

                iniciarConexion();
            });
        </script>
    </body>
</html>