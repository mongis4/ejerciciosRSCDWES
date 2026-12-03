<?php
    session_start();

    $establecidas = "";

    $idioma = $_SESSION['preferencias']['idioma'] ?? 'es';
    $perfil = $_SESSION['preferencias']['perfil'] ?? 'si';
    $zonahoraria = $_SESSION['preferencias']['zonahoraria'] ?? 'GMT-1';

    if(isset($_POST['submit'])){
        $establecidas = "Preferencia de usuario guardadas";

        $idioma = $_POST['idioma'] ?? 'es';
        $perfil = $_POST['perfil'] ?? 'no';
        $zonahoraria =$_POST['zonahoraria'] ?? 'GMT';

        $_SESSION['preferencias']['idioma'] = $idioma;
        $_SESSION['preferencias']['perfil'] = $perfil;
        $_SESSION['preferencias']['zonahoraria'] = $zonahoraria;
        
    } else {
        $establecidas = "";
    }

?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- CSS para usar Bootstrap -->
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
          integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh"
          crossorigin="anonymous">

    <!-- CSS Fontawesome -->
    <link rel="stylesheet"
          href="https://use.fontawesome.com/releases/v5.3.1/css/all.css"
          integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU"
          crossorigin="anonymous">
    <link rel="stylesheet" href="estilo.css">

    <title>Preferencias</title>
</head>
<body class="container-fluid">
<form name="enviar" method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" class="col g-3">
    <h1>Preferencias Usuario</h1>
  <div class="col-auto">
    <p style="color: red;"><?php echo $establecidas;?></p>
    <label for="idioma" class="visually-hidden">Idioma</label>
    <select name="idioma" class="form-select" aria-label="Default select example" id="idioma">
        <option value="es" <?= $idioma == 'es' ? 'selected' : '' ?>>Español</option>
        <option value="en" <?= $idioma == 'en' ? 'selected' : '' ?>>Inglés</option>
    </select>
  </div>
  <div class="col-auto">
    <label for="perfil" class="visually-hidden">Perfil público</label>
    <select name="perfil" class="form-select" aria-label="Default select example" id="perfil">
        <option value="si" <?= $perfil == 'si' ? 'selected' : '' ?>>Si</option>
        <option value="no" <?= $perfil == 'no' ? 'selected' : '' ?>>No</option>
    </select>
  </div>
  <div class="col-auto">
    <label for="zonahoraria">Zona horaria</label>
    <select name="zonahoraria" class="form-select" aria-label="Default select example" id="zonahoraria">
        <option value="GMT-1" <?= $zonahoraria == 'GMT-1' ? 'selected' : '' ?>>GMT-1</option>
        <option value="GMT-2" <?= $zonahoraria == 'GMT-2' ? 'selected' : '' ?>>GMT-2</option>
        <option value="GMT" <?= $zonahoraria == 'GMT' ? 'selected' : '' ?>>GMT</option>
        <option value="GMT+1" <?= $zonahoraria == 'GMT+1' ? 'selected' : '' ?>>GMT+1</option>
        <option value="GMT+2" <?= $zonahoraria == 'GMT+2' ? 'selected' : '' ?>>GMT+2</option>
    </select>
  </div>
  <div class="col-auto">
    <a href="mostrar.php">
    <button type="button" class="btn btn-secondary mb-3">Mostrar preferencias</button>
    </a>
    <button type="submit" name="submit" class="btn btn-primary mb-3">Establecer preferencias</button>
  </div>
</form>
</body>
</html>