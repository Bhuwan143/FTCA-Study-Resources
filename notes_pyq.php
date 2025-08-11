<?php
require_once 'utils.php';

$subjectId = $_GET['subject'] ?? null;
$type = $_GET['type'] ?? 'notes';

if (!$subjectId) {
    header('Location: index.php');
    exit;
}

// Get subject details
$subject = query('SELECT * FROM subjects WHERE id = ?', [$subjectId])->fetch();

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
    <title><?php echo htmlspecialchars($subject['name']); ?> - <?php echo strtoupper($type); ?></title>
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
        
        .file-card p {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .view-btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s ease;
        }
        
        .view-btn:hover {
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
            <h1><?php echo htmlspecialchars($subject['name']); ?> - <?php echo strtoupper($type); ?></h1>
        </header>
        
        <?php if (empty($files)): ?>
            <div class="empty-message">
                <h2>No <?php echo strtoupper($type); ?> available yet</h2>
                <p>Check back later for updates.</p>
            </div>
        <?php else: ?>
            <div class="file-grid">
                <?php foreach ($files as $file): ?>
                    <div class="file-card">
                        <h3><?php echo htmlspecialchars($file['title']); ?></h3>
                        <p>Uploaded: <?php echo date('M d, Y', strtotime($file['created_at'])); ?></p>
                        <a href="<?php echo htmlspecialchars($file['file_path']); ?>" class="view-btn" target="_blank">
                            View PDF
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html> 