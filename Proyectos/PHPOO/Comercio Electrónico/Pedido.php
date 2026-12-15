<?php

require_once "Cliente.php";
require_once "Carrito.php";
require_once "Pago.php";

class Pedido
{
    public const PENDIENTE = "pendiente";
    public const PAGADO = "pagado";
    public const ENVIADO = "enviado";
    public const ENTREGADO = "entregado";
    public const CANCELADO = "cancelado";

    private string $estado = self::PENDIENTE;
    private DateTime $fecha;
    private ?Pago $pago = null;
    /** @var array<int, array{nombre: string, precio: float, cantidad: int}> */
    private array $lineas = [];
    private float $total;

    public function __construct(
        private int $id,
        private Cliente $cliente,
        Carrito $carrito
    ) {
        if ($carrito->estaVacio()) {
            throw new RuntimeException("No se puede crear un pedido con el carrito vacío.");
        }
        if ($cliente->getDireccion() === null) {
            throw new RuntimeException("El cliente necesita una dirección de envío.");
        }

        $this->fecha = new DateTime();

        // Se guarda una copia del precio en el momento de la compra
        // y se descuenta el stock de cada producto.
        foreach ($carrito->getItems() as $item) {
            $producto = $item->getProducto();
            $producto->reducirStock($item->getCantidad());
            $this->lineas[] = [
                "nombre" => $producto->getNombre(),
                "precio" => $producto->getPrecio(),
                "cantidad" => $item->getCantidad(),
            ];
        }
        $this->total = $carrito->getTotal();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCliente(): Cliente
    {
        return $this->cliente;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function getFecha(): DateTime
    {
        return $this->fecha;
    }

    public function getLineas(): array
    {
        return $this->lineas;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function pagar(string $metodo): void
    {
        if ($this->estado !== self::PENDIENTE) {
            throw new RuntimeException("Este pedido no está pendiente de pago.");
        }
        $pago = new Pago($metodo, $this->total);
        if ($pago->procesar()) {
            $this->pago = $pago;
            $this->estado = self::PAGADO;
        }
    }

    public function enviar(): void
    {
        if ($this->estado !== self::PAGADO) {
            throw new RuntimeException("Solo se pueden enviar pedidos pagados.");
        }
        $this->estado = self::ENVIADO;
    }

    public function entregar(): void
    {
        if ($this->estado !== self::ENVIADO) {
            throw new RuntimeException("Solo se pueden entregar pedidos enviados.");
        }
        $this->estado = self::ENTREGADO;
    }

    public function cancelar(): void
    {
        if (in_array($this->estado, [self::ENVIADO, self::ENTREGADO], true)) {
            throw new RuntimeException("No se puede cancelar un pedido ya enviado.");
        }
        $this->estado = self::CANCELADO;
    }
}
