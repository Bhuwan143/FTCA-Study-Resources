 <?php
require_once(__DIR__ . '/../utils.php'); // use your PDO-based db connection

$showAlert = false;
$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    try {
        $sql = "SELECT * FROM users WHERE username = :username AND password = :password";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['username' => $username, 'password' => $password]);
        $user = $stmt->fetch();

        if ($user && $password === $user['password']) {
          session_start();
          $_SESSION['loggedin'] = true;
          $_SESSION['username'] = $username;
          $_SESSION['show_welcome'] = true;
      
          if ($username === 'admin' && $password === 'admin') {
              header("Location: /ftca/admin.php");
          } else {
              header("Location: /ftca/index.php");
          }
          exit;
      

        } else {
            $showError = "Invalid username or password.";
        }
    } catch (PDOException $e) {
        $showError = "Database error: " . $e->getMessage();
    }
}
?> 


<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/css/bootstrap.rtl.min.css" crossorigin="anonymous">
  <title>Login</title>
</head>
<body>
  <?php require 'partials/_nav.php'; ?>

  <?php if ($showAlert): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <strong>Success!</strong> You are now logged in.
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if ($showError): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <strong>Error!</strong> <?= htmlspecialchars($showError) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <div class="container" style="display: grid; text-align: center;">
    <h1 class="text-center">Login to FTCA website</h1>
    <form action="login.php" method="post">
      <div class="mb-3 col-md-6 mx-auto">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" name="username" required>
      </div>
      <div class="mb-3 col-md-6 mx-auto">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary">Login</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
