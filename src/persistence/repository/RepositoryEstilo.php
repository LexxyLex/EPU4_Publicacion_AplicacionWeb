<?php
class RepositoryEstilo extends Repository
{
    public function __construct()
    {
        $this->table = "estilo";
    }

    protected function toObject($row): Estilo
    {
        $obj = new Estilo();
        $obj->setId($row["id"]);
        $obj->setName($row["name"]);
        $obj->setDescription($row["description"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "description" => $object->getDescription()
        ];
    }
}
