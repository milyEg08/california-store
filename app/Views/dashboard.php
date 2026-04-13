<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Mi Sistema</span>
        <a href="/logout" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2>Bienvenido <?= session()->get('name') ?></h2>
                <p class="text-muted mb-0">Rol: <?= ucfirst(session()->get('role')) ?></p>
            </div>
            <a href="/logout" class="btn btn-outline-dark">Cerrar sesión</a>
        </div>

        <ul class="nav nav-pills mb-4">
            <li class="nav-item"><a class="nav-link" href="/inventory">Inventario</a></li>
            <?php if (session()->get('role') === 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="/inventory/add">Agregar producto</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin">Panel Admin</a></li>
            <?php endif; ?>
        </ul>

        <div class="alert alert-info">
            Aquí puedes consultar el inventario de California Store.
            Los administradores pueden agregar, editar y eliminar productos.
        </div>
    </div>
</div>

</body>
</html>