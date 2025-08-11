<?php
// upload_notes.php
require_once 'utils.php';

// Check if user is logged in (add your authentication logic here)
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$subjectId = $_GET['subject'] ?? null;
$type = $_GET['type'] ?? 'notes';

if (!$subjectId) {
    header('Location: index.php');
    exit;
}

// Get subject details
$subject = query('SELECT * FROM subjects WHERE id = ?', [$subjectId])->fetch();

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['note_file'])) {
    $title = $_POST['title'] ?? '';
    $file = $_FILES['note_file'];
    
    // Validate input
    if (empty($title)) {
        $error = "Title is required";
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $error = "File upload error: " . $file['error'];
    } else {
        // Check file type (only allow PDF)
        $allowedTypes = ['application/pdf'];
        if (!in_array($file['type'], $allowedTypes)) {
            $error = "Only PDF files are allowed";
        } else {
            // Create upload directory if it doesn't exist
            $uploadDir = 'uploads/notes/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $extension;
            $destination = $uploadDir . $filename;
            
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                // Save to database
                query(
                    'INSERT INTO subject_files (subject_id, file_type, title, file_path) VALUES (?, ?, ?, ?)',
                    [$subjectId, $type, $title, $destination]
                );
                $success = "File uploaded successfully!";
            } else {
                $error = "Failed to move uploaded file";
            }
        }
    }
}

// Get files for this subject and type
$files = query(
    'SELECT * FROM subject_files WHERE subject_id = ? AND file_type = ? ORDER BY created_at DESC',
    [$subjectId, $type]
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($subject['name']); ?> - Upload <?php echo ucfirst($type); ?></title>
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
            position: relative;
        }
        
        .file-card h3 {
            margin: 0 0 0.5rem 0;
            color: #2d3748;
        }
        
        .file-card p {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .file-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .view-btn, .delete-btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .view-btn {
            background: #3b82f6;
        }
        
        .view-btn:hover {
            background: #2563eb;
        }
        
        .delete-btn {
            background: #ef4444;
        }
        
        .delete-btn:hover {
            background: #dc2626;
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
        
        .upload-form {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #374151;
        }
        
        .form-control {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .btn-primary {
            background: #3b82f6;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #2563eb;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #b91c1c;
        }
        
        .table-container {
            overflow-x: auto;
            margin-top: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .files-table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }
        
        .files-table th, .files-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .files-table th {
            background-color: #f3f4f6;
            font-weight: 600;
            color: #374151;
        }
        
        .files-table tbody tr:hover {
            background-color: #f9fafb;
        }
        
        .files-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .file-actions {
            display: flex;
            gap: 0.5rem;
            justify-content: flex-end;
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
        <a href="subjects.php?semester=<?php echo $subject['semester_id']; ?>" class="back-link">← Back to Subjects</a>
        
        <header>
            <h1><?php echo htmlspecialchars($subject['name']); ?> - Upload <?php echo ucfirst($type); ?></h1>
        </header>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <div class="upload-form">
            <h2>Upload New <?php echo ucfirst($type); ?></h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="note_file">PDF File</label>
                    <input type="file" id="note_file" name="note_file" class="form-control" accept=".pdf" required>
                </div>
                
                <button type="submit" class="btn-primary">Upload</button>
            </form>
        </div>
        
        <h2>Existing <?php echo ucfirst($type); ?></h2>
        
        <?php if (empty($files)): ?>
            <div class="empty-message">
                <h2>No <?php echo ucfirst($type); ?> available yet</h2>
                <p>Upload the first one using the form above.</p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table class="files-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Upload Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($files as $file): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($file['title']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($file['created_at'])); ?></td>
                                <td class="file-actions">
                                    <a href="<?php echo htmlspecialchars($file['file_path']); ?>" class="view-btn" target="_blank">
                                        View PDF
                                    </a>
                                    <form method="POST" action="delete_file.php" onsubmit="return confirm('Are you sure you want to delete this file?');" style="display: inline;">
                                        <input type="hidden" name="file_id" value="<?php echo $file['id']; ?>">
                                        <input type="hidden" name="file_path" value="<?php echo $file['file_path']; ?>">
                                        <button type="submit" class="delete-btn">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>