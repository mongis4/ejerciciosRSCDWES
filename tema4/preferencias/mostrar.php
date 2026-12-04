<?php

session_start();

$mensaje = "";

if (isset($_POST['vaciar'])) {
  if (!empty($_SESSION['preferencias'])) {
    unset($_SESSION['preferencias']);   // borra las tres de golpe
    $mensaje = "Preferencias Borradas.";
  } else {
    $mensaje = "Debes fijar primero las preferencias.";
  }
}

$idioma = $_SESSION['preferencias']['idioma'] ?? 'No establecido';
$perfilpublico = $_SESSION['preferencias']['perfil'] ?? 'No establecido';
$zonahoraria = $_SESSION['preferencias']['zonahoraria'] ?? 'No establecido';
?>

<!doctype html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Preferencias</title>
  <link rel="stylesheet" href="estilomostrar.css">
</head>

<body>
  <div class="contenedor">
    <div class="titulo">👤⚙ Preferencias</div>
    <p style="color: red;"><?php echo $mensaje ?></p>

    <div class="dato">
      <strong>Idioma:</strong><?php echo htmlspecialchars($idioma); ?>
    </div>

    <div class="dato">
      <strong>Perfil Público:</strong><?php echo htmlspecialchars($perfilpublico); ?>
    </div>

    <div class="dato">
      <strong>Zona Horaria:</strong><?php echo htmlspecialchars($zonahoraria); ?>
    </div>

    <div class="botones">
      <a href="preferencias.php" class="establecer">Establecer</a>
      <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <button type="submit" name="vaciar" class="borrar">Borrar</button>
      </form>
    </div>
  </div>

</body>

</html>