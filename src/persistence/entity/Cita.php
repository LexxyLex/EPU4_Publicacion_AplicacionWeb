<?php
class Cita
{
    private int $id;
    private string $cliente;
    private string $tatuador;
    private string $tatuaje;
    private string $fecha;
    private string $estado;

    public function __construct()
    {
        $this->id = 0;
        $this->cliente = "";
        $this->tatuador = "";
        $this->tatuaje = "";
        $this->fecha = "";
        $this->estado = "";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function getCliente(): string
    {
        return $this->cliente;
    }

    public function setCliente(string $value): void
    {
        $this->cliente = $value;
    }

    public function getTatuador(): string
    {
        return $this->tatuador;
    }

    public function setTatuador(string $value): void
    {
        $this->tatuador = $value;
    }

    public function getTatuaje(): string
    {
        return $this->tatuaje;
    }

    public function setTatuaje(string $value): void
    {
        $this->tatuaje = $value;
    }

    public function getFecha(): string
    {
        return $this->fecha;
    }

    public function setFecha(string $value): void
    {
        $this->fecha = $value;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function setEstado(string $value): void
    {
        $this->estado = $value;
    }

    public function toString(): string
    {
        return "[{$this->id}] {$this->name}";
    }

    public function __toString(): string
    {
        return $this->toString();
    }
}
