<?php
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($fullname === '' || $email === '' || $username === '' || $password === '') {
        $message = "All fields are required!";
    } else {
        $message = "Registration Successful";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- CCE logo overlaying the building (same placement) -->
  <img src="images/CCE.png" alt="CCE" class="cce-logo">

  <div class="panel">

    <div class="title">REGISTRATION</div>

    <form method="post" novalidate>
      <div class="form-row">
        <label for="fn">Full Name</label>
        <input id="fn" type="text" name="fullname">
      </div>

      <div class="form-row">
        <label for="em">Email</label>
        <input id="em" type="email" name="email">
      </div>

      <div class="form-row">
        <label for="un">Username</label>
        <input id="un" type="text" name="username">
      </div>

      <div class="form-row">
        <label for="pw">Password</label>
        <input id="pw" type="password" name="password">
      </div>

      <div class="show-row">
        <input id="show2" type="checkbox" onclick="togglePass('pw')">
        <label for="show2">Show Password</label>
      </div>

      <button type="submit" class="btn-pill">Register</button>

      <div class="small-nav">
        Have an account? <a href="login.php">Login</a>
      </div>

      <?php if($message !== ''): ?>
        <p style="text-align:center;color:#b00000;margin-top:14px;font-weight:700;"><?php echo htmlspecialchars($message); ?></p>
      <?php endif; ?>

      <!-- Horse (registration position) -->
      <img src="images/download.png" alt="horse" class="horse horse-register">

    </form>
  </div>

<script>
function togglePass(id){
  var el = document.getElementById(id);
  if(!el) return;
  el.type = (el.type === "password") ? "text" : "password";
}
</script>
</body>
</html>
