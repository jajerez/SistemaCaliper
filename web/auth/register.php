<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.2.0/mdb.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .form-control:focus {
            background-color: #fff;
            color: #000;
            box-shadow: none;
        }
        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            cursor: pointer;
            transform: translateY(-50%);
        }
        @media (max-width: 767.98px) {
            section.vh-100 {
                min-height: 100vh;
                min-height: 100dvh;
                height: auto !important;
            }
            section.vh-100 > .container {
                padding-top: 1.25rem !important;
                padding-bottom: 1.25rem !important;
                height: auto !important;
            }
            .card-body.p-5 {
                padding: 1.5rem 1.25rem !important;
            }
            h3.mb-5 {
                margin-bottom: 1.5rem !important;
                font-size: 1.35rem;
            }
            .form-control {
                font-size: 16px !important;
            }
            .toggle-password {
                padding: 10px;
                right: 4px;
            }
            #captchaImg {
                max-width: calc(100% - 54px);
                height: auto !important;
                max-height: 54px;
            }
            #reloadCaptcha {
                min-width: 44px;
                min-height: 44px;
            }
            button[type="submit"] {
                min-height: 48px;
            }
        }
    </style>
</head>
<body>
<section class="vh-100" style="background-color: #193815;">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card shadow-2-strong" style="border-radius: 1rem;">
          <div class="card-body p-5 text-center">

            <h3 class="mb-5">Registro</h3>

            <form id="registerForm">
                <div data-mdb-input-init class="form-outline mb-4">
                    <input type="text" id="typeUsernameX-2" name="username" class="form-control form-control-lg" required />
                    <label class="form-label" for="typeUsernameX-2">Nombre de usuario</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                    <input type="email" id="typeEmailX-2" name="email" class="form-control form-control-lg" required />
                    <label class="form-label" for="typeEmailX-2">Correo electrónico</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                    <input type="email" id="confirmEmailX-2" name="confirm_email" class="form-control form-control-lg" required />
                    <label class="form-label" for="confirmEmailX-2">Confirmar correo electrónico</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4 position-relative">
                    <input type="password" id="typePasswordX-2" name="password" class="form-control form-control-lg" minlength="8" required />
                    <label class="form-label" for="typePasswordX-2">Contraseña (mín. 8 caracteres)</label>
                    <span toggle="#typePasswordX-2" class="fa fa-fw fa-eye toggle-password"></span>
                </div>

                <!-- Campo honeypot anti-bots -->
                <div style="position:absolute;left:-9999px;opacity:0;" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off" value="" />
                </div>

                <!-- CAPTCHA gratuito propio -->
                <div class="mb-4 text-start">
                    <label class="form-label d-block" for="captchaInput">Código de verificación</label>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <img id="captchaImg" src="captcha.php" alt="CAPTCHA" style="border:1px solid #ced4da;border-radius:6px;height:54px;">
                        <button type="button" id="reloadCaptcha" class="btn btn-outline-secondary btn-sm" title="Generar nuevo código">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                    <input type="text" id="captchaInput" name="captcha" class="form-control form-control-lg" placeholder="Escribe los 5 caracteres" maxlength="10" autocomplete="off" required />
                </div>

                <button data-mdb-button-init data-mdb-ripple-init class="btn btn-success btn-lg btn-block" type="submit">Registrarse</button>
            </form>

            <hr class="my-4">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- MDBootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.2.0/mdb.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert"></script>

<script>
    document.getElementById('confirmEmailX-2').addEventListener('blur', function() {
        var email = document.getElementById('typeEmailX-2').value;
        var confirmEmail = document.getElementById('confirmEmailX-2').value;

        if (email !== confirmEmail) {
            swal("Error", "Los correos electrónicos no coinciden.", "error");
        }
    });

    document.getElementById('registerForm').addEventListener('submit', function(e) {
        e.preventDefault();

        var email = document.getElementById('typeEmailX-2').value;
        var confirmEmail = document.getElementById('confirmEmailX-2').value;

        // Validación de coincidencia de correos electrónicos
        if (email !== confirmEmail) {
            swal("Error", "Los correos electrónicos no coinciden.", "error");
            return;
        }

        var formData = new FormData(this);

        fetch('register_api.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                swal({
                    title: "Éxito",
                    text: data.message,
                    icon: "success"
                }).then(() => {
                    window.location.href = '../index.php';
                });
            } else {
                swal("Alerta", data.message, "error");
                recargarCaptcha();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            swal("Error", "Hubo un error al procesar tu solicitud.", "error");
            recargarCaptcha();
        });
    });

    function recargarCaptcha() {
        var img = document.getElementById('captchaImg');
        var inp = document.getElementById('captchaInput');
        if (img) img.src = 'captcha.php?t=' + Date.now();
        if (inp) inp.value = '';
    }
    document.getElementById('reloadCaptcha').addEventListener('click', recargarCaptcha);

    // Alternar visibilidad de la contraseña
    $(document).on('click', '.toggle-password', function() {
        $(this).toggleClass("fa-eye fa-eye-slash");
        var input = $($(this).attr("toggle"));
        if (input.attr("type") === "password") {
            input.attr("type", "text");
        } else {
            input.attr("type", "password");
        }
    });
</script>

</body>
</html>
