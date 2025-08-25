<?php
// tareasAPI.php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

require 'TareasDB.php';
$db = new TareasDB();

// Maneja las peticiones HTTP según el método (GET, POST, PUT, DELETE).
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Si hay un ID en la URL, obtiene una sola tarea. Si no, obtiene todas.
        if (isset($_GET['id'])) {
            $tarea = $db->obtenerTarea($_GET['id']);
            echo json_encode($tarea);
        } else {
            $tareas = $db->obtenerTareas();
            echo json_encode($tareas);
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if ($data) {
            $tarea = $data['tarea'];
            $descripcion = $data['descripcion'];
            $prioridad = $data['prioridad'];
            $id = $db->agregarTarea($tarea, $descripcion, $prioridad);
            echo json_encode(["success" => true, "id" => $id]);
        } else {
            echo json_encode(["success" => false, "message" => "Datos de entrada inválidos."]);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        if ($data && isset($_GET['id'])) {
            $id = $_GET['id'];
            $tarea = $data['tarea'];
            $descripcion = $data['descripcion'];
            $prioridad = $data['prioridad'];
            $result = $db->actualizarTarea($id, $tarea, $descripcion, $prioridad);
            echo json_encode(["success" => $result]);
        } else {
            echo json_encode(["success" => false, "message" => "Datos de entrada inválidos."]);
        }
        break;

    case 'DELETE':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $result = $db->eliminarTarea($id);
            echo json_encode(["success" => $result]);
        } else {
            echo json_encode(["success" => false, "message" => "ID de tarea no proporcionado."]);
        }
        break;
    
    default:
        // Maneja métodos de petición no soportados.
        http_response_code(405);
        echo json_encode(["success" => false, "message" => "Método no permitido."]);
        break;
}
?>