<?php
require_once(__DIR__ . "/utils/SimpleLogger.php");
require_once(__DIR__ . "/persistence/MyConnection.php");
require_once(__DIR__ . "/persistence/entity/User.php");
require_once(__DIR__ . "/persistence/entity/Estilo.php");
require_once(__DIR__ . "/persistence/entity/Tatuaje.php");
require_once(__DIR__ . "/persistence/entity/Tatuador.php");
require_once(__DIR__ . "/persistence/entity/Cliente.php");
require_once(__DIR__ . "/persistence/entity/Cita.php");
require_once(__DIR__ . "/persistence/repository/Repository.php");
require_once(__DIR__ . "/persistence/repository/RepositoryUser.php");
require_once(__DIR__ . "/persistence/repository/RepositoryEstilo.php");
require_once(__DIR__ . "/persistence/repository/RepositoryTatuaje.php");
require_once(__DIR__ . "/persistence/repository/RepositoryTatuador.php");
require_once(__DIR__ . "/persistence/repository/RepositoryCliente.php");
require_once(__DIR__ . "/persistence/repository/RepositoryCita.php");
require_once(__DIR__ . "/controller/Controller.php");
require_once(__DIR__ . "/controller/ControllerUser.php");
require_once(__DIR__ . "/controller/ControllerEstilo.php");
require_once(__DIR__ . "/controller/ControllerTatuaje.php");
require_once(__DIR__ . "/controller/ControllerTatuador.php");
require_once(__DIR__ . "/controller/ControllerCliente.php");
require_once(__DIR__ . "/controller/ControllerCita.php");
require_once(__DIR__ . "/FrontController.php");

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

SimpleLogger::getInstance()->info("Se ha creado el logger con exito", []);
MyConnection::getInstance()->connect();
SimpleLogger::getInstance()->info("Se ha probado la conexión con exito", []);
$frontController = new FrontController($base);
SimpleLogger::getInstance()->info("Se ha creado el frontController con exito", []);