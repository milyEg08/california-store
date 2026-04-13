<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?> - California Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/dashboard">California Store</a>
        <div class="d-flex">
            <a class="btn btn-outline-light me-2" href="/inventory">Volver al inventario</a>
            <a class="btn btn-outline-light" href="/logout">Cerrar sesión</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm p-4">
        <h3><?= esc($title) ?></h3>

        <?php if (session()->getFlashdata('validation')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('validation')->listErrors() ?>
            </div>
        <?php endif; ?>

        <form action="<?= esc($action) ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nombre del producto</label>
                <input type="text" name="name" class="form-control" value="<?= old('name', $product['name'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">SKU</label>
                <input type="text" name="sku" class="form-control" value="<?= old('sku', $product['sku'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Cantidad</label>
                <input type="number" name="quantity" class="form-control" value="<?= old('quantity', $product['quantity'] ?? 0) ?>" min="0" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Precio</label>
                <input type="text" name="price" class="form-control" value="<?= old('price', $product['price'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="description" class="form-control" rows="4"><?= old('description', $product['description'] ?? '') ?></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="/inventory" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary"><?= esc($title) ?></button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
