<?php
class Tatuador
{
    private int $id;
    private string $name;
    private string $specialty;
    private string $phone;
    private int $experience;

    public function __construct()
    {
        $this->id = 0;
        $this->name = "";
        $this->specialty = "";
        $this->phone = "";
        $this->experience = 0;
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

    public function getSpecialty(): string
    {
        return $this->specialty;
    }

    public function setSpecialty(string $value): void
    {
        $this->specialty = $value;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function setPhone(string $value): void
    {
        $this->phone = $value;
    }

    public function getExperience(): int
    {
        return $this->experience;
    }

    public function setExperience(int $value): void
    {
        $this->experience = $value;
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
