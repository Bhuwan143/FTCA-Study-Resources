<?php
require_once 'utils.php';

$courseId = $_GET['course'];

$semesters = query('SELECT * FROM semesters WHERE course_id = ?', [$courseId])->fetchAll();

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="./assets/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Semester Grid</title>
  </head>
  <body>
    <nav class="navbar">
        <div class="navcontent">
            <span class="nav-logo">FTCA</span>
            <a href="#bca">BCA</a>
            <a href="#mca">MCA</a>
            <a href="#btech">BTECH</a>
        </div>
    </nav>
    <div class="container">
      <div class="semester-grid">
        <?php foreach($semesters as $semester) : ?>
            <div class="semester">
            <h2><?php echo $semester['name'] ?> Semester</h2>
            <a href="subjects.php?semester=<?php echo $semester['id'] ?>">
                View Subjects
            </a>
            <!-- <div class="popup">
                <h3>Second Semester Details</h3>
                <p>Advanced fundamentals and specialized topics.</p>
            </div> -->
            </div>
        <?php endforeach;?>

        <!-- <div class="semester">
          <h2>1st Semester</h2>
          <div class="popup">
            <h3>First Semester Details</h3>
            <a href=""
            <p>Core foundation courses and introduction to major subjects.</p>
          </div>
        </div>
        <div class="semester">
          <h2>2nd Semester</h2>
          <div class="popup">
            <h3>Second Semester Details</h3>
            <p>Advanced fundamentals and specialized topics.</p>
          </div>
        </div>
        <div class="semester">
          <h2>3rd Semester</h2>
          <div class="popup">
            <h3>Third Semester Details</h3>
            <p>In-depth study of major subjects and practical applications.</p>
          </div>
        </div>
        <div class="semester">
          <h2>4th Semester</h2>
          <div class="popup">
            <h3>Fourth Semester Details</h3>
            <p>Advanced concepts and specialized electives.</p>
          </div>
        </div>
        <div class="semester">
          <h2>5th Semester</h2>
          <div class="popup">
            <h3>Fifth Semester Details</h3>
            <p>Professional development and advanced projects.</p>
          </div>
        </div>
        <div class="semester">
          <h2>6th Semester</h2>
          <div class="popup">
            <h3>Sixth Semester Details</h3>
            <p>Final year projects and career preparation.</p>
          </div>
        </div> -->
      </div>
    </div>    
  </body>
</html>