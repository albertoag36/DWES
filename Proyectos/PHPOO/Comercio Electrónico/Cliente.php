<?php

require_once "Direccion.php";

class Cliente
{
    private string $passwordHash;

    public function __construct(
        private int $id,
        private string $nombre,
        private string $email,
        string $password,
        private ?Direccion $direccion = null
    ) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("El email no es válido.");
        }
        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDireccion(): ?Direccion
    {
        return $this->direccion;
    }

    public function setDireccion(Direccion $direccion): void
    {
        $this->direccion = $direccion;
    }

    public function verificarPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }
}
