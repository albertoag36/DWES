<?php

class Direccion
{
    public function __construct(
        private string $calle,
        private string $ciudad,
        private string $codigoPostal,
        private string $provincia,
        private string $pais = "España"
    ) {
    }

    public function getCalle(): string
    {
        return $this->calle;
    }

    public function getCiudad(): string
    {
        return $this->ciudad;
    }

    public function getCodigoPostal(): string
    {
        return $this->codigoPostal;
    }

    public function getProvincia(): string
    {
        return $this->provincia;
    }

    public function getPais(): string
    {
        return $this->pais;
    }

    public function __toString(): string
    {
        return "{$this->calle}, {$this->codigoPostal} {$this->ciudad} ({$this->provincia}), {$this->pais}";
    }
}
