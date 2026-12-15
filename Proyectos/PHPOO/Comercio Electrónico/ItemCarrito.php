<?php

require_once "Producto.php";

class ItemCarrito
{
    public function __construct(
        private Producto $producto,
        private int $cantidad
    ) {
        if ($cantidad < 1) {
            throw new InvalidArgumentException("La cantidad debe ser al menos 1.");
        }
    }

    public function getProducto(): Producto
    {
        return $this->producto;
    }

    public function getCantidad(): int
    {
        return $this->cantidad;
    }

    public function setCantidad(int $cantidad): void
    {
        if ($cantidad < 1) {
            throw new InvalidArgumentException("La cantidad debe ser al menos 1.");
        }
        $this->cantidad = $cantidad;
    }

    public function getSubtotal(): float
    {
        return $this->producto->getPrecio() * $this->cantidad;
    }
}
