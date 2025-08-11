<?php if(isset($_SESSION['loggedin']) && $_SESSION['username'] === 'admin'): ?>
    <a href="/ftca/admin.php">Admin Panel</a>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="/ftca/login">My Login System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/ftca/Home_page/index.html">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/ftca/login/login.php">Login</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/ftca/login/signup.php">signup</a>
        </li>

       
       
        
      </ul>
     
    </div>
  </div>
</nav>
    
</body>
</html>