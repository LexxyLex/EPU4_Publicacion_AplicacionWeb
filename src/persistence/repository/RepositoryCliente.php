<?php
class RepositoryCliente extends Repository
{
    public function __construct()
    {
        $this->table = "cliente";
    }

    protected function toObject($row): Cliente
    {
        $obj = new Cliente();
        $obj->setId($row["id"]);
        $obj->setName($row["name"]);
        $obj->setEmail($row["email"]);
        $obj->setPhone($row["phone"]);
        $obj->setBirthdate($row["birthdate"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "email" => $object->getEmail(),
            "phone" => $object->getPhone(),
            "birthdate" => $object->getBirthdate()
        ];
    }
}
