<?php
/**
 * Predict Page - Symptom Input System
 */
$pageTitle = 'Predict Disease';
$pageDescription = 'Select your symptoms and get instant disease prediction.';
$currentPage = 'predict';

require_once __DIR__ . '/config/app.php';

requireLogin();

// Group symptoms by category
$categories = [];
foreach (ALL_SYMPTOMS as $key => $symptom) {
    $cat = $symptom['category'];
    if (!isset($categories[$cat])) $categories[$cat] = [];
    $categories[$cat][$key] = $symptom;
}

// Category icons
$catIcons = [
    'General' => 'fa-user',
    'Respiratory' => 'fa-lungs',
    'Digestive' => 'fa-stomach',
    'Neurological' => 'fa-brain',
    'Skin' => 'fa-hand-dots',
    'Cardiac' => 'fa-heart-pulse',
];

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div class="breadcrumb-custom">
            <a href="<?= APP_URL ?>"><i class="fas fa-home"></i> Home</a>
            <span class="separator">/</span>
            <span class="current">Predict Disease</span>
        </div>
        <h1><i class="fas fa-stethoscope" style="color: var(--accent-primary);"></i> Symptom Analysis</h1>
        <p>Select the symptoms you are experiencing for disease prediction</p>
    </div>
    
    <!-- Selected Count -->
    <div class="glass-card-static mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <i class="fas fa-clipboard-check me-2" style="color: var(--accent-primary);"></i>
            <strong>Symptoms Selected:</strong> 
            <span id="symptomCount" class="fw-bold" style="font-size: 1.2rem;">0</span>
        </div>
        <small class="text-secondary">Select at least 2 symptoms for accurate prediction</small>
    </div>
    
    <!-- Symptom Form -->
    <form action="result.php" method="POST" id="predictForm">
        <?php foreach ($categories as $category => $symptoms): ?>
        <div class="symptom-category">
            <h5>
                <i class="fas <?= $catIcons[$category] ?? 'fa-list' ?> me-2"></i>
                <?= $category ?> Symptoms
            </h5>
            
            <div class="symptom-grid">
                <?php foreach ($symptoms as $key => $symptom): ?>
                <div class="symptom-card">
                    <input type="checkbox" name="symptoms[]" value="<?= $key ?>" id="symptom_<?= $key ?>">
                    <label for="symptom_<?= $key ?>">
                        <span class="symptom-icon">
                            <i class="fas <?= $symptom['icon'] ?>"></i>
                        </span>
                        <span><?= $symptom['label'] ?></span>
                        <i class="fas fa-check-circle check-icon"></i>
                    </label>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
        
        <!-- Submit -->
        <div class="text-center mt-4 mb-5">
            <button type="submit" id="predictBtn" class="btn btn-gradient btn-lg px-5" disabled>
                <i class="fas fa-lock me-2"></i>Select at least 2 symptoms
            </button>
            <br>
            <button type="reset" class="btn btn-glass mt-3" onclick="setTimeout(function(){ document.querySelectorAll('.symptom-card input').forEach(c=>c.checked=false); initSymptomCounter(); }, 10);">
                <i class="fas fa-rotate-left me-2"></i>Clear All
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
