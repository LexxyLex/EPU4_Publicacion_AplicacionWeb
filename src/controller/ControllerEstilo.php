<?php
class ControllerEstilo extends Controller
{
    private static ?ControllerEstilo $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryEstilo();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if ($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción");
        return true;
    }

    public function main(): void
    {
        $listEstilo = array();
        $errors = [];
        try {
            $listEstilo = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/estilo/MainEstiloView.php");
        return;
    }

    public function new(): void
    {
        $titleDlg = "Agregar información de estilo";
        $objEstilo = new Estilo();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objEstilo->setId(isset($_POST["id"]) ? (int) $_POST["id"] : 0);
                $objEstilo->setName($_POST["name"]);
                $objEstilo->setDescription($_POST["description"]);
                $this->save($objEstilo);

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
        require_once(__DIR__ . "/../../view/estilo/dataEstiloView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar información de estilo";
        $objEstilo = new Estilo();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objEstilo = $this->getRepository()->getById((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/estilo/dataEstiloView.php");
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
