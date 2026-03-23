<?php
require_once 'db.php';
require_once 'auth.php'; // Starts session and checks login

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$user_reg = $_SESSION['user_reg']; // Session already started

$query = "SELECT id, student_name, registration_no, department, date_of_submission FROM field_reports WHERE registration_no = ?";
$params = [$user_reg];

if (!empty($search)) {
    $query .= " AND (student_name LIKE ? OR registration_no LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$query .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Field Reports Management</title>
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

        .page-header h1 {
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
        .btn-outline-primary {
            border-color: var(--primary-light);
            color: var(--primary);
        }
        .btn-outline-primary:hover {
            background: var(--primary);
            border-color: var(--primary);
        }
        .btn-outline-success {
            border-color: #10b981;
            color: #10b981;
        }
        .btn-outline-success:hover {
            background: #10b981;
            border-color: #10b981;
        }
        .btn-outline-danger {
            border-color: #ef4444;
            color: #ef4444;
        }
        .btn-outline-danger:hover {
            background: #ef4444;
            border-color: #ef4444;
        }
        .btn-accent {
            background: var(--accent);
            border: none;
            color: #2d2d2d;
            font-weight: 500;
        }
        .btn-accent:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(255,179,71,0.3);
        }

        /* Search form */
        .search-input {
            border-radius: 2rem;
            border: 1px solid #e2e8f0;
            padding: 0.5rem 1.2rem;
            transition: var(--transition);
        }
        .search-input:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(44,62,102,0.2);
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
            <!-- Header with welcome and logout -->
            <div class="page-header d-flex flex-wrap justify-content-between align-items-center">
                <h1><i class="fas fa-clipboard-list me-2"></i>Field Reports Management</h1>
                <div class="d-flex align-items-center gap-3">
                    <div class="welcome-badge">
                        <i class="fas fa-user-circle me-1"></i>
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?> 
                        <span class="text-muted">(<?php echo $_SESSION['user_reg']; ?>)</span>
                    </div>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </a>
                </div>
            </div>

            <!-- Action buttons and search -->
            <div class="row mb-4 g-3">
                <div class="col-md-6 d-flex gap-2">
                    <a href="create.php" class="btn btn-primary rounded-pill">
                        <i class="fas fa-plus me-1"></i> Add New Report
                    </a>
                    <a href="daily_work.php" class="btn btn-accent rounded-pill">
                        <i class="fas fa-calendar-day me-1"></i> Daily Work Log
                    </a>
                </div>
                <div class="col-md-6">
                    <form method="GET" class="d-flex gap-2">
                        <div class="flex-grow-1">
                            <input type="text" name="search" class="form-control search-input" 
                                   placeholder="Search by student name or registration..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <button type="submit" class="btn btn-outline-success rounded-pill px-4">
                            <i class="fas fa-search me-1"></i> Search
                        </button>
                        <?php if(!empty($search)): ?>
                            <a href="index1.php" class="btn btn-outline-secondary rounded-pill px-3">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Reports table -->
            <div class="table-responsive">
                <table class="table custom-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Department</th>
                            <th>Registration No</th>
                            <th>Date of Submission</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($reports) > 0): ?>
                            <?php foreach($reports as $report): ?>
                                <tr>
                                    <td><?php echo $report['id']; ?></td>
                                    <td class="fw-semibold"><?php echo htmlspecialchars($report['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($report['department']); ?></td>
                                    <td><span class="badge bg-light text-dark px-3 py-2 rounded-pill"><?php echo htmlspecialchars($report['registration_no']); ?></span></td>
                                    <td><?php echo date('d M Y', strtotime($report['date_of_submission'])); ?></td>
                                    <td class="action-buttons">
                                        <a href="view.php?id=<?php echo $report['id']; ?>" class="btn btn-sm btn-info rounded-pill">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="edit.php?id=<?php echo $report['id']; ?>" class="btn btn-sm btn-warning rounded-pill">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="delete.php?id=<?php echo $report['id']; ?>" class="btn btn-sm btn-danger rounded-pill" 
                                           onclick="return confirm('Are you sure you want to delete this report?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center p-5">
                                    <div class="empty-state">
                                        <i class="fas fa-folder-open fa-3x mb-3 text-muted"></i>
                                        <h5>No reports found</h5>
                                        <p class="mb-0">Try adjusting your search or create a new report.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>