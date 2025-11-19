<style>
/* ======= CONTENEDOR NEUMORPHISM ======= */
.neu-card {
    background: #e0e5ec;
    border-radius: 22px;
    padding: 35px;
    box-shadow:
        10px 10px 22px #b8bec8,
        -10px -10px 22px #ffffff;
    animation: fadeIn .4s ease-in-out;
    max-width: 600px;
    margin: auto;
}

/* ======= TÍTULO ======= */
.neu-title {
    font-size: 1.6rem;
    font-weight: bold;
    color: #555b62;
    text-shadow: 1px 1px 2px #fff;
    margin-bottom: 25px;
}

/* ====== LABEL ======= */
.neu-label {
    font-weight: 600;
    color: #5a5f66;
    margin-bottom: 6px;
}

/* ======= INPUTS NEUMORPHIC ======= */
.neu-input {
    background: #e0e5ec;
    border: none;
    border-radius: 15px;
    padding: 13px;
    font-size: 1rem;
    box-shadow: inset 6px 6px 12px #b8bec8, inset -6px -6px 12px #ffffff;
    transition: 0.3s ease;
}

.neu-input:focus {
    outline: none;
    box-shadow:
        inset 4px 4px 10px #b6bcc6,
        inset -4px -4px 10px #ffffff,
        0 0 0 4px rgba(78, 115, 223, 0.25);
}

/* ======= BOTONES NEUMORPHIC ======= */
.neu-btn {
    border: none;
    padding: 12px 28px;
    border-radius: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: .2s ease-in-out;
    box-shadow:
        6px 6px 12px #b8bec8,
        -6px -6px 12px #ffffff;
}

/* Guardar */
.neu-btn-save {
    background: #1cc88a;
    color: white;
}

.neu-btn-save:hover {
    background: #17a673;
    transform: translateY(-2px);
}

/* Cancelar */
.neu-btn-cancel {
    background: #e74a3b;
    color: white;
    text-decoration: none;
    display: inline-block;
}

.neu-btn-cancel:hover {
    background: #c0392b;
    transform: translateY(-2px);
}

/* ====== ANIMACIÓN ======= */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<div class="neu-card">
    <h5 class="neu-title"><i class="fa fa-plus-circle me-2"></i>Crear Nuevo Producto</h5>

    <form method="POST">

        <div class="mb-4">
            <label class="neu-label">Nombre</label>
            <input type="text" name="nombre" class="form-control neu-input" placeholder="Nombre del producto" required>
        </div>

        <div class="mb-4">
            <label class="neu-label">Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control neu-input" placeholder="Ej: 29.99" required>
        </div>

        <div class="d-flex gap-3 mt-3">
            <button type="submit" class="neu-btn neu-btn-save">
                <i class="fa fa-save me-2"></i> Guardar
            </button>

            <a href="/mvc-24-mej/" class="neu-btn neu-btn-cancel">
                <i class="fa fa-times me-2"></i> Cancelar
            </a>
        </div>

    </form>
</div>
