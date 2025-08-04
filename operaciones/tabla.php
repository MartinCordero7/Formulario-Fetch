<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = $_POST['numero'] ?? '';

    if (is_numeric($numero)) {
        echo '<div class="alert alert-success">
                <h5><i class="bi bi-table me-2"></i>Tabla del ' . $numero . '</h5>
                <div class="row">';
        
        for ($i = 1; $i <= 10; $i++) {
            $resultado = $numero * $i;
            echo '<div class="col-md-6 mb-2">
                    <span class="badge bg-primary me-2">' . $numero . ' × ' . $i . ' = ' . $resultado . '</span>
                  </div>';
        }
        
        echo '</div></div>';
    } else {
        echo '<div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Por favor ingrese un número válido.
              </div>';
    }
}
?>
