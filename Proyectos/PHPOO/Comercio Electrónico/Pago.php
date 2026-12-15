<?php

class Pago
{
    public const TARJETA = "tarjeta";
    public const PAYPAL = "paypal";
    public const TRANSFERENCIA = "transferencia";

    private DateTime $fecha;
    private bool $realizado = false;

    public function __construct(
        private string $metodo,
        private float $importe
    ) {
        $metodosValidos = [self::TARJETA, self::PAYPAL, self::TRANSFERENCIA];
        if (!in_array($metodo, $metodosValidos, true)) {
            throw new InvalidArgumentException("Método de pago no válido.");
        }
        $this->fecha = new DateTime();
    }

    public function getMetodo(): string
    {
        return $this->metodo;
    }

    public function getImporte(): float
    {
        return $this->importe;
    }

    public function getFecha(): DateTime
    {
        return $this->fecha;
    }

    public function estaRealizado(): bool
    {
        return $this->realizado;
    }

    // Simulación: en un sitio real aquí se llamaría a la pasarela de pago.
    public function procesar(): bool
    {
        $this->realizado = true;
        $this->fecha = new DateTime();
        return $this->realizado;
    }
}
