<?php
// Simple validation and message display (no DB)
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        $message = "All fields are required!";
    } else {
        $message = "Login Successful";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- CCE logo overlaying the building (covers UM emblem visually) -->
  <img src="images/CCE.png" alt="CCE" class="cce-logo">

  <!-- Right panel -->
  <div class="panel">

    <div class="title">LOGIN</div>

    <form method="post" novalidate>
      <div class="form-row">
        <label for="u">Username</label>
        <input id="u" type="text" name="username" autocomplete="username">
      </div>

      <div class="form-row">
        <label for="p">Password</label>
        <input id="p" type="password" name="password" autocomplete="current-password">
      </div>

      <div class="show-row">
        <input id="show" type="checkbox" onclick="togglePass('p')">
        <label for="show">Show Password</label>
      </div>

      <button type="submit" class="btn-pill">Login</button>

      <div class="small-nav">
        Don’t have an account? <a href="register.php">Register</a>
      </div>

      <?php if($message !== ''): ?>
        <p style="text-align:center;color:#b00000;margin-top:14px;font-weight:700;"><?php echo htmlspecialchars($message); ?></p>
      <?php endif; ?>

      <!-- Horse (login position) -->
      <img src="images/download.png" alt="horse" class="horse horse-login">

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
