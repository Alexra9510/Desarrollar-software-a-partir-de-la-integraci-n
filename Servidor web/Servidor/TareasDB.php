<?php
// TareasDB.php

// Define una clase para manejar la conexión a la base de datos y las operaciones.
class TareasDB {
    private $conn;

    public function __construct() {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "task_manager";
        
        $this->conn = new mysqli($servername, $username, $password, $dbname);
        
        // Verifica la conexión a la base de datos.
        if ($this->conn->connect_error) {
            die(json_encode(["success" => false, "message" => "Conexión fallida: " . $this->conn->connect_error]));
        }
    }
    
    // Función para obtener todas las tareas de la base de datos.
    public function obtenerTareas() {
        // CAMBIO AQUÍ: 'ORDER BY id ASC' para ordenar de la más vieja a la más nueva.
        $sql = "SELECT id, tarea, descripcion, prioridad FROM tasks ORDER BY id ASC";
        $result = $this->conn->query($sql);
        $tareas = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $tareas[] = $row;
            }
        }
        return $tareas;
    }
    
    // Función para obtener una sola tarea por su ID.
    public function obtenerTarea($id) {
        $sql = "SELECT id, tarea, descripcion, prioridad FROM tasks WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Función para agregar una nueva tarea.
    public function agregarTarea($tarea, $descripcion, $prioridad) {
        $sql = "INSERT INTO tasks (tarea, descripcion, prioridad) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $tarea, $descripcion, $prioridad);
        $stmt->execute();
        return $stmt->insert_id;
    }
    
    // Función para actualizar una tarea existente.
    public function actualizarTarea($id, $tarea, $descripcion, $prioridad) {
        $sql = "UPDATE tasks SET tarea=?, descripcion=?, prioridad=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssi", $tarea, $descripcion, $prioridad, $id);
        return $stmt->execute();
    }
    
    // Función para eliminar una tarea.
    public function eliminarTarea($id) {
        $sql = "DELETE FROM tasks WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    // Cierra la conexión a la base de datos.
    public function __destruct() {
        $this->conn->close();
    }
}
?>
