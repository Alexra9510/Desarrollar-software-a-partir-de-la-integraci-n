<?php
// obtener el ID de la URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Tarea</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f9; display: flex; justify-content: center; align-items: flex-start; min-height: 100vh; }
        .container { max-width: 500px; width: 100%; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin-top: 50px; }
        h1 { color: #333; text-align: center; }
        form { margin-top: 20px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background: #fafafa; }
        input[type="text"], textarea, select { width: 100%; padding: 10px; margin-top: 8px; box-sizing: border-box; border: 1px solid #ddd; border-radius: 4px; }
        input[type="submit"] { width: 100%; background-color: #ffc107; color: #333; padding: 12px; border: none; border-radius: 5px; cursor: pointer; transition: background-color 0.3s; margin-top: 15px; }
        input[type="submit"]:hover { background-color: #e0a800; }
        label { margin-top: 15px; display: block; font-weight: bold; color: #555; }
        .back-link { display: block; margin-top: 20px; text-align: center; color: #007bff; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Modificar Tarea</h1>
        <form id="form-modificar">
            <input type="hidden" id="task-id" name="id" value="<?php echo $id; ?>">
            <label for="tarea">Tarea:</label><br>
            <input type="text" id="tarea" name="tarea" required><br>
            <label for="descripcion">Descripción:</label><br>
            <textarea id="descripcion" name="descripcion"></textarea><br>
            <label for="prioridad">Prioridad:</label><br>
            <select id="prioridad" name="prioridad" required>
                <option value="Baja">Baja</option>
                <option value="Media">Media</option>
                <option value="Alta">Alta</option>
            </select><br>
            <input type="submit" value="Guardar Cambios">
        </form>
        <a href="index.php" class="back-link">Volver a la lista de tareas</a>
    </div>

    <script>
        const taskId = document.getElementById('task-id').value;
        const apiUrl = 'http://localhost/Servidor web/servidor/tareasAPI.php';

        // Carga la tarea existente en el formulario.
        async function cargarTarea() {
            if (!taskId) {
                alert('ID de tarea no válido.');
                return;
            }
            try {
                const response = await fetch(`${apiUrl}?id=${taskId}`);
                const task = await response.json();
                if (task) {
                    document.getElementById('tarea').value = task.tarea;
                    document.getElementById('descripcion').value = task.descripcion;
                    document.getElementById('prioridad').value = task.prioridad;
                } else {
                    alert('Tarea no encontrada.');
                }
            } catch (error) {
                console.error('Error al cargar la tarea:', error);
                alert('Error al cargar la tarea.');
            }
        }

        // Maneja el envío del formulario para actualizar.
        document.getElementById('form-modificar').addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.target;
            const data = {
                tarea: form.tarea.value,
                descripcion: form.descripcion.value,
                prioridad: form.prioridad.value
            };
            
            try {
                const response = await fetch(`${apiUrl}?id=${taskId}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                
                if (result.success) {
                    alert('Tarea modificada correctamente.');
                    window.location.href = 'index.php'; // Redirige a la lista de tareas.
                } else {
                    alert('Error al modificar la tarea.');
                }
            } catch (error) {
                console.error('Error de red:', error);
                alert('Error de red al modificar la tarea.');
            }
        });
        
        window.onload = cargarTarea;
    </script>
</body>
</html>

