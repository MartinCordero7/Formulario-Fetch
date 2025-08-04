<?php
header('Content-Type: application/json');

// Conectar a la base de datos
require_once '../conexion/db.php';

//recibir datos del formulario post
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $edad = trim($_POST['edad'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validar datos
    if (empty($nombre) || empty($edad) || empty($email)) {
        echo json_encode([
            'success' => false,
            'message' => 'Todos los campos son obligatorios.'
        ]);
        exit;
    }

    // Validar email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'El email no tiene un formato válido.'
        ]);
        exit;
    }

    // Validar edad
    if (!is_numeric($edad) || $edad < 1 || $edad > 120) {
        echo json_encode([
            'success' => false,
            'message' => 'La edad debe ser un número entre 1 y 120.'
        ]);
        exit;
    }

    try {
        // Verificar si el email ya existe
        $checkStmt = $conn->prepare("SELECT id FROM usuarios WHERE email = :email");
        $checkStmt->bindParam(':email', $email);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'El email ya está registrado.'
            ]);
            exit;
        }

        // Preparar la consulta SQL
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, edad, email) VALUES (:nombre, :edad, :email)");
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':edad', $edad);
        $stmt->bindParam(':email', $email);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Usuario creado exitosamente.',
                'user_id' => $conn->lastInsertId()
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error al crear el usuario.'
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error de base de datos: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido.'
    ]);
}
?>