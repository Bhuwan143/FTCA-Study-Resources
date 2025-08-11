<?php
require_once(__DIR__ . '/../utils.php'); // use your PDO-based db connection

$showAlert = false;
$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $cPassword = $_POST["cPassword"];

    try {
        // Check if username already exists using PDO safely
        $checkSql = "SELECT * FROM users WHERE username = ?";
        $stmt = $pdo->prepare($checkSql);
        $stmt->execute([$username]);
        $existingUser = $stmt->fetch();

        if ($existingUser) {
            $showError = "Username already exists. Please choose another.";
        } elseif ($password !== $cPassword) {
            $showError = "Passwords do not match.";
        } else {
            // All good — insert user
            $insertSql = "INSERT INTO users (username, password, dt) VALUES (?, ?, current_timestamp())";
            $stmt = $pdo->prepare($insertSql);
            $stmt->execute([$username, $password]);
            $showAlert = true;
        }
    } catch (PDOException $e) {
        $showError = "Database error: " . $e->getMessage();
    }
}
?>






<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/css/bootstrap.rtl.min.css" integrity="sha384-x4rAmXUquSwgvbjTfCFTigt/sWtZnmHFrQdhIpahxHhQ0T6bWRwZAlbXPSVvkKY9" crossorigin="anonymous">

    <title>signup</title>
  </head>
  <body>
    <?php require 'partials/_nav.php'?>
    <?php
    if($showAlert){
   echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>success</strong> your account is now created you can login 
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> ';  
    }

    if($showError){
      echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
     <strong>Error!</strong>'.$showError.'
     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
   </div> ';  
       }
    ?>
    <div class="container"  style="display: grid; text-align: center;">
        <h1 class="text-center">signup to our website</h1>
  <form action="signup.php" method = "post">
  <div class="mb-3 col-md-6">
    <label for="username" class="form-label">username</label>
    <input type="text" class="form-control" id="exampleInputEmail1" name = "username" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
  </div>
  <div class="mb-3 col-md-6">
    <label for="password" class="form-label">Password</label>
    <input type="password" class="form-control" id="password" name="password">
  </div>
 <div class="mb-3 col-md-6">
  <label for="cPassword" class="form-label">Confirm Password</label>
    <input type="password" class="form-control" id="cPassword" name="cPassword">
  </div>
 
  <button type="submit" class="btn btn-primary">Signup</button>
</form>
 </div>

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/js/bootstrap.bundle.min.js" integrity="sha384-YUe2LzesAfftltw+PEaao2tjU/QATaW/rOitAq67e0CT0Zi2VVRL0oC4+gAaeBKu" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/js/bootstrap.min.js" integrity="sha384-Re460s1NeyAhufAM5JwfIGWosokaQ7CH15ti6W5Y4wC/m4eJ5opJ2ivohxVM05Wd" crossorigin="anonymous"></script>
    
  </body>
</html>