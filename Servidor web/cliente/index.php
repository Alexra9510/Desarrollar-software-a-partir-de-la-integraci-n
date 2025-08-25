<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Tareas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f9; display: flex; justify-content: center; align-items: flex-start; min-height: 100vh; }
        .container { max-width: 900px; width: 100%; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin-top: 50px; }
        h1 { color: #333; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .acciones a { margin-right: 10px; text-decoration: none; color: #007bff; transition: color 0.3s; }
        .acciones a:hover { color: #0056b3; }
        .acciones a.eliminar { color: #dc3545; }
        .acciones a.eliminar:hover { color: #c82333; }
        .button-link {
            display: block;
            background-color: #28a745;
            color: white;
            padding: 12px;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            transition: background-color 0.3s;
            font-weight: bold;
        }
        .button-link:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Lista de Tareas</h1>
        <a href="nuevo.php" class="button-link">Agregar Nueva Tarea</a>
        <!-- Tabla para mostrar las tareas -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tarea</th>
                    <th>Descripción</th>
                    <th>Prioridad</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="lista-tareas-body">
                <!-- Las tareas se cargarán aquí con JavaScript -->
                <tr><td colspan='5' style='text-align:center;'>Cargando tareas...</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        // La URL de tu API del servidor. Asegúrate de que la ruta sea correcta.
        const apiUrl = 'http://localhost/Servidor web/servidor/tareasAPI.php';

        // Función para obtener y mostrar las tareas.
        async function obtenerTareas() {
            try {
                const response = await fetch(apiUrl);
                const tareas = await response.json();
                const tbody = document.getElementById('lista-tareas-body');
                tbody.innerHTML = ''; // Limpia la tabla
                
                if (tareas.length > 0) {
                    tareas.forEach(tarea => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${tarea.id}</td>
                            <td>${tarea.tarea}</td>
                            <td>${tarea.descripcion}</td>
                            <td>${tarea.prioridad}</td>
                            <td class='acciones'>
                                <a href='#' onclick="eliminarTarea(${tarea.id}); return false;" class='eliminar'>Eliminar</a>
                                <a href='modificar.php?id=${tarea.id}'>Modificar</a>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });
                } else {
                    tbody.innerHTML = "<tr><td colspan='5' style='text-align:center;'>No hay tareas.</td></tr>";
                }
            } catch (error) {
                console.error('Error al obtener las tareas:', error);
                const tbody = document.getElementById('lista-tareas-body');
                tbody.innerHTML = "<tr><td colspan='5' style='text-align:center; color:red;'>Error al cargar las tareas.</td></tr>";
            }
        }

        // Función para eliminar una tarea.
        async function eliminarTarea(id) {
            if (confirm('¿Estás seguro de que quieres eliminar esta tarea?')) {
                try {
                    const response = await fetch(`${apiUrl}?id=${id}`, {
                        method: 'DELETE'
                    });
                    const result = await response.json();
                    if (result.success) {
                        alert('Tarea eliminada correctamente.');
                        obtenerTareas(); // Vuelve a cargar la lista de tareas.
                    } else {
                        alert('Error al eliminar la tarea: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error al eliminar la tarea:', error);
                    alert('Error de red al eliminar la tarea.');
                }
            }
        }
        
        // Carga las tareas al cargar la página.
        window.onload = obtenerTareas;
    </script>
</body>
</html>
