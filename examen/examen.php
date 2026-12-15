<?php

class Libro {

    private string $titulo;
    private string $autor;

    public function __construct($titulo, $autor) {
        $this->setTitulo($titulo);
        $this->setAutor($autor);
    }

    public function getTitulo(): string {
        return $this->titulo;
    }
    public function getAutor(): string {
        return $this->autor;
    }

    public function setTitulo(string $titulo): void {
        $this->titulo = $titulo;
    }
    public function setAutor(string $autor): void {
        $this->autor = $autor;
    }

    public function mostrar(): void {
        echo "Tíluto: {$this->titulo}<br>Autor: {$this->autor}<br>";
    }


    public function __destruct() {
        echo "<br>Eliminado el libro: '{$this->titulo}'";
    }
}
?>