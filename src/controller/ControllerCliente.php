<?php
class ControllerCliente extends Controller
{
    private static ?ControllerCliente $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryCliente();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if ($object->getEmail() === "") throw new Exception("Se debe proporcionar un correo electrónico");
        if ($object->getPhone() === "") throw new Exception("Se debe proporcionar un teléfono");
        if ($object->getBirthdate() === "") throw new Exception("Se debe proporcionar la fecha de nacimiento");
        $nacimiento = DateTime::createFromFormat("Y-m-d", $object->getBirthdate());
        if ($nacimiento === false) throw new Exception("La fecha de nacimiento no es valida");
        if ($nacimiento->diff(new DateTime())->y < 18) throw new Exception("El cliente debe ser mayor de edad");
        return true;
    }

    public function main(): void
    {
        $listCliente = array();
        $errors = [];
        try {
            $listCliente = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/cliente/MainClienteView.php");
        return;
    }

    public function new(): void
    {
        $titleDlg = "Agregar información de cliente";
        $objCliente = new Cliente();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objCliente->setId(isset($_POST["id"]) ? (int) $_POST["id"] : 0);
                $objCliente->setName($_POST["name"]);
                $objCliente->setEmail($_POST["email"]);
                $objCliente->setPhone($_POST["phone"]);
                $objCliente->setBirthdate($_POST["birthdate"]);
                $this->save($objCliente);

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
        require_once(__DIR__ . "/../../view/cliente/dataClienteView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar información de cliente";
        $objCliente = new Cliente();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objCliente = $this->getRepository()->getById((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/cliente/dataClienteView.php");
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
