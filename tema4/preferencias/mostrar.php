<?php 

    session_start();

    $borradas = false;

    if(isset($_POST['vaciar']) && $_SESSION['preferencias']){
        unset($_SESSION['preferencias']['idioma']);
        unset($_SESSION['preferencias']['perfil']);
        unset($_SESSION['preferencias']['zonahoraria']);
        $idioma = "No establecido";
        $perfilpublico = "No establecido";
        $zonahoraria = "No establecido";
        $borradas = true;
    }else {
        $idioma = $_SESSION['preferencias']['idioma'] ?? 'No establecido';
        $perfilpublico = $_SESSION['preferencias']['perfil'] ?? 'No establecido';
        $zonahoraria = $_SESSION['preferencias']['zonahoraria'] ?? 'No establecido';
    }
    
?>

<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Preferencias</title>
    <link rel="stylesheet" href="estilomostrar.css">
    <style>
      
    </style>
  </head>

  <body>
    <div class="contenedor">
      <div class="titulo">👤⚙ Preferencias</div>
      <p style="color: red;"><?php
      
      if(isset($_POST['vaciar']) && !$_SESSION['preferencias'] && !$borradas){
            echo "Debes fijar primero las preferencias.";
      };
    if($borradas){
        echo "Preferencias borradas";
    }
      ?></p>

      <div class="dato">
        <strong>Idioma:</strong><?php echo $idioma?>
      </div>

      <div class="dato">
        <strong>Perfil Público:</strong><?php echo $perfilpublico ?>
      </div>

      <div class="dato">
        <strong>Zona Horaria:</strong><?php echo $zonahoraria ?>
      </div>

      <div class="botones">
        <a href="preferencias.php">
        <button class="establecer" onclick="">Establecer</button>
        </a>
        <form class="form-inline"
              name="vaciar"
              method="POST"
              action="<?php echo $_SERVER['PHP_SELF']; ?>">

            <input type="submit"
                   value="Borrar"
                   class="btn btn-danger"
                   name="vaciar">
        </form>
      </div>
    </div>

  </body>
</html>