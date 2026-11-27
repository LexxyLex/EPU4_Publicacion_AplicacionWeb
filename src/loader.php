<?php
require_once(__DIR__ . "/utils/SimpleLogger.php");
require_once(__DIR__ . "/persistence/MyConnection.php");
require_once(__DIR__ . "/persistence/entity/User.php");
require_once(__DIR__ . "/persistence/entity/Categoria.php");
require_once(__DIR__ . "/persistence/entity/Producto.php");
require_once(__DIR__ . "/persistence/repository/Repository.php");
require_once(__DIR__ . "/persistence/repository/RepositoryUser.php");
require_once(__DIR__ . "/persistence/repository/RepositoryCategoria.php");
require_once(__DIR__ . "/persistence/repository/RepositoryProducto.php");
require_once(__DIR__ . "/controller/Controller.php");
require_once(__DIR__ . "/controller/ControllerUser.php");
require_once(__DIR__ . "/controller/ControllerCategoria.php");
require_once(__DIR__ . "/controller/ControllerProducto.php");
require_once(__DIR__ . "/FrontController.php");

SimpleLogger::getInstance()->info("Se ha creado el logger con exito", []);
MyConnection::getInstance()->connect();
SimpleLogger::getInstance()->info("Se ha probado la conexión con exito", []);
$frontController = new FrontController($base);
SimpleLogger::getInstance()->info("Se ha creado el frontController con exito", []);