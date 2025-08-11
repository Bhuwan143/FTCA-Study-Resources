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
    $unit = $_POST['unit'] ?? null;
    
    // Validate file type
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['pdf'];
    
    if (in_array($fileExt, $allowed) && $unit) {
        if ($fileError === 0) {
            // Create uploads directory if it doesn't exist
            $uploadDir = 'uploads/pending_notes/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Generate unique filename
            $newFileName = uniqid('', true) . '.' . $fileExt;
            $destination = $uploadDir . $newFileName;
            
            if (move_uploaded_file($fileTmpName, $destination)) {
                // Save file information to database with pending status
                $title = $_POST['title'] ?? $fileName;
                
                query(
                    'INSERT INTO notes (subject_id, title, src_path, unit, status) VALUES (?, ?, ?, ?, "pending")',
                    [$subjectId, $title, $destination, $unit]
                );
                
                // Redirect to subject_files.php instead of going back
                alertAndRedirect('Note submitted for admin approval!', "subject_files.php?subject=$subjectId&type=notes");
            } else {
                alertAndBack('Error uploading file!');
            }
        } else {
            alertAndBack('Error uploading file!');
        }
    } else {
        alertAndBack('Only PDF files are allowed and unit must be selected!');
    }
}

// Get subject details
$subject = query('SELECT * FROM subjects WHERE id = ?', [$subjectId])->fetch();

// Get approved notes for this subject grouped by unit
$notesByUnit = [];
$notes = query(
    'SELECT * FROM notes WHERE subject_id = ? AND status = "approved" ORDER BY unit ASC, id DESC',
    [$subjectId]
)->fetchAll();

foreach ($notes as $note) {
    $notesByUnit[$note['unit']][] = $note;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($subject['name']); ?> - Notes</title>
    <link rel="stylesheet" href="./assets/style.css">
    <style>
        .unit-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .unit-card {
            position: relative;
            width: 200px;
            height: 120px;
            background: #3b82f6;
            color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .unit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .unit-card h3 {
            margin: 0;
            font-size: 1.2rem;
        }
        
        .upload-form {
        position: absolute;
         top: 137px;
        left: -16%;
        margin-left: -2rem;
        background: white;
        padding: 2.5rem;
        border-radius: 45px;
        box-shadow: 0 40px 61px rgba(13, 4, 146, 0.6);
        width: 300px;
        display: none;
        z-index: 10;
}
        
        
        .unit-card.active .upload-form {
            display: block;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color:rgb(18, 79, 177);
        }
        
        .form-group input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 55px;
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
        
        .unit-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            background: #e5e7eb;
            color: #374151;
            border-radius: 4px;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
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
            <h1><?php echo htmlspecialchars($subject['name']); ?> - Notes</h1>
        </header>
        
        <h2>Units</h2>
        <div class="unit-container">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="unit-card" onclick="toggleUploadForm(this)">
                    <h3>Unit <?php echo $i; ?></h3>
                    <div class="upload-form">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="unit" value="<?php echo $i; ?>">
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" id="title" name="title" required>
                            </div>
                            
                            <div class="form-group"></div>
                                <label for="pdf_file">PDF File</label>
                                <input type="file" id="pdf_file" name="pdf_file" accept=".pdf" required>
                            </div>
                            
                            <button type="submit" class="btn">Upload Note</button>
                        </form>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
        
        <h2>Approved Notes</h2>
        <?php if (empty($notes)): ?>
            <div class="empty-message">
                <h2>No notes available yet</h2>
                <p>Check back later for updates.</p>
            </div>
        <?php else: ?>
            <?php foreach ($notesByUnit as $unit => $unitNotes): ?>
                <h3>Unit <?php echo $unit; ?></h3>
                <div class="file-grid">
                    <?php foreach ($unitNotes as $note): ?>
                        <div class="file-card">
                            <span class="unit-badge">Unit <?php echo $note['unit']; ?></span>
                            <h3><?php echo htmlspecialchars($note['title']); ?></h3>
                            <a href="<?php echo htmlspecialchars($note['src_path']); ?>" class="btn" target="_blank">
                                View PDF
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <script>
        function toggleUploadForm(card) {
            // Close all other open forms
            document.querySelectorAll('.unit-card').forEach(el => {
                if (el !== card) el.classList.remove('active');
            });
            
            // Toggle current card
            card.classList.toggle('active');
        }
    </script>
</body>
</html>