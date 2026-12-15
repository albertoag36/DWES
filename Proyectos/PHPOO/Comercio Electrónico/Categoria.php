<?php

class Categoria
{
    public function __construct(
        private int $id,
        private string $nombre,
        private string $descripcion = ""
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function __toString(): string
    {
        return $this->nombre;
    }
}
