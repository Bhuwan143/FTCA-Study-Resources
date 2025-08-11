
<?php
session_start();
require_once 'utils.php';

// Check if user is admin (you'll need to add an 'is_admin' column to your users table)
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['username'] !== 'admin') {
    header("Location: /login/login.php");
    exit;
}

// Handle approval/rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && isset($_POST['note_id'])) {
    $noteId = $_POST['note_id'];
    $action = $_POST['action'];
    
    if ($action === 'approve') {
        // Move file from pending to approved directory
        $note = query('SELECT * FROM notes WHERE id = ?', [$noteId])->fetch();
        if ($note) {
            $newPath = str_replace('pending_notes', 'approved_notes', $note['src_path']);
            
            // Create approved directory if it doesn't exist
            $uploadDir = 'uploads/approved_notes/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            if (rename($note['src_path'], $newPath)) {
                query(
                    'UPDATE notes SET src_path = ?, status = "approved" WHERE id = ?',
                    [$newPath, $noteId]
                );
                $message = "Note approved successfully!";
            } else {
                $message = "Error moving file!";
            }
        }
    } elseif ($action === 'reject') {
        // Delete the file and record
        $note = query('SELECT * FROM notes WHERE id = ?', [$noteId])->fetch();
        if ($note) {
            if (file_exists($note['src_path'])) {
                unlink($note['src_path']);
            }
            query('DELETE FROM notes WHERE id = ?', [$noteId]);
            $message = "Note rejected and deleted!";
        }
    }
    
    if (isset($message)) {
        echo "<script>alert('$message'); window.location.href = 'admin.php';</script>";
        exit;
    }
}

// Get pending notes
$pendingNotes = query('SELECT n.*, s.name as subject_name FROM notes n JOIN subjects s ON n.subject_id = s.id WHERE n.status = "pending" ORDER BY n.id DESC')->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Note Approvals</title>
    <link rel="stylesheet" href="./assets/style.css">
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .note-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }
        
        .note-card h3 {
            margin: 0 0 0.5rem 0;
            color: #2d3748;
        }
        
        .note-meta {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            color: #64748b;
            font-size: 0.875rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        
        .btn-approve {
            background: #10b981;
            color: white;
        }
        
        .btn-reject {
            background: #ef4444;
            color: white;
        }
        
        .btn-view {
            background: #3b82f6;
            color: white;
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
            <a href="index.php">Dashboard</a>
            <a href="admin.php">Note Approvals</a>
            <a href="/ftca/login/logout.php" style="color: red;">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <h1>Pending Note Approvals</h1>
        
        <?php if (empty($pendingNotes)): ?>
            <div class="empty-message">
                <h2>No pending notes for approval</h2>
                <p>All notes have been processed.</p>
            </div>
        <?php else: ?>
            <?php foreach ($pendingNotes as $note): ?>
                <div class="note-card">
                    <h3><?php echo htmlspecialchars($note['title']); ?></h3>
                    <div class="note-meta">
                        <span>Subject: <?php echo htmlspecialchars($note['subject_name']); ?></span>
                        <span>Unit: <?php echo htmlspecialchars($note['unit']); ?></span>
                    </div>
                    <div class="action-buttons">
                        <a href="<?php echo htmlspecialchars($note['src_path']); ?>" class="btn btn-view" target="_blank">View PDF</a>
                        <form action="" method="POST" style="display: inline;">
                            <input type="hidden" name="note_id" value="<?php echo $note['id']; ?>">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="btn btn-approve">Approve</button>
                        </form>
                        <form action="" method="POST" style="display: inline;">
                            <input type="hidden" name="note_id" value="<?php echo $note['id']; ?>">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="btn btn-reject">Reject</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>