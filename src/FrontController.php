<?php
class FrontController
{
    private $prefix;

    public function __construct($prefix = "")
    {
        $this->prefix = $prefix;
    }

    public function getRoute()
    {
        global $base;
        $uri = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
        $route = $uri;
        if ($this->prefix !== "") {
            $route = preg_replace("#^" . preg_quote($this->prefix, "#") . "#", "", $uri);
        }
        $route = rtrim($route, "/");
        if ($route === "" || $route === false) {
            $route = "/";
        }

        $rutasProtegidas = [
            "/user/main",
            "/user/edit",
            "/user/delete",
            "/estilo/main",
            "/estilo/new",
            "/estilo/edit",
            "/estilo/delete",
            "/tatuaje/main",
            "/tatuaje/new",
            "/tatuaje/edit",
            "/tatuaje/delete",
            "/tatuador/main",
            "/tatuador/new",
            "/tatuador/edit",
            "/tatuador/delete",
            "/cliente/main",
            "/cliente/new",
            "/cliente/edit",
            "/cliente/delete",
            "/cita/main",
            "/cita/new",
            "/cita/edit",
            "/cita/delete"
        ];
        if (in_array($route, $rutasProtegidas) && !isset($_SESSION["login"])) {
            header("Location: " . $this->prefix . "/user/login");
            return;
        }

        switch ($route) {
            case "/user/main":
                ControllerUser::getInstance()->main();
                break;
            case "/user/new":
                ControllerUser::getInstance()->new();
                break;
            case "/user/edit":
                ControllerUser::getInstance()->edit();
                break;
            case "/user/delete":
                ControllerUser::getInstance()->delete();
                break;
            case "/user/login":
                ControllerUser::getInstance()->login();
                break;
            case "/user/logout":
                ControllerUser::getInstance()->logout();
                break;
            case "/estilo/main":
                ControllerEstilo::getInstance()->main();
                break;
            case "/estilo/new":
                ControllerEstilo::getInstance()->new();
                break;
            case "/estilo/edit":
                ControllerEstilo::getInstance()->edit();
                break;
            case "/estilo/delete":
                ControllerEstilo::getInstance()->delete();
                break;
            case "/tatuaje/main":
                ControllerTatuaje::getInstance()->main();
                break;
            case "/tatuaje/new":
                ControllerTatuaje::getInstance()->new();
                break;
            case "/tatuaje/edit":
                ControllerTatuaje::getInstance()->edit();
                break;
            case "/tatuaje/delete":
                ControllerTatuaje::getInstance()->delete();
                break;
            case "/tatuador/main":
                ControllerTatuador::getInstance()->main();
                break;
            case "/tatuador/new":
                ControllerTatuador::getInstance()->new();
                break;
            case "/tatuador/edit":
                ControllerTatuador::getInstance()->edit();
                break;
            case "/tatuador/delete":
                ControllerTatuador::getInstance()->delete();
                break;
            case "/cliente/main":
                ControllerCliente::getInstance()->main();
                break;
            case "/cliente/new":
                ControllerCliente::getInstance()->new();
                break;
            case "/cliente/edit":
                ControllerCliente::getInstance()->edit();
                break;
            case "/cliente/delete":
                ControllerCliente::getInstance()->delete();
                break;
            case "/cita/main":
                ControllerCita::getInstance()->main();
                break;
            case "/cita/new":
                ControllerCita::getInstance()->new();
                break;
            case "/cita/edit":
                ControllerCita::getInstance()->edit();
                break;
            case "/cita/delete":
                ControllerCita::getInstance()->delete();
                break;
            default:
                require_once(__DIR__ . "/../view/home.php");
                break;
        }
    }
}