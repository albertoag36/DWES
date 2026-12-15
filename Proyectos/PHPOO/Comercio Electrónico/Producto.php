<?php

require_once "Categoria.php";

class Producto
{
    public function __construct(
        private int $id,
        private string $nombre,
        private string $descripcion,
        private float $precio,
        private int $stock,
        private Categoria $categoria
    ) {
        if ($precio < 0) {
            throw new InvalidArgumentException("El precio no puede ser negativo.");
        }
        if ($stock < 0) {
            throw new InvalidArgumentException("El stock no puede ser negativo.");
        }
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

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function setPrecio(float $precio): void
    {
        if ($precio < 0) {
            throw new InvalidArgumentException("El precio no puede ser negativo.");
        }
        $this->precio = $precio;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function getCategoria(): Categoria
    {
        return $this->categoria;
    }

    public function hayStock(int $cantidad = 1): bool
    {
        return $this->stock >= $cantidad;
    }

    public function reducirStock(int $cantidad): void
    {
        if (!$this->hayStock($cantidad)) {
            throw new RuntimeException("Stock insuficiente de '{$this->nombre}'.");
        }
        $this->stock -= $cantidad;
    }

    public function aumentarStock(int $cantidad): void
    {
        $this->stock += $cantidad;
    }
}
