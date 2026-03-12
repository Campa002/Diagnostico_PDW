<?php
/*
 * php/admin_testimonios.php
 * Formulario para insertar testimonios en la BD
 * INSERT INTO testimonios (nombre_fuente, texto_testimonio) VALUES (?, ?)
 * Solo para uso del equipo administrador
 */

require_once '../includes/db_conexion.php';

$mensaje = '';
$tipo    = '';

// ── Procesar POST ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = trim($_POST['nombre_fuente']    ?? '');
    $texto  = trim($_POST['texto_testimonio'] ?? '');

    if (empty($nombre) || empty($texto)) {
        $mensaje = 'Completá todos los campos antes de guardar.';
        $tipo    = 'error';
    } else {

        // ── INSERT con prepared statement ─────────────
        // Evita inyección SQL vinculando los parámetros
        $stmt = mysqli_prepare(
            $conexion,
            "INSERT INTO testimonios (nombre_fuente, texto_testimonio) VALUES (?, ?)"
        );

        // "ss" = dos parámetros de tipo string
        mysqli_stmt_bind_param($stmt, 'ss', $nombre, $texto);

        if (mysqli_stmt_execute($stmt)) {
            $mensaje = '✓ Testimonio guardado correctamente en la base de datos.';
            $tipo    = 'exito';
        } else {
            $mensaje = 'Error al guardar: ' . mysqli_stmt_error($stmt);
            $tipo    = 'error';
        }

        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin — Agregar Testimonio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900&family=Source+Serif+4:opsz,wght@8..60,400&family=Courier+Prime&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/estilos.css"/>
  <link rel="shortcut icon" href="../img/logo.jpg" type="image/x-icon">

  <style>
    .admin-wrap  { max-width:640px; margin:100px auto 4rem; padding:0 2rem; }
    .admin-badge {
      display:inline-block; background:var(--rojo);
      color:#fff; font-family:'Courier Prime',monospace;
      font-size:0.65rem; letter-spacing:0.2em;
      text-transform:uppercase; padding:0.3rem 0.8rem; margin-bottom:1.5rem;
    }
    .alerta { padding:1rem 1.5rem; margin-bottom:2rem; font-family:'Courier Prime',monospace; font-size:0.85rem; }
    .alerta.exito { background:rgba(0,100,0,0.2); border:1px solid #2d7a2d; color:#7ddc7d; }
    .alerta.error { background:rgba(139,26,26,0.2); border:1px solid var(--rojo); color:#f08080; }
    .link { font-family:'Courier Prime',monospace; font-size:0.75rem; letter-spacing:0.15em; color:var(--dorado); text-decoration:none; margin-top:1.5rem; display:inline-block; }
    .link:hover { text-decoration:underline; }
  </style>
</head>
<body>

  <?php require_once '../includes/navbar.php'; ?>

  <div class="admin-wrap">

    <span class="admin-badge">Panel de Administración</span>
    <h1 class="sec-titulo">Agregar Testimonio</h1>
    <div class="divisor"></div>

    <?php if (!empty($mensaje)) : ?>
      <div class="alerta <?= $tipo ?>">
        <?= htmlspecialchars($mensaje) ?>
      </div>
    <?php endif; ?>

    <!-- Formulario POST — action apunta a sí mismo -->
    <form method="POST" action="admin_testimonios.php">

      <div class="form-grupo">
        <label for="nombre_fuente">Fuente / Nombre</label>
        <input
          type="text"
          id="nombre_fuente"
          name="nombre_fuente"
          placeholder="Ej. Testimonio de María G., sobreviviente"
          value="<?= htmlspecialchars($_POST['nombre_fuente'] ?? '') ?>"
        />
      </div>

      <div class="form-grupo">
        <label for="texto_testimonio">Texto del Testimonio</label>
        <textarea
          id="texto_testimonio"
          name="texto_testimonio"
          rows="6"
          placeholder="Escribí aquí el fragmento del testimonio..."
        ><?= htmlspecialchars($_POST['texto_testimonio'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="btn">Guardar en Base de Datos</button>

    </form>

    <a href="testimonios.php" class="link">→ Ver todos los testimonios</a>
    <a href="../index.html" class="link" style="margin-left:2rem;">← Volver al inicio</a>

  </div>

</body>
</html>