<?php
require_once 'db.php';
require_once 'auth.php';

$user_reg = $_SESSION['user_reg'];
$user_role = $_SESSION['user_role'];

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Count total records
if ($user_role === 'admin') {
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM daily_work");
    $countStmt->execute();
} else {
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM daily_work WHERE registration_no = ?");
    $countStmt->execute([$user_reg]);
}
$total = $countStmt->fetchColumn();
$totalPages = ceil($total / $limit);

// Fetch records
if ($user_role === 'admin') {
    $stmt = $pdo->prepare("SELECT * FROM daily_work ORDER BY work_date DESC LIMIT ? OFFSET ?");
    $stmt->bindParam(1, $limit, PDO::PARAM_INT);
    $stmt->bindParam(2, $offset, PDO::PARAM_INT);
} else {
    $stmt = $pdo->prepare("SELECT * FROM daily_work WHERE registration_no = ? ORDER BY work_date DESC LIMIT ? OFFSET ?");
    $stmt->bindParam(1, $user_reg, PDO::PARAM_STR);
    $stmt->bindParam(2, $limit, PDO::PARAM_INT);
    $stmt->bindParam(3, $offset, PDO::PARAM_INT);
}
$stmt->execute();
$entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Work Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #1e2a47;
            --primary: #2c3e66;
            --primary-light: #3e5a8c;
            --accent: #ffb347;
            --accent-hover: #ff9f1a;
            --gray-bg: #f8fafc;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
            --transition: all 0.2s ease;
        }

        body {
            background: linear-gradient(135deg, #f5f7fc 0%, #eef2f9 100%);
            font-family: 'Inter', sans-serif;
            padding-top: 1.5rem;
            padding-bottom: 3rem;
        }

        .main-container {
            background: white;
            border-radius: 1.5rem;
            box-shadow: var(--card-shadow);
            padding: 2rem;
            transition: var(--transition);
        }

        /* Header area */
        .page-header {
            border-bottom: 2px solid rgba(44, 62, 102, 0.1);
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }

        .page-header h2 {
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 1.85rem;
            margin: 0;
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-light));
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .welcome-badge {
            background: var(--gray-bg);
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--primary);
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            border: none;
            padding: 0.5rem 1.2rem;
            font-weight: 500;
            transition: var(--transition);
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            background: linear-gradient(90deg, var(--primary-light), var(--primary));
            box-shadow: 0 4px 12px rgba(44,62,102,0.2);
        }
        .btn-outline-secondary {
            border-color: #cbd5e1;
            color: #475569;
        }
        .btn-outline-secondary:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #1e293b;
        }
        .btn-outline-danger {
            border-color: #ef4444;
            color: #ef4444;
        }
        .btn-outline-danger:hover {
            background: #ef4444;
            border-color: #ef4444;
        }

        /* Table styling */
        .custom-table {
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0,0,0,0.03);
        }
        .custom-table thead {
            background: var(--primary-dark);
            color: white;
        }
        .custom-table thead th {
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 1rem 0.75rem;
            border-bottom: none;
        }
        .custom-table tbody tr {
            transition: var(--transition);
            border-bottom: 1px solid #edf2f7;
        }
        .custom-table tbody tr:hover {
            background-color: #fefce8;
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .custom-table tbody td {
            vertical-align: middle;
            padding: 1rem 0.75rem;
            color: #1e293b;
        }
        .action-buttons .btn {
            margin: 0 0.2rem;
            border-radius: 2rem;
            padding: 0.25rem 0.8rem;
            font-size: 0.75rem;
            font-weight: 500;
            transition: var(--transition);
        }
        .action-buttons .btn-info {
            background: #0e7b9e;
            border-color: #0e7b9e;
            color: white;
        }
        .action-buttons .btn-info:hover {
            background: #0b5e7a;
            transform: translateY(-1px);
        }
        .action-buttons .btn-warning {
            background: #f59e0b;
            border-color: #f59e0b;
            color: white;
        }
        .action-buttons .btn-warning:hover {
            background: #d97706;
        }
        .action-buttons .btn-danger {
            background: #ef4444;
            border-color: #ef4444;
        }
        .action-buttons .btn-danger:hover {
            background: #dc2626;
        }

        /* Empty state */
        .empty-state {
            background: var(--gray-bg);
            border-radius: 1rem;
            padding: 3rem;
            text-align: center;
            color: #64748b;
        }

        /* Pagination */
        .pagination {
            gap: 0.3rem;
        }
        .page-item .page-link {
            border-radius: 2rem;
            padding: 0.5rem 1rem;
            color: var(--primary);
            border: 1px solid #e2e8f0;
            transition: var(--transition);
        }
        .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }
        .page-item .page-link:hover {
            background: var(--primary-light);
            border-color: var(--primary-light);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                padding: 1rem;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            .action-buttons .btn {
                margin-bottom: 0.3rem;
                display: inline-block;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="main-container">
            <!-- Header with welcome and navigation -->
            <div class="page-header d-flex flex-wrap justify-content-between align-items-center">
                <h2><i class="fas fa-calendar-day me-2"></i>Daily Work Log</h2>
                <div class="d-flex align-items-center gap-3">
                    <div class="welcome-badge">
                        <i class="fas fa-user-circle me-1"></i>
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </div>
                    <a href="index1.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="fas fa-arrow-left me-1"></i> Back to Reports
                    </a>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </a>
                </div>
            </div>

            <!-- Add New Entry button -->
            <div class="mb-4">
                <a href="daily_work_add.php" class="btn btn-primary rounded-pill">
                    <i class="fas fa-plus me-1"></i> Add New Daily Entry
                </a>
            </div>

            <!-- Daily work entries table -->
            <div class="table-responsive">
                <table class="table custom-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Activities Done</th>
                            <th>New Skills Learnt</th>
                            <th>Supervisor</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($entries) > 0): ?>
                            <?php foreach($entries as $entry): ?>
                                <tr>
                                    <td><?php echo $entry['id']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($entry['work_date'])); ?></td>
                                    <td><?php echo htmlspecialchars(substr($entry['activities_done'], 0, 60)) . (strlen($entry['activities_done']) > 60 ? '...' : ''); ?></td>
                                    <td><?php echo htmlspecialchars(substr($entry['new_skills_learnt'], 0, 60)) . (strlen($entry['new_skills_learnt']) > 60 ? '...' : ''); ?></td>
                                    <td><?php echo htmlspecialchars($entry['supervisor_name']); ?></td>
                                    <td class="action-buttons">
                                        <a href="daily_work_view.php?id=<?php echo $entry['id']; ?>" class="btn btn-sm btn-info rounded-pill">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="daily_work_edit.php?id=<?php echo $entry['id']; ?>" class="btn btn-sm btn-warning rounded-pill">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="daily_work_delete.php?id=<?php echo $entry['id']; ?>" class="btn btn-sm btn-danger rounded-pill" 
                                           onclick="return confirm('Delete this entry?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center p-5">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-day fa-3x mb-3 text-muted"></i>
                                        <h5>No daily work entries found</h5>
                                        <p class="mb-0">Start by adding your first daily entry.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($totalPages > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center flex-wrap">
                    <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php if($i == $page) echo 'active'; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>