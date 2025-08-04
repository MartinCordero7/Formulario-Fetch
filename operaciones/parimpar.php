<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = $_POST['numero'] ?? '';

    if (is_numeric($numero)) {
        $espar = ($numero % 2 == 0);
        $tipo = $espar ? 'PAR' : 'IMPAR';
        $color = $espar ? 'success' : 'warning';
        $icon = $espar ? 'check-circle' : 'exclamation-circle';
        
        echo '<div class="alert alert-' . $color . '">
                <h5><i class="bi bi-' . $icon . ' me-2"></i>Resultado</h5>
                <p class="mb-0">El número <strong>' . $numero . '</strong> es <strong>' . $tipo . '</strong></p>
              </div>';
    } else {
        echo '<div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Por favor ingrese un número válido.
              </div>';
    }
}
?>
        echo '<div class="alert alert-danger">Por favor ingresa un número válido</div>';
    }
} else {
    echo '<div class="alert alert-danger">Método no permitido</div>';
}
?>
