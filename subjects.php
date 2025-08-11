<?php
require_once 'utils.php';

$semesterId = $_GET['semester'];

$subjects = query('SELECT * FROM subjects WHERE semester_id = ?', [$semesterId])->fetchAll();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Subjects</title>
    <link rel="stylesheet" href="./assets/style.css">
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
        <header>
            <h1>Academic Subjects</h1>
        </header>

        <div class="subjects-grid">
            <?php foreach($subjects as $subject) : ?>
                <div class="subject-card">
                    <div class="subject-name"><?php echo $subject['name'] ?></div>
                    <div class="subject-links">
                        <a href="notes.php?subject=<?php echo $subject['id'] ?>" class="link-btn notes">Notes</a>
                        <a href="question_papers.php?subject=<?php echo $subject['id'] ?>" class="link-btn pyq">PYQ</a>
                    </div>
                </div>
            <?php endforeach; ?>
            <!-- <div class="subject-card">Mathematics</div>
            <div class="subject-card">Science</div>
            <div class="subject-card">Computer Science</div>
            <div class="subject-card">Literature</div>
            <div class="subject-card">Arts</div>
            <div class="subject-card">Geography</div>
            <div class="subject-card">Music</div>
            <div class="subject-card">Physical Education</div> -->
        </div>
        <div class="notes_pyq_card">
            <?php foreach($subjects as $subject) : ?>
                
                <?php endforeach; ?>
        </div>
    </div>
    <style>
        .subject-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 150px;
        }
        
        .subject-name {
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }
        
        .subject-links {
            display: flex;
            gap: 0.5rem;
            margin-top: auto;
        }
        
        .link-btn {
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .link-btn.notes {
            background: #e5e7eb;
            color: #374151;
        }
        
        .link-btn.pyq {
            background: #fef3c7;
            color: #92400e;
        }
        
        .link-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    </style>
</body>
</html>