<h2>Recuperar contraseña</h2>

<form action="/send-reset" method="post">
    <?= csrf_field() ?>

    <input type="email" name="email" placeholder="Ingresa tu correo" required>
    <button type="submit">Enviar link</button>
</form>

<?php if(session()->getFlashdata('error')): ?>
    <p><?= session()->getFlashdata('error') ?></p>
<?php endif; ?>

<?php if(session()->getFlashdata('success')): ?>
    <p><?= session()->getFlashdata('success') ?></p>
<?php endif; ?>