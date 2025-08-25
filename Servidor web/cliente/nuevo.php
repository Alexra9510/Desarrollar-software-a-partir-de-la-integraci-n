<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Tarea</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f9; display: flex; justify-content: center; align-items: flex-start; min-height: 100vh; }
        .container { max-width: 500px; width: 100%; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin-top: 50px; }
        h1, h2 { color: #333; text-align: center; }
        form { margin-top: 20px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background: #fafafa; }
        input[type="text"], textarea, select { width: 100%; padding: 10px; margin-top: 8px; box-sizing: border-box; border: 1px solid #ddd; border-radius: 4px; }
        input[type="submit"] { width: 100%; background-color: #28a745; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; transition: background-color 0.3s; margin-top: 15px; }
        input[type="submit"]:hover { background-color: #218838; }
        label { margin-top: 15px; display: block; font-weight: bold; color: #555; }
        .back-link {
            display: block;
            background-color: #007bff;
            color: white;
            padding: 12px;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            transition: background-color 0.3s;
            font-weight: bold;
        }
        .back-link:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gestor de Tareas</h1>
        <h2>Agregar Nueva Tarea</h2>
        <form id="form-agregar">
            <label for="tarea">Tarea:</label>
            <input type="text" id="tarea" name="tarea" required>
            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion"></textarea>
            <label for="prioridad">Prioridad:</label>
            <select id="prioridad" name="prioridad" required>
                <option value="Baja">Baja</option>
                <option value="Media" selected>Media</option>
                <option value="Alta">Alta</option>
            </select>
            <input type="submit" value="Agregar Tarea">
        </form>
        <a href="index.php" class="back-link">Volver a la lista de tareas</a>
    </div>

    <script>
        // La URL de tu API del servidor.
        const apiUrl = 'http://localhost/Servidor web/servidor/tareasAPI.php';

        document.getElementById('form-agregar').addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.target;
            const data = {
                tarea: form.tarea.value,
                descripcion: form.descripcion.value,
                prioridad: form.prioridad.value
            };
            
            try {
                const response = await fetch(apiUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                
                if (result.success) {
                    alert('Tarea agregada correctamente.');
                    window.location.href = 'index.php'; // Redirige a la página principal.
                } else {
                    alert('Error al agregar la tarea: ' + result.message);
                }
            } catch (error) {
                console.error('Error de red:', error);
                alert('Error de red al agregar la tarea.');
            }
        });
    </script>
</body>
</html>
