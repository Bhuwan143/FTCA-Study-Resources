<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin']!=true){
    header("Location: /login/login.php");
    exit;
}
require_once 'utils.php';

$courses = query("SELECT * FROM courses")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FTCA Programs</title>
    <link rel="stylesheet" href="./assets/style.css">
    <title>Welcome - <?php echo $_SESSION['username']; ?></title>
</head>
<body>
    <!-- Navigation Bar -->
   <!-- <nav class="nav-bar">
        <img src="FTCA.img_.jpg" alt="" srcset="">
        <div class="nav-content">
            <span class="nav-logo">FTCA</span>
            <a href="semester.html">BCA</a>
            <a href="#mca">MCA</a>
            <a href="#btech">BTECH</a>
        </div>
    </nav>-->
    <nav class="nav-bar">
    <img src="FTCA.img_.jpg" alt="" srcset="">
    <div class="nav-content">
        <span class="nav-logo">FTCA</span>
        <a href="semester.html">BCA</a>
        <a href="#mca">MCA</a>
        <a href="#btech">BTECH</a>

        <!-- Show username and logout -->
        <span style="margin-left: 20px;">👋 Hi, <?php echo $_SESSION['username']; ?></span>
        <a href="/ftca/login/logout.php" style="margin-left: 10px; color: red;">Logout</a>
    </div>
</nav>


    <!-- Main Content -->
    <main>
        <div class="cards-container">
            <?php foreach ($courses as $course) : ?>
                <div class="card-content purple-gradient">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    <h2><?php echo $course['short_name'] ?></h2>
                    <p><?php echo $course['name'] ?></p>
                    <a href="semester.php?course=<?php echo $course['id'] ?>">
                        Learn More
                    </a>
                </div>
            <?php endforeach; ?>

            <!-- BCA Card -->
            <!-- <div class="card" id="bca">
                <div class="card-content blue-gradient">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 16 4-4-4-4"/><path d="m6 8-4 4 4 4"/><path d="m14.5 4-5 16"/></svg>
                    <h2>BCA</h2>
                    <p>Bachelor of Computer Applications</p>
                    <a href="semester.html">
                        <button>Learn More</button>
                    </a>
                    
                </div>
            </div> -->

            <!-- MCA Card -->
            <!-- <div class="card" id="mca">
                <div class="card-content purple-gradient">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    <h2>MCA</h2>
                    <p>Master of Computer Applications</p>
                    <button>Learn More</button>
                </div>
            </div> -->

            <!-- BTECH Card -->
            <!-- <div class="card" id="btech">
                <div class="card-content red-gradient">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 2v2"/><path d="M15 2v2"/><path d="M9 20v2"/><path d="M15 20v2"/><path d="M20 9h2"/><path d="M20 14h2"/><path d="M2 9h2"/><path d="M2 14h2"/></svg>
                    <h2>BTECH</h2>
                    <p>Bachelor of Technology</p>
                    <button>Learn More</button>
                </div>
            </div> -->
        </div>
    </main>
    <?php if (isset($_SESSION['show_welcome']) && $_SESSION['show_welcome']): ?>
    <script>
        alert("Welcome, <?php echo $_SESSION['username']; ?>!");
    </script>
    <?php $_SESSION['show_welcome'] = false; // Only show once ?>
<?php endif; ?>

</body>
</html>