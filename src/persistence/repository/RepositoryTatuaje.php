<?php
class RepositoryTatuaje extends Repository
{
    public function __construct()
    {
        $this->table = "tatuaje";
    }

    protected function toObject($row): Tatuaje
    {
        $obj = new Tatuaje();
        $obj->setId($row["id"]);
        $obj->setName($row["name"]);
        $obj->setDescription($row["description"]);
        $obj->setPrice((float) $row["price"]);
        $obj->setEstilo($row["estilo"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "description" => $object->getDescription(),
            "price" => $object->getPrice(),
            "estilo" => $object->getEstilo()
        ];
    }
}
