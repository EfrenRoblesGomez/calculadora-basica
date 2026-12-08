<?php

function pedir_valor_numerico($valor) {
    $valor = trim((string)$valor);
    $valor = str_replace(',', '.', $valor);

    if ($valor === '' || !is_numeric($valor)) {
        return null;
    }

    return (float)$valor;
}

function formatearNumero($num) {
    $resultado = number_format((float)$num, 10, '.', '');
    return rtrim(rtrim($resultado, '0'), '.') ?: '0';
}

$nombreCompleto = "Efren Alexander Robles Gomez";
$gradoGrupo = "5°J";

$mensaje = '';
$resultado = null;
$operacion = '';
$n1 = null;
$n2 = null;
$opcion = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $opcion = $_POST['opcion'] ?? '';
    $num1Raw = $_POST['num1'] ?? '';
    $num2Raw = $_POST['num2'] ?? '';

    if ($opcion === 'salir') {
        $mensaje = "Gracias por usar la calculadora, {$nombreCompleto}. ¡Hasta luego!";
        $operacion = "Salir del Programa";
    } else {
        $operacion = $opcion;
        $n1 = pedir_valor_numerico($num1Raw);
        $n2 = pedir_valor_numerico($num2Raw);

        if ($n1 === null || $n2 === null) {
            $mensaje = "Error: Ingresa valores numéricos válidos en ambos campos.";
        } else {
            switch ($opcion) {
                case 'suma':
                    $resultado = $n1 + $n2;
                    $mensaje = "Operación: Suma";
                    break;

                case 'resta':
                    $resultado = $n1 - $n2;
                    $mensaje = "Operación: Resta";
                    break;

                case 'multiplicacion':
                    $resultado = $n1 * $n2;
                    $mensaje = "Operación: Multiplicación";
                    break;

                case 'division':
                    if ($n2 == 0.0) {
                        $mensaje = "Error: No se puede dividir entre cero.";
                    } else {
                        $resultado = $n1 / $n2;
                        $mensaje = "Operación: División";
                    }
                    break;

                default:
                    $mensaje = "Error: Selecciona una operación válida.";
                    break;
            }
        }
    }
} else {
    $mensaje = "Acceso no permitido. Vuelve al menú para usar la calculadora.";
}

$simbolo = match ($operacion) {
    'suma' => '+',
    'resta' => '−',
    'multiplicacion' => '×',
    'division' => '÷',
    default => '',
};
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Resultados - Calculadora Básica</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-gradient">
  <main class="container py-4">
    <div class="text-center mb-3">
      <div class="badge text-bg-dark rounded-pill px-3 py-2 shadow-sm">
        Estudiante: <strong><?php echo htmlspecialchars($nombreCompleto); ?></strong> ·
        <strong><?php echo htmlspecialchars($gradoGrupo); ?></strong>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="card card-glass border-0 shadow-lg">
          <div class="card-body p-4">
            <h1 class="h3 fw-bold text-center mb-3 text-white shadow-sm bg-header p-3 rounded-4">
              Resultado
            </h1>

            <div class="alert <?php echo $resultado !== null || $opcion === 'salir' ? 'alert-success' : 'alert-warning'; ?> border-0 shadow-sm">
              <div class="fw-semibold text-center">
                <?php echo htmlspecialchars($mensaje); ?>
              </div>
            </div>

            <?php if ($resultado !== null): ?>
              <div class="text-center mt-3">
                <div class="expression text-white-50 mb-2">
                  <?php echo htmlspecialchars(formatearNumero($n1) . ' ' . $simbolo . ' ' . formatearNumero($n2)); ?>
                </div>
                <div class="display-6 fw-bold text-success">
                  = <?php echo htmlspecialchars(formatearNumero($resultado)); ?>
                </div>
              </div>
            <?php endif; ?>

            <div class="d-grid gap-2 mt-4">
              <?php if ($opcion === 'salir'): ?>
                <a href="menu.html" class="btn btn-primary btn-lg shadow">Volver al Menú</a>
              <?php else: ?>
                <a href="menu.html" class="btn btn-outline-light btn-lg">Realizar otra operación</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-4">
      <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1200&q=60"
           alt="Ilustración de programación" class="rounded-4 shadow-sm w-100"
           style="max-height: 140px; object-fit: cover;">
    </div>
  </main>
</body>
</html>
