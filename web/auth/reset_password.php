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
            button[type="submit"] {
                min-height: 48px;
                white-space: normal;
                line-height: 1.3;
            }
        }
    </style>
</head>
<body>
<section class="vh-100" style="background-color: #508bfc;">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card shadow-2-strong" style="border-radius: 1rem;">
          <div class="card-body p-5 text-center">

            <h3 class="mb-5">Restablecer Contraseña</h3>

            <form id="updatePasswordForm" method="POST">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                <div data-mdb-input-init class="form-outline mb-4 position-relative">
                    <input type="password" id="newPassword" name="new_password" class="form-control form-control-lg" minlength="8" required />
                    <label class="form-label" for="newPassword">Nueva Contraseña (mín. 8 caracteres)</label>
                    <span toggle="#newPassword" class="fa fa-fw fa-eye toggle-password"></span>
                </div>

                <div data-mdb-input-init class="form-outline mb-4 position-relative">
                    <input type="password" id="confirmPassword" name="confirm_password" class="form-control form-control-lg" minlength="8" required />
                    <label class="form-label" for="confirmPassword">Confirmar Nueva Contraseña</label>
                    <span toggle="#confirmPassword" class="fa fa-fw fa-eye toggle-password"></span>
                </div>

                <button data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg btn-block" type="submit">Restablecer Contraseña</button>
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
    document.getElementById('updatePasswordForm').addEventListener('submit', function(e) {
        e.preventDefault(); // Evita el envío predeterminado del formulario

        var newPassword = document.getElementById('newPassword').value;
        var confirmPassword = document.getElementById('confirmPassword').value;

        if (newPassword !== confirmPassword) {
            swal("Error", "Las contraseñas no coinciden.", "error");
            return;
        }

        var formData = new FormData(this);

        fetch('update_password.php', {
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
                    window.location.href = '../index.php'; // Redirigir a index.php autenticado
                });
            } else {
                swal({
                    title: "Error",
                    text: data.message,
                    icon: "error"
                });
            }
        })
        .catch(error => {
            swal({
                title: "Error",
                text: "Hubo un error al procesar tu solicitud.",
                icon: "error"
            });
            console.error('Error:', error);
        });
    });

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
