<?php
class ControllerTatuaje extends Controller
{
    private static ?ControllerTatuaje $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryTatuaje();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if ($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción");
        if ($object->getPrice() <= 0) throw new Exception("Se debe proporcionar un precio mayor a 0");
        if ($object->getEstilo() === "") throw new Exception("Se debe proporcionar el estilo");
        return true;
    }

    public function main(): void
    {
        $listTatuaje = array();
        $errors = [];
        try {
            $listTatuaje = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/tatuaje/MainTatuajeView.php");
        return;
    }

    public function new(): void
    {
        $titleDlg = "Agregar información de tatuaje";
        $objTatuaje = new Tatuaje();
        $errors = [];
        $listEstilo = array();

        try {
            $repositoryEstilo = new RepositoryEstilo();
            $listEstilo = $repositoryEstilo->getAll();
            if (!empty($_POST)) {
                $objTatuaje->setId(isset($_POST["id"]) ? (int) $_POST["id"] : 0);
                $objTatuaje->setName($_POST["name"]);
                $objTatuaje->setDescription($_POST["description"]);
                $objTatuaje->setPrice((float) $_POST["price"]);
                $objTatuaje->setEstilo($_POST["estilo"]);
                $this->save($objTatuaje);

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
        require_once(__DIR__ . "/../../view/tatuaje/dataTatuajeView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar información de tatuaje";
        $objTatuaje = new Tatuaje();
        $errors = [];
        $listEstilo = array();

        try {
            $repositoryEstilo = new RepositoryEstilo();
            $listEstilo = $repositoryEstilo->getAll();
            if (!empty($_POST)) {
                $objTatuaje = $this->getRepository()->getById((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/tatuaje/dataTatuajeView.php");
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
