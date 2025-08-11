<?php
require_once 'utils.php';

$subjectId = $_GET['subject'] ?? null;

if (!$subjectId) {
    header('Location: index.php');
    exit;
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf_file'])) {
    $file = $_FILES['pdf_file'];
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileError = $file['error'];
    
    // Validate file type
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['pdf'];
    
    if (in_array($fileExt, $allowed)) {
        if ($fileError === 0) {
            // Create uploads directory if it doesn't exist
            $uploadDir = 'uploads/question_papers/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Generate unique filename
            $newFileName = uniqid('', true) . '.' . $fileExt;
            $destination = $uploadDir . $newFileName;
            
            if (move_uploaded_file($fileTmpName, $destination)) {
                // Save file information to database
                $title = $_POST['title'] ?? $fileName;
                $year = $_POST['year'] ?? date('Y');
                
                query(
                    'INSERT INTO question_papers (subject_id, title, src_path, year) VALUES (?, ?, ?, ?)',
                    [$subjectId, $title, $destination, $year]
                );
                
                alertAndBack('Question paper uploaded successfully!');
            } else {
                alertAndBack('Error uploading file!');
            }
        } else {
            alertAndBack('Error uploading file!');
        }
    } else {
        alertAndBack('Only PDF files are allowed!');
    }
}

// Get subject details
$subject = query('SELECT * FROM subjects WHERE id = ?', [$subjectId])->fetch();

// Get question papers for this subject
$papers = query(
    'SELECT * FROM question_papers WHERE subject_id = ? ORDER BY year DESC, id DESC',
    [$subjectId]
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($subject['name']); ?> - Question Papers</title>
    <link rel="stylesheet" href="./assets/style.css">
    <style>
        .file-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .file-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .file-card h3 {
            margin: 0 0 0.5rem 0;
            color: #2d3748;
        }
        
        .file-card .year {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            background: #fef3c7;
            color: #92400e;
            border-radius: 4px;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        
        .upload-form {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        
        .form-group input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .btn {
            background: #3b82f6;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .btn:hover {
            background: #2563eb;
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: #3b82f6;
            text-decoration: none;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .empty-message {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            color: #718096;
        }
    </style>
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
        <a href="javascript:history.back()" class="back-link">← Back to Subjects</a>
        
        <header>
            <h1><?php echo htmlspecialchars($subject['name']); ?> - Question Papers</h1>
        </header>
        
        <div class="upload-form">
            <h2>Upload New Question Paper</h2>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="year">Year</label>
                    <input type="number" id="year" name="year" min="2000" max="<?php echo date('Y'); ?>" value="<?php echo date('Y'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="pdf_file">PDF File</label>
                    <input type="file" id="pdf_file" name="pdf_file" accept=".pdf" required>
                </div>
                
                <button type="submit" class="btn">Upload Question Paper</button>
            </form>
        </div>
        
        <?php if (empty($papers)): ?>
            <div class="empty-message">
                <h2>No question papers available yet</h2>
                <p>Check back later for updates.</p>
            </div>
        <?php else: ?>
            <div class="file-grid">
                <?php foreach ($papers as $paper): ?>
                    <div class="file-card">
                        <h3><?php echo htmlspecialchars($paper['title']); ?></h3>
                        <span class="year"><?php echo htmlspecialchars($paper['year']); ?></span>
                        <a href="<?php echo htmlspecialchars($paper['src_path']); ?>" class="btn" target="_blank">
                            View PDF
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html> 