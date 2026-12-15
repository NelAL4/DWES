<?php

class Libro {
    public $titulo;
    public $autor;

    public function __construct($titulo, $autor) {
        $this->titulo = $titulo;
        $this->autor = $autor;
    }
    public function mostrar() {
        echo "Libro: {$this->titulo}<br>Autor: {$this->autor}<br>";
    }
    public function __destruct() {
        echo "<br>Eliminado el objteo '{$this->titulo}'";
    }
}
?>