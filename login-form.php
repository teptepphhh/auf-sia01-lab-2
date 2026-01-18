<?php
session_start();

// direct logged-in users to welcome.php
if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true) {
    header('Location: welcome.php');
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>

  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    .gradient-custom-3 {
      background: linear-gradient(to right, rgba(132, 250, 176, 0.5), rgba(143, 211, 244, 0.5));
    }
    .gradient-custom-4 {
      background: linear-gradient(to right, rgba(132, 250, 176, 1), rgba(143, 211, 244, 1));
      color: #fff;
    }
    .text-error {
      color: red;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

<section class="vh-100 gradient-custom-3">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card" style="border-radius: 1rem;">
          <div class="card-body p-5 text-center">

            <div class="mb-md-5 mt-md-4 pb-5">

              <h2 class="fw-bold mb-2 text-uppercase">Login</h2>
              <p class="text-muted mb-5">Please enter your login credentials</p>

              <?php if ($error): ?>
                <div class="text-error"><?= htmlspecialchars($error) ?></div>
              <?php endif; ?>

              <form method="POST" action="login.php">

                <div class="form-outline mb-4">
                  <input type="text" name="username" class="form-control form-control-lg" required />
                  <label class="form-label">Username</label>
                </div>

                <div class="form-outline mb-4">
                  <input type="password" name="password" class="form-control form-control-lg" required />
                  <label class="form-label">Password</label>
                </div>

                <p class="small mb-4"><a class="text-muted" href="#!">Forgot password?</a></p>

                <button class="btn btn-success btn-lg gradient-custom-4 px-5 mb-3" type="submit">Login</button>

                <div class="d-flex justify-content-center text-center mt-3 pt-1">
                  <a href="#!" class="text-muted"><i class="fab fa-facebook-f fa-lg"></i></a>
                  <a href="#!" class="text-muted mx-4 px-2"><i class="fab fa-twitter fa-lg"></i></a>
                  <a href="#!" class="text-muted"><i class="fab fa-google fa-lg"></i></a>
                </div>

              </form>

            </div>

            <div>
              <p class="mb-0">Don't have an account? 
                <a href="registration-form.php" class="fw-bold text-muted">Sign Up</a>
              </p>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
</body>
</html>
