<?php
if (!empty($dato) && isset($dato[0])) {
        $producto = $dato[0];
} elseif (!isset($producto)) {
        echo "<p>No se encontró el producto a editar.</p>";
        $producto = ['id' => '', 'nombre' => '', 'precio' => ''];
}
?>

<style>
/* ======= BASE NEUMORPHISM ======= */
.neu-container {
    background: #e0e5ec;
    border-radius: 22px;
    padding: 35px;
    box-shadow: 
        10px 10px 20px #bec4cf,
        -10px -10px 20px #ffffff;
    animation: fadeIn 0.4s ease-in-out;
}

.neu-title {
    font-size: 1.6rem;
    font-weight: bold;
    color: #5a5f66;
    margin-bottom: 20px;
    text-shadow: 1px 1px 2px #fff;
}

/* ======= INPUTS NEUMORPHIC ======= */
.neu-input {
    background: #e0e5ec;
    border: none;
    border-radius: 14px;
    padding: 14px;
    font-size: 1rem;
    box-shadow: inset 6px 6px 12px #bec4cf, inset -6px -6px 12px #ffffff;
    transition: 0.25s;
}

.neu-input:focus {
    outline: none;
    box-shadow: 
        inset 4px 4px 10px #b7bdc7, 
        inset -4px -4px 10px #ffffff,
        0 0 0 4px rgba(78,115,223,0.25);
}

/* ======= BOTONES NEUMORPHIC ======= */
.neu-btn {
    border: none;
    border-radius: 14px;
    padding: 12px 30px;
    font-weight: bold;
    font-size: 1rem;
    cursor: pointer;
    transition: 0.25s ease;
    box-shadow: 
        6px 6px 12px #bec4cf,
        -6px -6px 12px #ffffff;
}

.neu-btn:active {
    box-shadow: 
        inset 4px 4px 8px #b8bec8,
        inset -4px -4px 8px #ffffff;
}

/* Botón Actualizar */
.neu-btn-save {
    color: #2d7d46;
}

/* Botón Cancelar */
.neu-btn-cancel {
    color: #c0392b;
}

/* ======= LABEL ======= */
.neu-label {
    font-weight: 600;
    color: #565b62;
}

/* ======= ANIMACIÓN ======= */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<div class="neu-container mx-auto" style="max-width: 550px;">
    <h3 class="neu-title"><i class="fa fa-pen me-2"></i>Puede editar el producto a cambiar</h3>

    <form action="" method="post">

        <div class="mb-4">
            <label class="neu-label mb-2"><i class="fa fa-box me-2"></i>Nombre del producto</label>
            <input type="text" name="nombre" class="form-control neu-input"
                   value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
        </div>

        <div class="mb-4">
            <label class="neu-label mb-2"><i class="fa fa-dollar-sign me-2"></i>Precio</label>
            <input type="text" name="precio" class="form-control neu-input"
                   value="<?php echo htmlspecialchars($producto['precio']); ?>" required>
        </div>

        <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">

        <div class="d-flex gap-4 mt-4">
            <button type="submit" class="neu-btn neu-btn-save" name="btn" value="ACTUALIZAR">
                <i class="fa fa-save me-2"></i>Actualizar
            </button>

            <a  class="neu-btn neu-btn-cancel text-decoration-none d-flex align-items-center">
                <i class="fa fa-times me-2"></i>Cancelar
            </a>
        </div>
    </form>
</div>
