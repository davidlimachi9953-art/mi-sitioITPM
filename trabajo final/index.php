<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once 'config.php';
require_once 'controlador/ProductoController.php';

$url = $_GET['url'] ?? 'listar';
$partes = explode('/', trim($url, '/'));

$accion = $partes[0] ?? 'listar';
$id = $partes[1] ?? null;

// Instanciamos el controlador UNA SOLA VEZ
$controller = new ProductoController();

// Enrutamiento
switch ($accion) {
    case 'nuevo':
        $controller->crear();  // ← Llamada a método de instancia, NO estático

        break;

    case 'editar':
        if ($id) {
            $controller->editar($id);
        } else {
            header('Location: /mvc-24-mej/');
            exit;
        }
        break;

    case 'eliminar':
        if ($id) {
            $controller->eliminar($id);
        }else {
            header('Location: /mvc-24-mej/');
            exit;
        }
        break;

    case 'listar':
    default:
        $controller->listar();
        break;
}
?>