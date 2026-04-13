<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (para el ojito) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #4e73df, #d63384);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card-custom {
            width: 950px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            padding: 40px;
        }

        .form-control {
            border-radius: 30px;
            padding: 12px 20px;
        }

        .btn-custom {
            border-radius: 30px;
            padding: 12px;
            font-weight: bold;
            background-color: #4CAF50;
            border: none;
        }

        .btn-custom:hover {
            background-color: #43a047;
        }

        .password-rules small {
            display: block;
            transition: 0.3s;
        }

        .input-group-text {
            border-radius: 0 30px 30px 0;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="card card-custom">
    <div class="row align-items-center">

        <div class="col-md-6 text-center">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135789.png" width="200">
        </div>

        <div class="col-md-6">
            <h2 class="mb-4 text-center">Crear Cuenta</h2>

            <!-- Mensajes -->
            <?php if(session()->getFlashdata('validation')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('validation')->listErrors() ?>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <form action="/save" method="post">
                <?= csrf_field() ?>

                <!-- Nombre -->
                <div class="mb-3">
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Nombre"
                           value="<?= old('name') ?>"
                           required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Correo"
                           value="<?= old('email') ?>"
                           required>
                </div>

                <!-- Password con ojito -->
                <div class="mb-3">
                    <div class="input-group">
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               placeholder="Contraseña"
                               value="<?= old('password') ?>"
                               required>

                        <span class="input-group-text" onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </span>
                    </div>

                    <div class="password-rules mt-3">
                        <small id="length" class="text-danger">• Mínimo 8 caracteres</small>
                        <small id="uppercase" class="text-danger">• Al menos una mayúscula</small>
                        <small id="lowercase" class="text-danger">• Al menos una minúscula</small>
                        <small id="special" class="text-danger">• Al menos un carácter especial</small>
                        <small id="numConsecutive" class="text-danger">• No números consecutivos</small>
                        <small id="alphaConsecutive" class="text-danger">• No letras consecutivas</small>
                       
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-custom text-white">
                        Registrarse
                    </button>
                </div>

                <div class="text-center mt-3">
                    <a href="/login">Ya tengo cuenta</a>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
const passwordInput = document.getElementById("password");

passwordInput.addEventListener("keyup", function() {
    const value = passwordInput.value;

    if (value.length === 0) {
        resetValidations();
        return;
    }

    toggleValidation("length", value.length >= 8);
    toggleValidation("uppercase", /[A-Z]/.test(value));
    toggleValidation("lowercase", /[a-z]/.test(value));
    toggleValidation("special", /[^a-zA-Z0-9]/.test(value));
    toggleValidation("numConsecutive", !/(012|123|234|345|456|567|678|789)/.test(value));

    const alphabet = "abcdefghijklmnopqrstuvwxyz";
    let hasConsecutiveLetters = false;

    for (let i = 0; i < alphabet.length - 2; i++) {
        if (value.toLowerCase().includes(alphabet.substring(i, i + 3))) {
            hasConsecutiveLetters = true;
            break;
        }
    }

    toggleValidation("alphaConsecutive", !hasConsecutiveLetters);
    toggleValidation("vowelRepeat", !/([aeiou])\1/i.test(value));
});

function toggleValidation(id, condition) {
    const element = document.getElementById(id);
    if (condition) {
        element.classList.remove("text-danger");
        element.classList.add("text-success");
    } else {
        element.classList.remove("text-success");
        element.classList.add("text-danger");
    }
}

function resetValidations() {
    const ids = ["length","uppercase","lowercase","special","numConsecutive","alphaConsecutive","vowelRepeat"];
    ids.forEach(id => {
        const element = document.getElementById(id);
        element.classList.remove("text-success");
        element.classList.add("text-danger");
    });
}

// 👁 Mostrar / ocultar contraseña
function togglePassword() {
    const eyeIcon = document.getElementById("eyeIcon");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.classList.remove("bi-eye");
        eyeIcon.classList.add("bi-eye-slash");
    } else {
        passwordInput.type = "password";
        eyeIcon.classList.remove("bi-eye-slash");
        eyeIcon.classList.add("bi-eye");
    }
}

//  Revalidar si ya tenía valor
document.addEventListener("DOMContentLoaded", function() {
    if (passwordInput.value.length > 0) {
        passwordInput.dispatchEvent(new Event('keyup'));
    }
});
</script>

</body>
</html>