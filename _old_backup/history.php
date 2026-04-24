<?php
/**
 * History Page - View all past reports
 */
$pageTitle = 'Report History';
$pageDescription = 'View all your past disease prediction reports.';
$currentPage = 'history';

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

requireLogin();

$conn = getDBConnection();
$userId = $_SESSION['user_id'];

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM reports WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $userId);
    $stmt->execute();
    $stmt->close();
    
    setFlash('success', 'Report deleted successfully.');
    header('Location: ' . APP_URL . '/history.php');
    exit;
}

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Get total count
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM reports WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($total / $perPage);
$stmt->close();

// Get records
$stmt = $conn->prepare("SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bind_param("iii", $userId, $perPage, $offset);
$stmt->execute();
$reports = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div class="breadcrumb-custom">
            <a href="<?= APP_URL ?>"><i class="fas fa-home"></i> Home</a>
            <span class="separator">/</span>
            <span class="current">History</span>
        </div>
        <h1><i class="fas fa-clock-rotate-left" style="color: var(--accent-primary);"></i> Report History</h1>
        <p>View and manage all your past disease prediction reports</p>
    </div>
    
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <span class="text-secondary small"><?= $total ?> total reports</span>
        <a href="predict.php" class="btn btn-gradient btn-sm">
            <i class="fas fa-plus me-2"></i>New Prediction
        </a>
    </div>
    
    <?php if (empty($reports)): ?>
    <div class="empty-state py-5">
        <i class="fas fa-inbox"></i>
        <h3>No reports yet</h3>
        <p>Start making predictions to see your history here.</p>
        <a href="predict.php" class="btn btn-gradient">
            <i class="fas fa-stethoscope me-2"></i>Make First Prediction
        </a>
    </div>
    <?php else: ?>
    <div class="table-responsive glass-card-static mb-4">
        <table class="glass-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Symptoms</th>
                    <th>Predicted Disease</th>
                    <th>Date & Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                <tr>
                    <td style="color: var(--text-muted);">#<?= $report['id'] ?></td>
                    <td style="max-width: 300px;">
                        <small><?= htmlspecialchars($report['symptoms']) ?></small>
                    </td>
                    <td>
                        <strong style="color: var(--accent-primary);">
                            <?= htmlspecialchars($report['result']) ?>
                        </strong>
                    </td>
                    <td style="white-space: nowrap;">
                        <?= date('d M Y', strtotime($report['created_at'])) ?><br>
                        <small class="text-secondary"><?= date('h:i A', strtotime($report['created_at'])) ?></small>
                    </td>
                    <td>
                        <button onclick="confirmDelete(<?= $report['id'] ?>)" 
                                class="btn btn-sm" 
                                style="background: var(--danger-bg); color: var(--danger); border: 1px solid rgba(239,68,68,0.2);"
                                title="Delete Report">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <nav>
        <ul class="pagination justify-content-center">
            <?php if ($page > 1): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?= $page - 1 ?>">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?= $page + 1 ?>">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
