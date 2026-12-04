<?php
class ControllerTatuador extends Controller
{
    private static ?ControllerTatuador $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryTatuador();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if ($object->getSpecialty() === "") throw new Exception("Se debe proporcionar la especialidad");
        if ($object->getPhone() === "") throw new Exception("Se debe proporcionar un teléfono");
        if ($object->getExperience() < 0) throw new Exception("Los años de experiencia no pueden ser negativos");
        return true;
    }

    public function main(): void
    {
        $listTatuador = array();
        $errors = [];
        try {
            $listTatuador = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/tatuador/MainTatuadorView.php");
        return;
    }

    public function new(): void
    {
        $titleDlg = "Agregar información de tatuador";
        $objTatuador = new Tatuador();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objTatuador->setId(isset($_POST["id"]) ? (int) $_POST["id"] : 0);
                $objTatuador->setName($_POST["name"]);
                $objTatuador->setSpecialty($_POST["specialty"]);
                $objTatuador->setPhone($_POST["phone"]);
                $objTatuador->setExperience((int) $_POST["experience"]);
                $this->save($objTatuador);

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
        require_once(__DIR__ . "/../../view/tatuador/dataTatuadorView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar información de tatuador";
        $objTatuador = new Tatuador();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objTatuador = $this->getRepository()->getById((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/tatuador/dataTatuadorView.php");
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
