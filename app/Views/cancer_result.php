<div class="container">
    <div class="page-header">
        <div class="breadcrumb-custom">
            <a href="<?= base_url('/') ?>"><i class="fas fa-home"></i> Home</a>
            <span class="separator">/</span>
            <a href="<?= base_url('cancer-check') ?>">Cancer DNA</a>
            <span class="separator">/</span>
            <span class="current">Result</span>
        </div>
        <h1><i class="fas fa-microscope" style="color: #ec4899;"></i> Cancer Analysis Result</h1>
    </div>

    <!-- Patient Summary -->
    <div class="glass-card-static mb-4">
        <h5 class="mb-3">
            <i class="fas fa-user-injured me-2" style="color: var(--accent-primary);"></i>
            Patient Summary
        </h5>
        <div class="row g-3">
            <div class="col-md-4">
                <small class="text-muted">Name</small>
                <div class="fw-bold"><?= esc($patientName) ?></div>
            </div>
            <div class="col-md-4">
                <small class="text-muted">Age</small>
                <div class="fw-bold"><?= esc($patientAge) ?> years</div>
            </div>
            <div class="col-md-4">
                <small class="text-muted">Gender</small>
                <div class="fw-bold"><?= esc($patientGender) ?></div>
            </div>
        </div>
    </div>

    <!-- Risk Score -->
    <div class="result-card animate-in mb-4">
        <div class="result-header text-center" style="background: <?= $riskColor ?>15;">
            <div class="result-icon-big" style="background: <?= $riskColor ?>;">
                <i class="fas fa-<?= $riskLevel === 'High' ? 'exclamation-triangle' : ($riskLevel === 'Moderate' ? 'exclamation-circle' : 'shield-check') ?>"></i>
            </div>
            <h2 style="color: <?= $riskColor ?>;">
                <?= $riskLevel ?> Risk
            </h2>
            <p class="text-secondary mb-2">Cancer Risk Assessment Score</p>
            <div class="mb-3">
                <span style="font-size: 3rem; font-weight: 800; color: <?= $riskColor ?>;"><?= $riskScore ?></span>
                <span class="text-secondary" style="font-size: 1.2rem;">/100</span>
            </div>
            <div class="progress mx-auto" style="height: 12px; max-width: 400px; background: var(--bg-input); border-radius: 999px;">
                <div class="progress-bar" role="progressbar"
                     style="width: <?= $riskScore ?>%; background: <?= $riskColor ?>; border-radius: 999px;"
                     aria-valuenow="<?= $riskScore ?>" aria-valuemin="0" aria-valuemax="100">
                </div>
            </div>
        </div>
    </div>

    <!-- Detected Mutations -->
    <?php if (!empty($detectedMutations)): ?>
    <div class="glass-card-static mb-4">
        <h5 class="mb-3">
            <i class="fas fa-dna me-2" style="color: #ef4444;"></i>
            Detected Gene Mutations (<?= count($detectedMutations) ?>)
        </h5>
        <div class="row g-3">
            <?php foreach ($detectedMutations as $mutation): ?>
            <?php $marker = $mutationMarkers[$mutation] ?? null; ?>
            <?php if ($marker): ?>
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3 p-3" style="background: <?= $marker['color'] ?>10; border: 1px solid <?= $marker['color'] ?>30; border-radius: var(--radius-sm);">
                    <div style="width: 48px; height: 48px; border-radius: 14px; background: <?= $marker['color'] ?>20; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas <?= $marker['icon'] ?>" style="color: <?= $marker['color'] ?>; font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold"><?= $marker['gene'] ?> — <?= $marker['name'] ?></div>
                        <small class="text-secondary"><?= $marker['cancers'] ?></small>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
    <?php else: ?>
    <div class="glass-card text-center py-4 mb-4">
        <i class="fas fa-shield-check mb-3" style="font-size: 2.5rem; color: var(--success);"></i>
        <h4>No Known Mutations Detected</h4>
        <p class="text-secondary mb-0">No known cancer-related gene mutations were found in the DNA sample.</p>
    </div>
    <?php endif; ?>

    <!-- Risk Factors Summary -->
    <?php if (!empty($riskFactors)): ?>
    <div class="glass-card-static mb-4">
        <h5 class="mb-3">
            <i class="fas fa-clipboard-list me-2" style="color: var(--warning);"></i>
            Risk Factors Present
        </h5>
        <div class="matched-symptoms">
            <?php
            $factorLabels = [
                'family_history' => 'Family History of Cancer',
                'smoking' => 'Smoking / Tobacco Use',
                'radiation' => 'Radiation Exposure',
                'obesity' => 'Obesity / Sedentary Lifestyle',
                'alcohol' => 'Excessive Alcohol',
                'chronic_infection' => 'Chronic Infections',
            ];
            foreach ($riskFactors as $rf): ?>
            <span class="symptom-tag matched">
                <i class="fas fa-check"></i>
                <?= $factorLabels[$rf] ?? $rf ?>
            </span>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Recommendations -->
    <div class="glass-card-static mb-4" style="border-left: 3px solid <?= $riskColor ?>;">
        <h5 class="mb-3" style="color: <?= $riskColor ?>;">
            <i class="fas fa-lightbulb me-2"></i>
            Recommendations
        </h5>
        <?php if ($riskLevel === 'High'): ?>
        <ul class="text-secondary" style="line-height: 2;">
            <li>Consult an oncologist immediately for further evaluation</li>
            <li>Schedule a comprehensive genetic counseling session</li>
            <li>Get advanced imaging tests (MRI, CT scan, PET scan)</li>
            <li>Consider targeted therapy options based on mutations found</li>
            <li>Regular monitoring and follow-up appointments are essential</li>
        </ul>
        <?php elseif ($riskLevel === 'Moderate'): ?>
        <ul class="text-secondary" style="line-height: 2;">
            <li>Schedule a consultation with a genetic counselor</li>
            <li>Annual screening for relevant cancer types recommended</li>
            <li>Lifestyle modifications to reduce additional risk factors</li>
            <li>Monitor any changes in health closely</li>
        </ul>
        <?php else: ?>
        <ul class="text-secondary" style="line-height: 2;">
            <li>Continue routine health checkups</li>
            <li>Maintain a healthy lifestyle with proper diet and exercise</li>
            <li>Stay aware of family cancer history changes</li>
            <li>No immediate concerns, but regular screening is always advised</li>
        </ul>
        <?php endif; ?>
    </div>

    <!-- Action Buttons -->
    <div class="text-center mt-4 mb-5">
        <a href="<?= base_url('cancer-check') ?>" class="btn btn-gradient me-2">
            <i class="fas fa-plus me-2"></i>New Analysis
        </a>
        <a href="<?= base_url('predict') ?>" class="btn btn-glass me-2">
            <i class="fas fa-stethoscope me-2"></i>Symptom Prediction
        </a>
        <a href="<?= base_url('dashboard') ?>" class="btn btn-glass">
            <i class="fas fa-chart-line me-2"></i>Dashboard
        </a>
    </div>

    <!-- Disclaimer -->
    <div class="glass-card-static mb-5" style="border-left: 3px solid var(--warning);">
        <div class="d-flex gap-3 align-items-start">
            <i class="fas fa-triangle-exclamation mt-1" style="color: var(--warning);"></i>
            <p class="text-secondary small mb-0">
                <strong>Disclaimer:</strong> This cancer DNA analysis is for educational demonstration purposes only. 
                It uses simplified pattern matching and does NOT represent real genetic testing. 
                Always consult qualified genetic counselors and oncologists for actual cancer screening.
            </p>
        </div>
    </div>
</div>
