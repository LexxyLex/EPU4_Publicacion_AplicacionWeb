<?php
class ControllerCita extends Controller
{
    private static ?ControllerCita $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryCita();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getCliente() === "") throw new Exception("Se debe seleccionar un cliente");
        if ($object->getTatuador() === "") throw new Exception("Se debe seleccionar un tatuador");
        if ($object->getTatuaje() === "") throw new Exception("Se debe seleccionar un diseño");
        if ($object->getFecha() === "") throw new Exception("Se debe proporcionar la fecha y hora");
        if ($object->getEstado() === "") throw new Exception("Se debe proporcionar el estado");
        if (!in_array($object->getEstado(), ["Pendiente", "Confirmada", "Realizada", "Cancelada"])) throw new Exception("El estado no es valido");
        return true;
    }

    public function main(): void
    {
        $listCita = array();
        $errors = [];
        try {
            $listCita = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/cita/MainCitaView.php");
        return;
    }

    public function new(): void
    {
        $titleDlg = "Agregar información de cita";
        $objCita = new Cita();
        $errors = [];
        $listCliente = array();
        $listTatuador = array();
        $listTatuaje = array();
        $listEstado = ["Pendiente", "Confirmada", "Realizada", "Cancelada"];

        try {
            $repositoryCliente = new RepositoryCliente();
            $listCliente = $repositoryCliente->getAll();
            $repositoryTatuador = new RepositoryTatuador();
            $listTatuador = $repositoryTatuador->getAll();
            $repositoryTatuaje = new RepositoryTatuaje();
            $listTatuaje = $repositoryTatuaje->getAll();
            if (!empty($_POST)) {
                $objCita->setId(isset($_POST["id"]) ? (int) $_POST["id"] : 0);
                $objCita->setCliente($_POST["cliente"]);
                $objCita->setTatuador($_POST["tatuador"]);
                $objCita->setTatuaje($_POST["tatuaje"]);
                $objCita->setFecha(str_replace("T", " ", $_POST["fecha"]));
                $objCita->setEstado($_POST["estado"]);
                $this->save($objCita);

                if (!headers_sent()) {
                    header("Location: ./main");
                } else {
                    echo "<script>window.location.href='./main';</script>";
                }
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/cita/dataCitaView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar información de cita";
        $objCita = new Cita();
        $errors = [];
        $listCliente = array();
        $listTatuador = array();
        $listTatuaje = array();
        $listEstado = ["Pendiente", "Confirmada", "Realizada", "Cancelada"];

        try {
            $repositoryCliente = new RepositoryCliente();
            $listCliente = $repositoryCliente->getAll();
            $repositoryTatuador = new RepositoryTatuador();
            $listTatuador = $repositoryTatuador->getAll();
            $repositoryTatuaje = new RepositoryTatuaje();
            $listTatuaje = $repositoryTatuaje->getAll();
            if (!empty($_POST)) {
                $objCita = $this->getRepository()->getById((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/cita/dataCitaView.php");
    }

    public function delete(): void
    {
        $errors = [];
        try {
            if (!empty($_POST)) {
                $this->remove((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }

        if (!headers_sent()) {
            header("Location: ./main");
        } else {
            echo "<script>window.location.href='./main';</script>";
        }
        exit;
    }
}
