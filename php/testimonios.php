<?php
/*
 * php/testimonios.php
 * Página pública — muestra todos los testimonios
 * SELECT * FROM testimonios ORDER BY fecha_carga DESC
 */

require_once '../includes/db_conexion.php';

$sql       = "SELECT id, nombre_fuente, texto_testimonio, fecha_carga FROM testimonios ORDER BY fecha_carga DESC";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    die('<p style="color:red;">Error: ' . mysqli_error($conexion) . '</p>');
}

$total = mysqli_num_rows($resultado);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Testimonios — Voces de la Memoria</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900&family=Source+Serif+4:opsz,wght@8..60,400&family=Courier+Prime&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/estilos.css"/>
  <link rel="shortcut icon" href="../img/logo.jpg" type="image/x-icon">
</head>
<body>

  <?php require_once '../includes/navbar.php'; ?>

  <section id="testimonios" style="padding-top:5rem;">
    <div class="container">

      <span class="sec-label">Voces · Memoria Viva</span>
      <h2 class="sec-titulo">Testimonios</h2>
      <div class="divisor"></div>

      <p style="color:var(--gris-claro);margin-bottom:3rem;font-family:'Courier Prime',monospace;font-size:0.85rem;">
        <?= $total ?> testimonio<?= $total !== 1 ? 's' : '' ?> cargado<?= $total !== 1 ? 's' : '' ?> en la base de datos.
      </p>

      <div class="testimonios-grid">

        <?php if ($total > 0) : ?>
          <?php while ($fila = mysqli_fetch_assoc($resultado)) : ?>

            <div class="testimonio-card">
              <p class="testimonio-texto">
                <?= nl2br(htmlspecialchars($fila['texto_testimonio'])) ?>
              </p>
              <p class="testimonio-fuente">
                <?= htmlspecialchars($fila['nombre_fuente']) ?>
              </p>
              <p style="font-family:'Courier Prime',monospace;font-size:0.6rem;color:var(--gris);margin-top:0.5rem;">
                Cargado el <?= date('d/m/Y', strtotime($fila['fecha_carga'])) ?>
              </p>
            </div>

          <?php endwhile; ?>
        <?php else : ?>
          <p style="color:var(--gris-claro);grid-column:1/-1;">
            Todavía no hay testimonios.
            <a href="admin_testimonios.php" style="color:var(--dorado);">Agregar el primero →</a>
          </p>
        <?php endif; ?>

      </div><!-- .testimonios-grid -->

      <div style="margin-top:3rem;display:flex;gap:2rem;flex-wrap:wrap;">
        <a href="admin_testimonios.php" class="btn">+ Agregar testimonio</a>
        <a href="../index.html" class="btn">← Volver al inicio</a>
      </div>

    </div>
  </section>

  <div class="toast" id="toast"></div>
  <script src="../js/script.js"></script>

</body>
</html>

<?php mysqli_close($conexion); ?>