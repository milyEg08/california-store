<h2>Nueva contraseña</h2>

<form action="/update-password" method="post">
    <?= csrf_field() ?>

    <input type="hidden" name="token" value="<?= $token ?>">

    <input type="password" name="password" placeholder="Nueva contraseña" required>
    <button type="submit">Actualizar contraseña</button>
</form>