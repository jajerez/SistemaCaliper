<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: welcome.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.2.0/mdb.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .form-control:focus {
            background-color: #fff;
            color: #000;
            box-shadow: none;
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

            <h3 class="mb-5">Ingresar a el sistema Calyper</h3>

            <form id="loginForm">
                <div data-mdb-input-init class="form-outline mb-4">
                    <input type="text" id="typeUsernameX-2" name="username" class="form-control form-control-lg" required />
                    <label class="form-label" for="typeUsernameX-2">usuario</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                    <input type="password" id="typePasswordX-2" name="password" class="form-control form-control-lg" required />
                    <label class="form-label" for="typePasswordX-2">Contraseña</label>
                </div>

                <button data-mdb-button-init data-mdb-ripple-init class="btn btn-success btn-lg btn-block" type="submit">Login</button>

                <p class="mt-3">
                    <a href="forgot_password.php"><FONT COLOR="olive">¿Ha olvidado su contraseña?</FONT></a>
                </p>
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
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        fetch('authenticate.php', {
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
                swal("Alert", data.message, "error");
            }
        })
        .catch(error => {
            console.error('Error:', error);
            swal("Error", "There was an error processing your request.", "error");
        });
    });
</script>

</body>
</html>
