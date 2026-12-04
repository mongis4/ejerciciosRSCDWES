<?php
    require_once('Producto.php');
    
    $p = new Producto();

    $p->setCodigo('P003');
    $p->nombre = 'Agua';
?>

<!doctype html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Prueba</title>
</head>

<body>
  <p><?php echo 'Producto: ' . $p->nombre . '<br>' . 'Codigo: ' . $p->getCodigo()?></p>

</body>

</html>