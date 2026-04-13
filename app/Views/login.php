<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google reCAPTCHA v2 -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #4e73df, #d63384);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card-custom {
            width: 850px;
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

        .btn-custom:disabled {
            background-color: #9e9e9e;
            cursor: not-allowed;
        }

        /* posición del ojito */
        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 20px;
            color: #666;
        }

        /* Contenedor del captcha centrado */
        .captcha-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 1rem;
        }

        /* Mensaje de error del captcha */
        .captcha-error {
            color: #dc3545;
            font-size: 0.85rem;
            text-align: center;
            margin-top: -10px;
            margin-bottom: 10px;
            display: none;
        }
    </style>
</head>

<body>

<div class="card card-custom">
    <div class="row align-items-center">

        <!-- Imagen -->
        <div class="col-md-6 text-center">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="200">
        </div>

        <!-- Formulario -->
        <div class="col-md-6">
            <h2 class="mb-4 text-center">User Login</h2>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('captcha_error')): ?>
                <div class="alert alert-warning">
                    <?= session()->getFlashdata('captcha_error') ?>
                </div>
            <?php endif; ?>

            <form action="/auth" method="post" id="loginForm" onsubmit="return validateCaptcha()">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>

                <!-- PASSWORD CON OJITO -->
                <div class="mb-3 password-wrapper">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                    <i class="bi bi-eye toggle-password" onclick="togglePassword()"></i>
                </div>

                <!--  GOOGLE reCAPTCHA v2 -->
                <!-- 
                    ⚠️  IMPORTANTE: Reemplaza "TU_SITE_KEY_AQUI" con tu Site Key real.
                    Obtén tus claves en: https://www.google.com/recaptcha/admin
                    - Site Key   → va en el HTML (data-sitekey)
                    - Secret Key → va en el servidor para validar
                -->
                <div class="captcha-wrapper">
                    <div class="g-recaptcha"
                         data-sitekey="6Ldmr4gsAAAAAFFRgYCo75EF_7yGyV6rX1s_tLq6"
                         data-callback="onCaptchaSuccess"
                         data-expired-callback="onCaptchaExpired">
                    </div>
                </div>

                <p class="captcha-error" id="captchaError">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Por favor, completa el CAPTCHA antes de continuar.
                </p>

                <div class="d-grid">
                    <button type="submit" class="btn btn-custom text-white" id="btnLogin">
                        Login
                    </button>
                </div>

                <div class="text-center mt-3">
                    <a href="/forgot">¿Olvidaste tu contraseña?</a><br>
                    <a href="/register">Crear cuenta</a>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
/* ── Ojito ── */
function togglePassword() {
    const password = document.getElementById("password");
    const icon = document.querySelector(".toggle-password");

    if (password.type === "password") {
        password.type = "text";
        icon.classList.replace("bi-eye", "bi-eye-slash");
    } else {
        password.type = "password";
        icon.classList.replace("bi-eye-slash", "bi-eye");
    }
}

/* ── reCAPTCHA callbacks ── */
function onCaptchaSuccess(token) {
    // Se ejecuta cuando el usuario resuelve el captcha
    document.getElementById("captchaError").style.display = "none";
    document.getElementById("btnLogin").disabled = false;
}

function onCaptchaExpired() {
    // Se ejecuta cuando el captcha expira (2 minutos)
    document.getElementById("btnLogin").disabled = false; // deja enviar pero el servidor lo rechaza
}

/* ── Validación antes de enviar ── */
function validateCaptcha() {
    const captchaResponse = grecaptcha.getResponse();

    if (captchaResponse.length === 0) {
        document.getElementById("captchaError").style.display = "block";
        return false; // cancela el submit
    }

    document.getElementById("captchaError").style.display = "none";
    return true; // permite el submit
}
</script>

</body>
</html>