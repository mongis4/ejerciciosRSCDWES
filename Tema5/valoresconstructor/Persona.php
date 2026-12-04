<?php
class Persona{
    public static $id;
    private $nombre;
    private $perfil;
    public function __construct($n, $p){
        $this->nombre=$n;
        $this->perfil=$p;
    }
}

// Creamos un objeto de la clase Persona e inicializamos sus atributos;
// Fíjate que ya NO podremos usar: $persona1=new Persona(); ya que el constructor espera dos

$persona1=new Persona("Juan", "Privado");
$persona2=new Persona("Marta", "Público");
//Podemos comprobarlo
var_dump($persona1);
echo '<br>';
var_dump($persona2);
?>