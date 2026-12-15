<?php

class Libro
{
    private int $ISBN;
    private string $titulo;
    private string $autor;
    private int $numeroPaginas;
    private string $genero;

    public function __construct(
        int $ISBN,
        string $titulo,
        string $autor,
        int $numeroPaginas,
        string $genero
    ) {
        $this->ISBN = $ISBN;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->numeroPaginas = $numeroPaginas;
        $this->genero = $genero;
    }

    public function getISBN(): int
    {
        return $this->ISBN;
    }
    public function getTitulo(): string
    {
        return $this->titulo;
    }
    public function getAutor(): string
    {
        return $this->autor;
    }
    public function getNumeroPaginas(): int
    {
        return $this->numeroPaginas;
    }
    public function getGenero(): string
    {
        return $this->genero;
    }

    public function setISBN(int $ISBN): void
    {
        $this->ISBN = $ISBN;
    }
    public function setTitulo(string $titulo): void
    {
        $this->titulo = $titulo;
    }
    public function setAutor(string $autor): void
    {
        $this->autor = $autor;
    }
    public function setNumeroPaginas(int $numeroPaginas): void
    {
        $this->numeroPaginas = $numeroPaginas;
    }
    public function setGenero(string $genero): void
    {
        $this->genero = $genero;
    }

    public function __destruct() {}
}

$libro = new Libro(1, "1", "1", 11111, "1");

$libro->setTitulo("2");
$libro->setAutor("2");
$libro->setNumeroPaginas(2222);
$libro->setGenero("2");
$libro->setISBN(2);

echo $libro->getISBN() . " | " . $libro->getTitulo() . " | " . $libro->getAutor()
    . " | " . $libro->getNumeroPaginas() . " | " . $libro->getGenero();