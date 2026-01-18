<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet"/>
  <style>
    .gradient-custom-3 {
      background: linear-gradient(to right, rgba(132, 250, 176, 0.5), rgba(143, 211, 244, 0.5));
    }
    .gradient-custom-4 {
      background: linear-gradient(to right, rgba(132, 250, 176, 1), rgba(143, 211, 244, 1));
      color: #fff;
    }
  </style>
</head>
<body>

<section class="vh-100 bg-image" style="background-image: url('https://mdbcdn.b-cdn.net/img/Photos/new-templates/search-box/img4.webp');">
  <div class="mask d-flex align-items-center h-100 gradient-custom-3">
    <div class="container h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">
          <div class="card" style="border-radius: 15px;">
            <div class="card-body p-5">
              <h2 class="text-uppercase text-center mb-5">Create an account</h2>

              <form method="POST" action="register.php">

                <div class="form-outline mb-3">
                  <input type="text" name="firstname" id="firstname" class="form-control form-control-lg" required>
                  <label class="form-label" for="firstname">First Name</label>
                </div>

                <div class="form-outline mb-3">
                  <input type="text" name="middlename" id="middlename" class="form-control form-control-lg">
                  <label class="form-label" for="middlename">Middle Name (optional)</label>
                </div>

                <div class="form-outline mb-3">
                  <input type="text" name="lastname" id="lastname" class="form-control form-control-lg" required>
                  <label class="form-label" for="lastname">Last Name</label>
                </div>

                <div class="form-outline mb-3">
                  <input type="email" name="email" id="email" class="form-control form-control-lg" required>
                  <label class="form-label" for="email">Email</label>
                </div>

                <div class="form-outline mb-3">
                  <input type="text" name="username" id="username" class="form-control form-control-lg" required>
                  <label class="form-label" for="username">Username</label>
                </div>

                <div class="form-outline mb-3">
                  <input type="password" name="password" id="password" class="form-control form-control-lg" required>
                  <label class="form-label" for="password">Password</label>
                </div>

                <div class="form-outline mb-3">
                  <input type="password" name="repeat_password" id="repeat_password" class="form-control form-control-lg" required>
                  <label class="form-label" for="repeat_password">Repeat Password</label>
                </div>

                <div class="form-check d-flex justify-content-center mb-4">
                  <input class="form-check-input me-2" type="checkbox" id="terms" required />
                  <label class="form-check-label" for="terms">
                    I agree to all statements in <a href="#!" class="text-body"><u>Terms of Service</u></a>
                  </label>
                </div>

                <div class="d-flex justify-content-center">
                  <button type="submit" class="btn btn-success btn-lg gradient-custom-4">Register</button>
                </div>

                <p class="text-center text-muted mt-4 mb-0">
                  Already have an account? 
                  <a href="login-form.php" class="fw-bold text-body"><u>Login here</u></a>
                </p>

              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
<script>
  const form = document.querySelector('form');
  form.addEventListener('submit', function(e) {
    const pass = document.getElementById('password').value;
    const repeat = document.getElementById('repeat_password').value;
    if(pass !== repeat) {
      e.preventDefault();
      alert('Passwords do not match!');
    }
  });
</script>
</body>
</html>
