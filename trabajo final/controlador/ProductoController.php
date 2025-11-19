<?php
require_once 'modelo/Producto.php';

class ProductoController {
    private $producto;

    public function __construct() {
        global $pdo;
        $this->producto = new Producto($pdo);
    }

    public function listar() {
        $productos = $this->producto->getAll();
        include 'vista/layout/header.php';
        include 'vista/index.php';
        include 'vista/layout/footer.php';
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->producto->create($_POST['nombre'], $_POST['precio']);
            $_SESSION['mensaje'] = "Producto creado correctamente.";
            header('Location: /mvc-24-mej/');
            exit;
        }
        include 'vista/layout/header.php';
        include 'vista/nuevo.php';
        include 'vista/layout/footer.php';
    }

    public function editar($id) {
        $producto = $this->producto->getById($id);
        if (!$producto) {
            header('Location: /mvc-24-mej/');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->producto->update($id, $_POST['nombre'], $_POST['precio']);
            $_SESSION['mensaje'] = "Producto actualizado.";
            header('Location: /mvc-24-mej/');
            exit;
        }
        include 'vista/layout/header.php';
        include 'vista/editar.php';
        include 'vista/layout/footer.php';
    }

    public function eliminar($id) {
        $this->producto->delete($id);
        $_SESSION['mensaje'] = "Producto eliminado.";
        header('Location: /mvc-24-mej/');
        exit;
    }
}
?>