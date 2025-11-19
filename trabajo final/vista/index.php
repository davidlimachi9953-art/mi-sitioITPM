<style>
/* ======= GENERAL NEUMORPHIC WRAPPER ======= */
.card-premium {
    background: #e0e5ec;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 
        10px 10px 20px #b8bec8,
        -10px -10px 20px #ffffff;
}

/* ======= TITULO ======= */
.premium-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #555b62;
    text-shadow: 1px 1px 2px #fff;
}

/* ======= BOTÓN NUEVO ======= */
.btn-new {
    background: linear-gradient(135deg, #1cc88a, #17a673);
    border: none;
    padding: 10px 20px;
    border-radius: 12px;
    color: white;
    font-weight: bold;
    box-shadow:
        6px 6px 12px #b8bec8,
        -6px -6px 12px #ffffff;
    transition: .3s;
}

.btn-new:hover {
    transform: translateY(-2px);
    box-shadow:
        8px 8px 16px #b6bcc6,
        -8px -8px 16px #ffffff;
}

/* ======= TABLA NEUMORPHIC ======= */
.table-premium {
    border-collapse: separate !important;
    border-spacing: 0 10px; 
}

.table-premium thead th {
    color: #444;
    font-weight: bold;
}

.table-premium tbody tr {
    background: #e0e5ec;
    box-shadow: 
        6px 6px 12px #bec4cf,
        -6px -6px 12px #ffffff;
    border-radius: 15px;
    overflow: hidden;
    transition: .25s;
}

.table-premium tbody tr:hover {
    transform: scale(1.015);
    box-shadow: 
        4px 4px 8px #b8bec8,
        -4px -4px 8px #ffffff;
}

/* ======= CELDAS ======= */
.table-premium td, 
.table-premium th {
    padding: 15px;
}

/* ======= BOTONES DE ACCIONES ======= */
.btn-action {
    border: none;
    padding: 6px 14px;
    border-radius: 10px;
    font-size: 0.9rem;
    font-weight: bold;
    transition: .2s;
    color: white;
}

/* Editar */
.btn-edit {
    background: #4e73df;
}

.btn-edit:hover {
    background: #3c5cc4;
}

/* Eliminar */
.btn-delete {
    background: #e74a3b;
}

.btn-delete:hover {
    background: #c0392b;
}
</style>

<div class="card-premium">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="premium-title">🛒 En esta tienda puedes encontrar todo tipo de productos deportivos</h5>

        <a href="/mvc-24-mej/nuevo/" class="btn-new">
            <i class="fa fa-plus me-1"></i> Nuevo Producto
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-premium align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            
            <tbody>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?php echo $producto['id']; ?></td>
                    <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                    <td>$ <?php echo number_format($producto['precio'], 2); ?></td>

                    <td class="d-flex gap-2">
                        <a href="editar/<?php echo $producto['id']; ?>" 
                           class="btn-action btn-edit">
                            <i class="fa fa-edit"></i> Editar
                        </a>

                        <a href="eliminar/<?php echo $producto['id']; ?>" 
                           class="btn-action btn-delete"
                           onclick="return confirm('¿Eliminar este producto?');">
                            <i class="fa fa-trash"></i> Eliminar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
