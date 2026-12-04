<?php 
class Producto {
    private $codigo;
    public $nombre;
    public $pvp;

    public function muestra() {
    echo "<p>" . $this->codigo . "</p>";
    }

    public function setCodigo($elcodigo){
        $this->codigo = $elcodigo;
    }

    public function getCodigo(){
        return $this->codigo;
    }
}
?>