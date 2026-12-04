<?php
class RepositoryTatuador extends Repository
{
    public function __construct()
    {
        $this->table = "tatuador";
    }

    protected function toObject($row): Tatuador
    {
        $obj = new Tatuador();
        $obj->setId($row["id"]);
        $obj->setName($row["name"]);
        $obj->setSpecialty($row["specialty"]);
        $obj->setPhone($row["phone"]);
        $obj->setExperience((int) $row["experience"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "specialty" => $object->getSpecialty(),
            "phone" => $object->getPhone(),
            "experience" => $object->getExperience()
        ];
    }
}
