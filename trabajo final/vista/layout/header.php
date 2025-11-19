<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>MVC con PDO - Gestión de Productos</title>
        <!-- Bootstrap 5 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-ENjdO4Dr2bkBIFxQpeoA6VQZ6Y5m9GqQ8K/6Y5QmY5Y5o5Y5o5" crossorigin="anonymous">
        <!-- Optional icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-pap6XnY..." crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="/mvc-24-mej/vista/css/app.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
         <h1 class="h3 m-0">BIENVENIDOS</h1>
       
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
             </ul>
        </div>
    </div>
</nav>

<main class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 m-0">TIENDA DE PRODUCTOS DEPORTIVOS</h1>
                <!-- mensaje de sesión -->
                <?php if (isset($_SESSION['mensaje'])): ?>
                        <div class="alert alert-success ms-3 mb-0 py-2 px-3"><?= $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?></div>
                <?php endif; ?>
        </div>


