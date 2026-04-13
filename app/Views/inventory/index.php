<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario California Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/dashboard">California Store</a>
        <div class="d-flex">
            <a class="btn btn-outline-light me-2" href="/dashboard">Dashboard</a>
            <a class="btn btn-outline-light" href="/logout">Cerrar sesión</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3>Inventario de productos</h3>
                <p class="text-muted mb-0">Consulta el stock y controla el inventario de California Store.</p>
            </div>
            <?php if ($isAdmin): ?>
                <a href="/inventory/add" class="btn btn-primary">Agregar producto</a>
            <?php endif; ?>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?php echo session()->getFlashdata('success'); ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?php echo session()->getFlashdata('error'); ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>SKU</th>
                    <th>Descripción</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <?php if ($isAdmin): ?>
                        <th>Acciones</th>
                    <?php endif; ?>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="<?= $isAdmin ? 7 : 6 ?>" class="text-center">No hay productos registrados aún.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= esc($product['id']) ?></td>
                            <td><?= esc($product['name']) ?></td>
                            <td><?= esc($product['sku']) ?></td>
                            <td><?= esc($product['description']) ?></td>
                            <td><?= esc($product['quantity']) ?></td>
                            <td>$<?= number_format($product['price'], 2, ',', '.') ?></td>
                            <?php if ($isAdmin): ?>
                                <td>
                                    <a href="/inventory/edit/<?= esc($product['id']) ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <a href="/inventory/delete/<?= esc($product['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este producto?');">Eliminar</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
