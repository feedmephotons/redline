<?php
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

// Load submissions
$submissions_file = 'submissions/submissions.json';
$submissions = [];
if (file_exists($submissions_file)) {
    $submissions = json_decode(file_get_contents($submissions_file), true) ?: [];
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $id = $_POST['id'] ?? '';
    $status = $_POST['status'] ?? '';
    
    // Update submission status
    foreach ($submissions as &$submission) {
        if ($submission['id'] === $id) {
            $submission['status'] = $status;
            $submission['updated_at'] = date('Y-m-d H:i:s');
            break;
        }
    }
    
    // Save updated submissions
    file_put_contents($submissions_file, json_encode($submissions, JSON_PRETTY_PRINT));
    
    header('Location: submissions.php');
    exit;
}

// Handle delete
if (isset($_GET['delete']) && isset($_GET['confirm'])) {
    $id = $_GET['delete'];
    
    // Remove submission
    $submissions = array_filter($submissions, function($sub) use ($id) {
        return $sub['id'] !== $id;
    });
    
    // Re-index array
    $submissions = array_values($submissions);
    
    // Save updated submissions
    file_put_contents($submissions_file, json_encode($submissions, JSON_PRETTY_PRINT));
    
    header('Location: submissions.php');
    exit;
}

// Filter submissions
$filter = $_GET['filter'] ?? 'all';
$filtered_submissions = $submissions;

if ($filter !== 'all') {
    $filtered_submissions = array_filter($submissions, function($sub) use ($filter) {
        return $sub['status'] === $filter;
    });
}

// Pagination
$per_page = 20;
$page = max(1, intval($_GET['page'] ?? 1));
$total = count($filtered_submissions);
$pages = ceil($total / $per_page);
$offset = ($page - 1) * $per_page;

$page_submissions = array_slice($filtered_submissions, $offset, $per_page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submissions - Redline Demolition</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800;900&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .logo img {
            height: 40px;
        }
        
        h1 {
            font-family: 'Archivo', sans-serif;
            font-size: 24px;
            text-transform: uppercase;
        }
        
        .nav-links {
            display: flex;
            gap: 20px;
        }
        
        .nav-links a {
            color: #a60000;
            text-decoration: none;
            font-weight: 600;
        }
        
        .nav-links a:hover {
            text-decoration: underline;
        }
        
        .filters {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }
        
        .filter-btn {
            padding: 8px 16px;
            border: 2px solid #ddd;
            background: white;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .filter-btn:hover {
            border-color: #a60000;
            color: #a60000;
        }
        
        .filter-btn.active {
            background: #a60000;
            color: white;
            border-color: #a60000;
        }
        
        .submissions-table {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #000;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        tr:hover {
            background: #f9f9f9;
        }
        
        .status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-new {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .status-contacted {
            background: #fff3e0;
            color: #f57c00;
        }
        
        .status-completed {
            background: #e8f5e9;
            color: #388e3c;
        }
        
        .status-archived {
            background: #f5f5f5;
            color: #666;
        }
        
        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .action-select {
            padding: 4px 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 12px;
        }
        
        .btn-small {
            padding: 4px 12px;
            background: #a60000;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-small:hover {
            background: #8b0000;
        }
        
        .btn-delete {
            background: #dc3545;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .pagination {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        
        .page-link {
            padding: 8px 12px;
            background: white;
            border: 1px solid #ddd;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
        }
        
        .page-link:hover {
            border-color: #a60000;
            color: #a60000;
        }
        
        .page-link.active {
            background: #a60000;
            color: white;
            border-color: #a60000;
        }
        
        .empty {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .details {
            font-size: 12px;
            color: #666;
        }
        
        .message {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        @media (max-width: 768px) {
            table {
                font-size: 14px;
            }
            
            th, td {
                padding: 10px;
            }
            
            .hide-mobile {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div style="display: flex; align-items: center; gap: 20px;">
            <div class="logo">
                <img src="images/redline_demolition_logo.webp" alt="Redline Demolition">
            </div>
            <h1>Form Submissions</h1>
        </div>
        <div class="nav-links">
            <a href="admin.php">Settings</a>
            <a href="test-email.php">Test Email</a>
            <a href="index.html">View Site</a>
            <a href="admin.php?logout">Logout</a>
        </div>
    </div>
    
    <div class="filters">
        <strong>Filter:</strong>
        <a href="?filter=all" class="filter-btn <?php echo $filter === 'all' ? 'active' : ''; ?>">
            All (<?php echo count($submissions); ?>)
        </a>
        <a href="?filter=new" class="filter-btn <?php echo $filter === 'new' ? 'active' : ''; ?>">
            New (<?php echo count(array_filter($submissions, function($s) { return $s['status'] === 'new'; })); ?>)
        </a>
        <a href="?filter=contacted" class="filter-btn <?php echo $filter === 'contacted' ? 'active' : ''; ?>">
            Contacted (<?php echo count(array_filter($submissions, function($s) { return $s['status'] === 'contacted'; })); ?>)
        </a>
        <a href="?filter=completed" class="filter-btn <?php echo $filter === 'completed' ? 'active' : ''; ?>">
            Completed (<?php echo count(array_filter($submissions, function($s) { return $s['status'] === 'completed'; })); ?>)
        </a>
        <a href="?filter=archived" class="filter-btn <?php echo $filter === 'archived' ? 'active' : ''; ?>">
            Archived (<?php echo count(array_filter($submissions, function($s) { return $s['status'] === 'archived'; })); ?>)
        </a>
    </div>
    
    <div class="submissions-table">
        <?php if (empty($page_submissions)): ?>
            <div class="empty">
                <p>No submissions found.</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th class="hide-mobile">Service</th>
                        <th class="hide-mobile">Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($page_submissions as $submission): ?>
                        <tr>
                            <td>
                                <?php echo date('M j, Y', strtotime($submission['timestamp'])); ?><br>
                                <span class="details"><?php echo date('g:i A', strtotime($submission['timestamp'])); ?></span>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($submission['name']); ?></strong><br>
                                <?php if (!empty($submission['company'])): ?>
                                    <span class="details"><?php echo htmlspecialchars($submission['company']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="mailto:<?php echo htmlspecialchars($submission['email']); ?>" style="color: #a60000;">
                                    <?php echo htmlspecialchars($submission['email']); ?>
                                </a><br>
                                <span class="details"><?php echo htmlspecialchars($submission['phone']); ?></span>
                            </td>
                            <td class="hide-mobile">
                                <?php echo htmlspecialchars($submission['service']); ?><br>
                                <span class="details"><?php echo htmlspecialchars($submission['location']); ?></span>
                            </td>
                            <td class="hide-mobile">
                                <div class="message" title="<?php echo htmlspecialchars($submission['message']); ?>">
                                    <?php echo htmlspecialchars($submission['message']); ?>
                                </div>
                            </td>
                            <td>
                                <span class="status status-<?php echo $submission['status']; ?>">
                                    <?php echo $submission['status']; ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" style="display: inline-block;">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="id" value="<?php echo $submission['id']; ?>">
                                    <select name="status" class="action-select" onchange="this.form.submit()">
                                        <option value="new" <?php echo $submission['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                        <option value="contacted" <?php echo $submission['status'] === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                        <option value="completed" <?php echo $submission['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="archived" <?php echo $submission['status'] === 'archived' ? 'selected' : ''; ?>>Archived</option>
                                    </select>
                                </form>
                                <a href="?delete=<?php echo $submission['id']; ?>&confirm=1" 
                                   class="btn-small btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this submission?')">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    
    <?php if ($pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?filter=<?php echo $filter; ?>&page=<?php echo $page - 1; ?>" class="page-link">← Previous</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <?php if ($i == 1 || $i == $pages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                    <a href="?filter=<?php echo $filter; ?>&page=<?php echo $i; ?>" 
                       class="page-link <?php echo $i === $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                    <span class="page-link">...</span>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $pages): ?>
                <a href="?filter=<?php echo $filter; ?>&page=<?php echo $page + 1; ?>" class="page-link">Next →</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</body>
</html>