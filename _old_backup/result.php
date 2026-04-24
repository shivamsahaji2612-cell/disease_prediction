<?php
/**
 * Result Page - Process symptoms and show predictions
 */
$pageTitle = 'Prediction Result';
$pageDescription = 'View your disease prediction results based on selected symptoms.';
$currentPage = 'predict';

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

requireLogin();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APP_URL . '/predict.php');
    exit;
}

$selectedSymptoms = $_POST['symptoms'] ?? [];

if (count($selectedSymptoms) < 2) {
    setFlash('error', 'Please select at least 2 symptoms.');
    header('Location: ' . APP_URL . '/predict.php');
    exit;
}

/**
 * Disease Prediction Engine
 * Matches selected symptoms against predefined rules
 */
function predictDiseases($selectedSymptoms) {
    $results = [];
    
    foreach (PREDICTION_RULES as $rule) {
        $ruleSymptoms = $rule['symptoms'];
        $matched = array_intersect($selectedSymptoms, $ruleSymptoms);
        $matchCount = count($matched);
        $totalRequired = count($ruleSymptoms);
        $matchPercentage = round(($matchCount / $totalRequired) * 100);
        
        // Check if minimum match threshold is met
        if ($matchCount >= $rule['min_match']) {
            $results[] = [
                'disease' => $rule['disease'],
                'icon' => $rule['icon'],
                'color' => $rule['color'],
                'severity' => $rule['severity'],
                'description' => $rule['description'],
                'advice' => $rule['advice'],
                'matched_symptoms' => $matched,
                'total_symptoms' => $ruleSymptoms,
                'match_count' => $matchCount,
                'total_required' => $totalRequired,
                'match_percentage' => $matchPercentage,
            ];
        }
    }
    
    // Sort by match percentage (highest first)
    usort($results, function($a, $b) {
        return $b['match_percentage'] - $a['match_percentage'];
    });
    
    return $results;
}

// Run prediction
$predictions = predictDiseases($selectedSymptoms);

// Get readable symptom labels
$symptomLabels = [];
foreach ($selectedSymptoms as $s) {
    if (isset(ALL_SYMPTOMS[$s])) {
        $symptomLabels[] = ALL_SYMPTOMS[$s]['label'];
    }
}

// Save top result to database
$savedId = null;
$topResult = !empty($predictions) ? $predictions[0]['disease'] : 'No match found';

try {
    $conn = getDBConnection();
    $userId = $_SESSION['user_id'];
    $symptomsStr = implode(', ', $symptomLabels);
    
    $stmt = $conn->prepare("INSERT INTO reports (user_id, symptoms, result, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iss", $userId, $symptomsStr, $topResult);
    
    if ($stmt->execute()) {
        $savedId = $conn->insert_id;
    }
    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    // DB save failed, still show results
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-header" style="border-bottom: none; padding-bottom: 0;">
        <div class="breadcrumb-custom">
            <a href="<?= APP_URL ?>"><i class="fas fa-home"></i> Home</a>
            <span class="separator">/</span>
            <a href="predict.php">Predict</a>
            <span class="separator">/</span>
            <span class="current">Result</span>
        </div>
    </div>
    
    <!-- Selected Symptoms Summary -->
    <div class="glass-card-static mb-4">
        <h6 class="mb-3">
            <i class="fas fa-clipboard-list me-2" style="color: var(--accent-primary);"></i>
            Your Selected Symptoms (<?= count($selectedSymptoms) ?>)
        </h6>
        <div class="matched-symptoms">
            <?php foreach ($selectedSymptoms as $s): ?>
            <span class="symptom-tag">
                <i class="fas <?= ALL_SYMPTOMS[$s]['icon'] ?? 'fa-circle' ?>"></i>
                <?= ALL_SYMPTOMS[$s]['label'] ?? $s ?>
            </span>
            <?php endforeach; ?>
        </div>
    </div>
    
    <?php if (empty($predictions)): ?>
        <!-- No Match -->
        <div class="glass-card text-center py-5">
            <i class="fas fa-face-smile-wink mb-3" style="font-size: 3rem; color: var(--success);"></i>
            <h3>No Disease Match Found</h3>
            <p class="text-secondary mb-4">
                Good news! Based on the symptoms you selected, no specific disease pattern was detected. 
                However, if you are feeling unwell, please consult a doctor.
            </p>
            <a href="predict.php" class="btn btn-gradient">
                <i class="fas fa-rotate-left me-2"></i>Try Again
            </a>
        </div>
    <?php else: ?>
        <!-- Results Header -->
        <div class="section-header" style="margin-bottom: 2rem;">
            <h2>
                <i class="fas fa-file-medical" style="color: var(--accent-primary);"></i>
                Prediction Results
            </h2>
            <p>We found <?= count($predictions) ?> possible disease<?= count($predictions) > 1 ? 's' : '' ?> matching your symptoms</p>
        </div>
        
        <!-- Top Prediction -->
        <div class="result-card animate-in mb-4">
            <div class="result-header" style="background: <?= $predictions[0]['color'] ?>15;">
                <div class="result-icon-big" style="background: <?= $predictions[0]['color'] ?>;">
                    <i class="fas <?= $predictions[0]['icon'] ?>"></i>
                </div>
                <h2 style="color: <?= $predictions[0]['color'] ?>;">
                    <?= $predictions[0]['disease'] ?>
                </h2>
                <p class="text-secondary mb-2">Most Likely Prediction</p>
                <span class="severity-badge severity-<?= strtolower($predictions[0]['severity']) ?>">
                    <i class="fas fa-circle" style="font-size: 0.5rem;"></i>
                    <?= $predictions[0]['severity'] ?> Severity
                </span>
            </div>
            
            <div class="result-body">
                <!-- Description -->
                <div class="mb-4">
                    <h6 class="text-secondary mb-2"><i class="fas fa-info-circle me-2"></i>About this condition</h6>
                    <p><?= $predictions[0]['description'] ?></p>
                </div>
                
                <!-- Matched Symptoms -->
                <div class="mb-4">
                    <h6 class="text-secondary mb-2">
                        <i class="fas fa-check-double me-2"></i>
                        Matched Symptoms (<?= $predictions[0]['match_count'] ?>/<?= $predictions[0]['total_required'] ?>)
                    </h6>
                    <div class="matched-symptoms">
                        <?php foreach ($predictions[0]['total_symptoms'] as $s): ?>
                        <span class="symptom-tag <?= in_array($s, $selectedSymptoms) ? 'matched' : '' ?>">
                            <i class="fas <?= in_array($s, $selectedSymptoms) ? 'fa-check' : 'fa-minus' ?>"></i>
                            <?= ALL_SYMPTOMS[$s]['label'] ?? $s ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Match Bar -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-secondary">Match Confidence</small>
                        <small class="fw-bold" style="color: <?= $predictions[0]['color'] ?>;">
                            <?= $predictions[0]['match_percentage'] ?>%
                        </small>
                    </div>
                    <div class="progress" style="height: 10px; background: var(--bg-input); border-radius: 999px;">
                        <div class="progress-bar" role="progressbar" 
                             style="width: <?= $predictions[0]['match_percentage'] ?>%; background: <?= $predictions[0]['color'] ?>; border-radius: 999px;"
                             aria-valuenow="<?= $predictions[0]['match_percentage'] ?>" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
                
                <!-- Advice -->
                <div class="glass-card-static" style="border-left: 3px solid var(--success);">
                    <h6 class="mb-2" style="color: var(--success);">
                        <i class="fas fa-lightbulb me-2"></i>Medical Advice
                    </h6>
                    <p class="text-secondary mb-0 small"><?= $predictions[0]['advice'] ?></p>
                </div>
            </div>
        </div>
        
        <!-- Other Predictions -->
        <?php if (count($predictions) > 1): ?>
        <h5 class="mb-3">
            <i class="fas fa-list-check me-2" style="color: var(--text-muted);"></i>
            Other Possible Conditions
        </h5>
        
        <?php for ($i = 1; $i < count($predictions); $i++): $p = $predictions[$i]; ?>
        <div class="disease-result animate-in">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div style="width: 48px; height: 48px; border-radius: 14px; background: <?= $p['color'] ?>20; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fas <?= $p['icon'] ?>" style="color: <?= $p['color'] ?>; font-size: 1.2rem;"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1"><?= $p['disease'] ?></h6>
                    <small class="text-secondary"><?= $p['description'] ?></small>
                </div>
                <div class="text-end">
                    <span class="match-percentage match-<?= $p['match_percentage'] >= 80 ? 'high' : ($p['match_percentage'] >= 50 ? 'medium' : 'low') ?>">
                        <?= $p['match_percentage'] ?>% match
                    </span>
                    <br>
                    <span class="severity-badge severity-<?= strtolower($p['severity']) ?> mt-1" style="font-size: 0.7rem; padding: 3px 10px;">
                        <?= $p['severity'] ?>
                    </span>
                </div>
            </div>
        </div>
        <?php endfor; ?>
        <?php endif; ?>
        
        <!-- Save Confirmation -->
        <?php if ($savedId): ?>
        <div class="alert alert-success glass-alert mt-4">
            <i class="fas fa-circle-check me-2"></i>
            Report saved successfully! Record ID: #<?= $savedId ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
    
    <!-- Action Buttons -->
    <div class="text-center mt-4 mb-5">
        <a href="predict.php" class="btn btn-gradient me-2">
            <i class="fas fa-plus me-2"></i>New Prediction
        </a>
        <a href="history.php" class="btn btn-glass me-2">
            <i class="fas fa-clock-rotate-left me-2"></i>View History
        </a>
        <a href="dashboard.php" class="btn btn-glass">
            <i class="fas fa-chart-line me-2"></i>Dashboard
        </a>
    </div>
    
    <!-- Disclaimer -->
    <div class="glass-card-static mb-5" style="border-left: 3px solid var(--warning);">
        <div class="d-flex gap-3 align-items-start">
            <i class="fas fa-triangle-exclamation mt-1" style="color: var(--warning);"></i>
            <p class="text-secondary small mb-0">
                <strong>Disclaimer:</strong> This prediction is based on rule-based logic for educational purposes only. 
                It is NOT a substitute for professional medical advice. Always consult a qualified healthcare provider.
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
