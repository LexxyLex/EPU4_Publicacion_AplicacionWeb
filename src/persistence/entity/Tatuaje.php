<?php
class Tatuaje
{
    private int $id;
    private string $name;
    private string $description;
    private float $price;
    private string $estilo;

    public function __construct()
    {
        $this->id = 0;
        $this->name = "";
        $this->description = "";
        $this->price = 0;
        $this->estilo = "";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $value): void
    {
        $this->name = $value;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $value): void
    {
        $this->description = $value;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $value): void
    {
        $this->price = $value;
    }

    public function getEstilo(): string
    {
        return $this->estilo;
    }

    public function setEstilo(string $value): void
    {
        $this->estilo = $value;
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
