<?php
class RepositoryCita extends Repository
{
    public function __construct()
    {
        $this->table = "cita";
    }

    protected function toObject($row): Cita
    {
        $obj = new Cita();
        $obj->setId($row["id"]);
        $obj->setCliente($row["cliente"]);
        $obj->setTatuador($row["tatuador"]);
        $obj->setTatuaje($row["tatuaje"]);
        $obj->setFecha($row["fecha"]);
        $obj->setEstado($row["estado"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "cliente" => $object->getCliente(),
            "tatuador" => $object->getTatuador(),
            "tatuaje" => $object->getTatuaje(),
            "fecha" => $object->getFecha(),
            "estado" => $object->getEstado()
        ];
    }
}
