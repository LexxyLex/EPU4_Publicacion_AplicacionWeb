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
            $route = str_replace($this->prefix, "", $uri);
        }
        if ($route === "" || $route === false) {
            $route = "/";
        }

        $rutasProtegidas = [
            "/user/main",
            "/user/edit",
            "/user/delete",
            "/producto/main",
            "/producto/new",
            "/producto/edit",
            "/producto/delete",
            "/categoria/main",
            "/categoria/new",
            "/categoria/edit",
            "/categoria/delete"
        ];
        if (in_array($route, $rutasProtegidas) && empty($_SESSION)) {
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
            case "/producto/main":
                ControllerProducto::getInstance()->main();
                break;
            case "/producto/new":
                ControllerProducto::getInstance()->new();
                break;
            case "/producto/edit":
                ControllerProducto::getInstance()->edit();
                break;
            case "/producto/delete":
                ControllerProducto::getInstance()->delete();
                break;
            case "/categoria/main":
                ControllerCategoria::getInstance()->main();
                break;
            case "/categoria/new":
                ControllerCategoria::getInstance()->new();
                break;
            case "/categoria/edit":
                ControllerCategoria::getInstance()->edit();
                break;
            case "/categoria/delete":
                ControllerCategoria::getInstance()->delete();
                break;
            default:
                require_once(__DIR__ . "/../view/home.php");
                break;
        }
    }
}