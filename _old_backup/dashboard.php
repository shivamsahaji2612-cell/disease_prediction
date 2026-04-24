<?php
/**
 * Dashboard Page
 */
$pageTitle = 'Dashboard';
$pageDescription = 'View your prediction statistics and recent reports.';
$currentPage = 'dashboard';

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

requireLogin();

$conn = getDBConnection();
$userId = $_SESSION['user_id'];

// Get stats
$totalReports = 0;
$recentReports = [];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM reports WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$totalReports = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// Today's reports
$stmt = $conn->prepare("SELECT COUNT(*) as today FROM reports WHERE user_id = ? AND DATE(created_at) = CURDATE()");
$stmt->bind_param("i", $userId);
$stmt->execute();
$todayReports = $stmt->get_result()->fetch_assoc()['today'];
$stmt->close();

// Unique diseases predicted
$stmt = $conn->prepare("SELECT COUNT(DISTINCT result) as unique_diseases FROM reports WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$uniqueDiseases = $stmt->get_result()->fetch_assoc()['unique_diseases'];
$stmt->close();

// Most common prediction
$stmt = $conn->prepare("SELECT result, COUNT(*) as cnt FROM reports WHERE user_id = ? GROUP BY result ORDER BY cnt DESC LIMIT 1");
$stmt->bind_param("i", $userId);
$stmt->execute();
$mostCommonResult = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Recent 5 reports
$stmt = $conn->prepare("SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->bind_param("i", $userId);
$stmt->execute();
$recentReports = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-chart-line" style="color: var(--accent-primary);"></i>
            Dashboard
        </h1>
        <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>! Here's your health prediction overview.</p>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card animate-in">
                <div class="stat-icon" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                    <i class="fas fa-file-medical"></i>
                </div>
                <div class="stat-value" data-counter="<?= $totalReports ?>"><?= $totalReports ?></div>
                <div class="stat-label">Total Reports</div>
            </div>
        </div>
        
        <div class="col-6 col-md-3">
            <div class="stat-card animate-in">
                <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-value" data-counter="<?= $todayReports ?>"><?= $todayReports ?></div>
                <div class="stat-label">Today's Reports</div>
            </div>
        </div>
        
        <div class="col-6 col-md-3">
            <div class="stat-card animate-in">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <i class="fas fa-virus"></i>
                </div>
                <div class="stat-value" data-counter="<?= $uniqueDiseases ?>"><?= $uniqueDiseases ?></div>
                <div class="stat-label">Diseases Found</div>
            </div>
        </div>
        
        <div class="col-6 col-md-3">
            <div class="stat-card animate-in">
                <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-value" style="font-size: 1rem; padding-top: 0.5rem;">
                    <?= $mostCommonResult ? htmlspecialchars(substr($mostCommonResult['result'], 0, 15)) : 'N/A' ?>
                </div>
                <div class="stat-label">Most Common</div>
            </div>
        </div>
    </div>
    
    <!-- Quick Action -->
    <div class="glass-card-static mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h5 class="mb-1"><i class="fas fa-stethoscope me-2" style="color: var(--accent-primary);"></i>Quick Health Check</h5>
            <p class="text-secondary mb-0 small">Start a new symptom analysis to predict possible diseases.</p>
        </div>
        <a href="predict.php" class="btn btn-gradient">
            <i class="fas fa-plus me-2"></i>New Prediction
        </a>
    </div>
    
    <!-- Recent Reports -->
    <div class="glass-card-static mb-5">
        <h5 class="mb-3">
            <i class="fas fa-clock-rotate-left me-2" style="color: var(--accent-primary);"></i>
            Recent Reports
        </h5>
        
        <?php if (empty($recentReports)): ?>
        <div class="empty-state py-4">
            <i class="fas fa-inbox"></i>
            <h6>No reports yet</h6>
            <p>Start making predictions to see your history here.</p>
            <a href="predict.php" class="btn btn-gradient btn-sm">
                <i class="fas fa-stethoscope me-2"></i>Make First Prediction
            </a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="glass-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Symptoms</th>
                        <th>Predicted Disease</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentReports as $report): ?>
                    <tr>
                        <td style="color: var(--text-muted);"><?= $report['id'] ?></td>
                        <td>
                            <small><?= htmlspecialchars(substr($report['symptoms'], 0, 80)) ?><?= strlen($report['symptoms']) > 80 ? '...' : '' ?></small>
                        </td>
                        <td>
                            <strong style="color: var(--accent-primary);"><?= htmlspecialchars($report['result']) ?></strong>
                        </td>
                        <td style="white-space: nowrap;">
                            <?= date('d M Y', strtotime($report['created_at'])) ?><br>
                            <small class="text-secondary"><?= date('h:i A', strtotime($report['created_at'])) ?></small>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($totalReports > 5): ?>
        <div class="text-center mt-3">
            <a href="history.php" class="btn btn-glass btn-sm">
                <i class="fas fa-arrow-right me-2"></i>View All Reports
            </a>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
