<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña</title>
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.2.0/mdb.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .form-control:focus {
            background-color: #fff;
            color: #000;
            box-shadow: none;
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
                white-space: normal;
                line-height: 1.3;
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

            <h3 class="mb-5">Restablecer Contraseña</h3>

            <form id="resetPasswordForm" method="POST">
                <div data-mdb-input-init class="form-outline mb-4">
                    <input type="email" id="email" name="email" class="form-control form-control-lg" required />
                    <label class="form-label" for="email">Ingrese su correo electrónico</label>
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

                <button data-mdb-button-init data-mdb-ripple-init class="btn btn-success btn-lg btn-block" type="submit">Enviar Enlace de Restablecimiento</button>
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
    document.getElementById('resetPasswordForm').addEventListener('submit', function(e) {
        e.preventDefault();  // Evita el envío predeterminado del formulario

        var formData = new FormData(this);

        fetch('send_reset_email.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                swal({
                    title: "Success",
                    text: data.message,
                    icon: "success"
                }).then(() => {
                    window.location.href = '../index.php';
                });
            } else {
                swal({
                    title: "Error",
                    text: data.message,
                    icon: "error"
                });
                recargarCaptcha();
            }
        })
        .catch(error => {
            swal({
                title: "Error",
                text: "Hubo un error al procesar tu solicitud.",
                icon: "error"
            });
            recargarCaptcha();
            console.error('Error:', error);
        });
    });

    function recargarCaptcha() {
        var img = document.getElementById('captchaImg');
        var inp = document.getElementById('captchaInput');
        if (img) img.src = 'captcha.php?t=' + Date.now();
        if (inp) inp.value = '';
    }
    document.getElementById('reloadCaptcha').addEventListener('click', recargarCaptcha);
</script>

</body>
</html>
