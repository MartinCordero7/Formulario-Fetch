<?php
header('Content-Type: application/json');

require_once '../conexion/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'] ?? '';

    if (empty($id) || !is_numeric($id)) {
        echo json_encode([
            'success' => false,
            'message' => 'ID de usuario no válido.'
        ]);
        exit;
    }

    try {
        // Verificar si el usuario existe
        $checkStmt = $conn->prepare("SELECT nombre FROM usuarios WHERE id = :id");
        $checkStmt->bindParam(':id', $id);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() === 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Usuario no encontrado.'
            ]);
            exit;
        }

        $user = $checkStmt->fetch(PDO::FETCH_ASSOC);

        // Eliminar el usuario
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = :id");
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => "Usuario '{$user['nombre']}' eliminado exitosamente."
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error al eliminar el usuario.'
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
