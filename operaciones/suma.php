<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero1 = $_POST['numero1'] ?? '';
    $numero2 = $_POST['numero2'] ?? '';

    if (is_numeric($numero1) && is_numeric($numero2)) {
        $resultado = $numero1 + $numero2;
        echo '<div class="alert alert-success">
                <h5><i class="bi bi-check-circle me-2"></i>Resultado</h5>
                <p class="mb-0">' . $numero1 . ' + ' . $numero2 . ' = <strong>' . $resultado . '</strong></p>
              </div>';
    } else {
        echo '<div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Por favor ingrese números válidos.
              </div>';
    }
}
?>
