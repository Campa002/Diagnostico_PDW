<?php
/*
 * php/linea_tiempo.php
 * Consulta la tabla "eventos" y muestra la línea de tiempo
 * SELECT * FROM eventos ORDER BY id ASC
 */

// Como este archivo está en /php/, la ruta a includes sube un nivel
require_once '../includes/db_conexion.php';

// ── SELECT ────────────────────────────────────────────
$sql       = "SELECT id, fecha, titulo, descripcion, imagen_url FROM eventos ORDER BY id ASC";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    die('<p style="color:red;">Error: ' . mysqli_error($conexion) . '</p>');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Línea de Tiempo — Voces de la Memoria</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900&family=Source+Serif+4:opsz,wght@8..60,400&family=Courier+Prime&display=swap" rel="stylesheet">
  <!-- CSS sube un nivel desde /php/ -->
  <link rel="stylesheet" href="../css/estilos.css"/>
  <link rel="shortcut icon" href="../img/logo.jpg" type="image/x-icon">

</head>
<body>

  <?php require_once '../includes/navbar.php'; ?>

  <section id="linea-de-tiempo" style="padding-top:5rem;">
    <div class="container">

      <span class="sec-label">Historia · 1976—1983</span>
      <h2 class="sec-titulo">Línea de Tiempo</h2>
      <div class="divisor"></div>
      <p class="sec-intro">
        Principales hechos del período dictatorial en Argentina (1976–1983).
        Datos cargados desde la base de datos MySQL.
      </p>

      <div class="timeline">

        <?php
        $contador = 0;
        // ── Recorrer resultados ───────────────────────
        while ($fila = mysqli_fetch_assoc($resultado)) :
            $delay = $contador * 0.08;
        ?>

          <div class="timeline-item" style="transition-delay:<?= $delay ?>s">
            <div class="timeline-dot"></div>
            <p class="timeline-anio"><?= htmlspecialchars($fila['fecha']) ?></p>
            <h3 class="timeline-titulo"><?= htmlspecialchars($fila['titulo']) ?></h3>
            <p class="timeline-desc"><?= htmlspecialchars($fila['descripcion']) ?></p>

            <?php if (!empty($fila['imagen_url'])) : ?>
              <img
                src="../img/<?= htmlspecialchars($fila['imagen_url']) ?>"
                alt="<?= htmlspecialchars($fila['titulo']) ?>"
                style="max-width:100%;margin-top:1rem;border:1px solid rgba(255,255,255,0.1);">
            <?php endif; ?>
          </div>

        <?php
            $contador++;
        endwhile;
        ?>

        <?php if ($contador === 0) : ?>
          <p style="color:var(--gris-claro);">No hay eventos cargados todavía.</p>
        <?php endif; ?>

      </div><!-- .timeline -->

      <a href="../index.html" class="btn" style="display:inline-block;margin-top:3rem;">← Volver al inicio</a>

    </div>
  </section>

  <div class="toast" id="toast"></div>
  <script src="../js/script.js"></script>

</body>
</html>

<?php mysqli_close($conexion); ?>