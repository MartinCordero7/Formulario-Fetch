<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ano = $_POST['ano'] ?? '';
    $anoActual = date('Y');

    if (is_numeric($ano) && $ano >= 1900 && $ano <= $anoActual) {
        $edad = $anoActual - $ano;
        
        echo '<div class="alert alert-success">
                <h5><i class="bi bi-calendar-check me-2"></i>Tu Edad</h5>
                <p class="mb-0">Si naciste en <strong>' . $ano . '</strong>, tienes <strong>' . $edad . ' años</strong></p>
              </div>';
    } else {
        echo '<div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Por favor ingrese un año válido entre 1900 y ' . $anoActual . '.
              </div>';
    }
}
?>
} else {
    echo '<div class="alert alert-danger">Método no permitido</div>';
}
?>
