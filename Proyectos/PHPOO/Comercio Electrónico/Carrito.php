<?php

require_once "ItemCarrito.php";

class Carrito
{
    /** @var ItemCarrito[] indexados por id de producto */
    private array $items = [];

    public function agregar(Producto $producto, int $cantidad = 1): void
    {
        $id = $producto->getId();
        $nueva = $cantidad + (isset($this->items[$id]) ? $this->items[$id]->getCantidad() : 0);

        if (!$producto->hayStock($nueva)) {
            throw new RuntimeException("No hay stock suficiente de '{$producto->getNombre()}'.");
        }

        if (isset($this->items[$id])) {
            $this->items[$id]->setCantidad($nueva);
        } else {
            $this->items[$id] = new ItemCarrito($producto, $cantidad);
        }
    }

    public function quitar(int $idProducto): void
    {
        unset($this->items[$idProducto]);
    }

    public function vaciar(): void
    {
        $this->items = [];
    }

    /** @return ItemCarrito[] */
    public function getItems(): array
    {
        return $this->items;
    }

    public function estaVacio(): bool
    {
        return count($this->items) === 0;
    }

    public function getTotal(): float
    {
        $total = 0.0;
        foreach ($this->items as $item) {
            $total += $item->getSubtotal();
        }
        return $total;
    }
}
