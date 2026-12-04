<?php
class Persona{
    public static $id=1;
    private $nombre;
    private $perfil;
    public function __construct(){
        $this->perfil="Público";
        self::$id++;
    }

    public function setNombre($nombre){
        $this->nombre= $nombre;
    }

    public function getNombre(){
        return $this->nombre;
    }

    public function getPerfil(){
        return $this->perfil;
    }
}

//creamos persona1 que tiene inicializado su atributo $perfil a Público.
$persona1=new Persona();
$persona2=new Persona();
// Podemos comprobarlo
var_dump($persona1);
$persona1->setNombre("Pedro");
echo '<br>' . $persona1->getNombre() . ' ' . $persona1->getPerfil() . '<br>';
var_dump($persona2);
?>