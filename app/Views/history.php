<div class="container">
    <div class="page-header">
        <div class="breadcrumb-custom">
            <a href="<?= base_url('/') ?>"><i class="fas fa-home"></i> Home</a>
            <span class="separator">/</span>
            <span class="current">History</span>
        </div>
        <h1><i class="fas fa-clock-rotate-left" style="color: var(--accent-primary);"></i> Report History</h1>
        <p>View and manage all your past disease prediction reports</p>
    </div>
    
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <span class="text-secondary small"><?= $total ?> total reports</span>
        <a href="<?= base_url('predict') ?>" class="btn btn-gradient btn-sm">
            <i class="fas fa-plus me-2"></i>New Prediction
        </a>
    </div>
    
    <?php if (empty($reports)): ?>
    <div class="empty-state py-5">
        <i class="fas fa-inbox"></i>
        <h3>No reports yet</h3>
        <p>Start making predictions to see your history here.</p>
        <a href="<?= base_url('predict') ?>" class="btn btn-gradient">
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
                        <small><?= esc($report['symptoms']) ?></small>
                    </td>
                    <td>
                        <strong style="color: var(--accent-primary);">
                            <?= esc($report['result']) ?>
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
    <?= $pager->links() ?>
    <?php endif; ?>
</div>
