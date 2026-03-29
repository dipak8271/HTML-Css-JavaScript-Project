<?php
session_start();
$errors = [
  'login' => $_SESSION['login_error'] ?? '',
  'register' => $_SESSION['register_error'] ?? '',
  'success' => $_SESSION['success_message'] ?? ''
  
];

$activeForm = $_SESSION['active_form'] ?? 'login';

session_unset();

function showError($error) {
  return !empty($error) ? "<p class='error-message'>$error</p>": '';
}


function isActiveForm($formName, $activeForm) {
  return $formName === $activeForm ? 'active' : '';
}

?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    />
    <link rel="stylesheet" href="style.css">
    <title>Modern Login Page</title>
  </head>
  <body>
    <div class="container <?= ($activeForm === 'register') ? 'active' : ''; ?>" id="container">
      <div class="form-container sign-up " >
        <form action="login_register.php" method="post">
          <h1>Create Account</h1>
          <?= showError($errors['register']);?>
          <div class="social-icons">
            <a href="#" class="icon">
              <i class="fa-brands fa-google"></i>
            </a>
            <a href="#" class="icon">
              <i class="fa-brands fa-facebook-f"></i>
            </a>
            <a href="#" class="icon">
              <i class="fa-brands fa-github"></i>
            </a>
            <a href="#" class="icon">
              <i class="fa-brands fa-linkedin-in"></i>
            </a>
          </div>
          <span>or use your email for registeration</span>
            <input type="text" name="name" placeholder="Name" />
            <input type="email" name="email" placeholder="Email" />
            <input type="password" name="password" placeholder="Password" />
            <select name="role" required>
              <option value="">--Select Role--</option>
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
            <button type="submit" name="register">Sign UP</button>
            <p>Already have an account? <a href="#" id="linklogin">Sign in</a></p>
        </form>
      </div>
      <div class="form-container sign-in <?= isActiveForm('login', $activeForm); ?>" id="login-form" >
        <form action="login_register.php" method="post">
          <h1>Sign In</h1>
          <?= showError($errors['login']);?>
          <?= showError($errors['success']);?>
          <div class="social-icons">
            <a href="#" class="icon">
              <i class="fa-brands fa-google"></i>
            </a>
            <a href="#" class="icon">
              <i class="fa-brands fa-facebook"></i>
            </a>
            <a href="#" class="icon">
              <i class="fa-brands fa-github"></i>
            </a>
            <a href="#" class="icon">
              <i class="fa-brands fa-linkedin"></i>
            </a>
          </div>
          <span>or use your email password</span>
            <!-- <input type="text" placeholder="Name" /> -->
            <input type="email" name="email" placeholder="email" />
            <input type="password" name="password" placeholder="Password" />
            <a href="#">Forget Your password?</a>
            <button type="submit" name="signin">Sign In</button>
            <p>Don't have an account? <a href="#" id="linksign-up">Sign-up</a></p>
        </form>
      </div>
      <div class="toggle-container">
        <div class="toggle">
          <div class="toggle-panel toggle-left">
            <h1>Welcome Back!</h1>
            <p>Enter your personal details to use all of site features</p>
            <button class="hidden" id="login">Sign In</button>
          </div>
          <div class="toggle-panel toggle-right">
            <h1>Hello, Friend!</h1>
            <p>Register with your personal details to use all of site features</p>
            <button class="hidden" id="register">Sign UP</button>
          </div>
        </div>
      </div>
    </div>

    <script src="script.js"></script>
  </body>
</html>
