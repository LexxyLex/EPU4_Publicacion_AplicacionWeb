<?php
abstract class Controller
{
    protected ?Repository $repository;

    public function getRepository(): Repository
    {
        return $this->repository;
    }

    protected abstract function validate(object $object): bool;

    public function save($object): bool
    {
        try {
            if ($this->validate($object)) {
                $guardado = $this->repository->save($object);
                SimpleLogger::getInstance()->info("Se ha guardado un registro", ["clase" => get_class($this), "id" => $object->getId()]);
                return $guardado;
            }
            return false;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar la funcion save", ["error" => $ex->getMessage(), "clase" => get_class($this)]);
            throw $ex;
        }
    }

    public function remove(int $id): bool
    {
        try {
            $eliminado = $this->repository->delete($id);
            SimpleLogger::getInstance()->info("Se ha eliminado un registro", ["clase" => get_class($this), "id" => $id]);
            return $eliminado;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar la funcion remove", ["error" => $ex->getMessage(), "clase" => get_class($this)]);
            throw $ex;
        }
    }
}