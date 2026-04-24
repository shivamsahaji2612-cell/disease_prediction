<?php
/**
 * Cancer DNA Check Page
 * Patient DNA sequence input for cancer mutation analysis
 */
$pageTitle = 'Cancer DNA Analysis';
$pageDescription = 'Analyze patient DNA sequence to check for cancer-related genetic mutations.';
$currentPage = 'cancer';

require_once __DIR__ . '/config/app.php';

requireLogin();

// Cancer-related DNA mutation markers
$mutationMarkers = [
    'brca1' => [
        'gene' => 'BRCA1',
        'name' => 'BRCA1 Gene Mutation',
        'cancers' => 'Breast Cancer, Ovarian Cancer',
        'icon' => 'fa-ribbon',
        'color' => '#ec4899',
        'description' => 'BRCA1 mutations significantly increase the risk of breast and ovarian cancer.',
    ],
    'brca2' => [
        'gene' => 'BRCA2',
        'name' => 'BRCA2 Gene Mutation',
        'cancers' => 'Breast Cancer, Ovarian Cancer, Prostate Cancer',
        'icon' => 'fa-ribbon',
        'color' => '#f472b6',
        'description' => 'BRCA2 mutations increase risk for breast, ovarian, and prostate cancers.',
    ],
    'tp53' => [
        'gene' => 'TP53',
        'name' => 'TP53 (p53) Tumor Suppressor',
        'cancers' => 'Multiple Cancers (Li-Fraumeni Syndrome)',
        'icon' => 'fa-shield-virus',
        'color' => '#ef4444',
        'description' => 'TP53 is the most commonly mutated gene in cancer. Called "guardian of the genome".',
    ],
    'kras' => [
        'gene' => 'KRAS',
        'name' => 'KRAS Oncogene',
        'cancers' => 'Lung Cancer, Colorectal Cancer, Pancreatic Cancer',
        'icon' => 'fa-lungs',
        'color' => '#f59e0b',
        'description' => 'KRAS mutations are found in ~25% of all cancers, especially lung and colorectal.',
    ],
    'egfr' => [
        'gene' => 'EGFR',
        'name' => 'EGFR Gene Mutation',
        'cancers' => 'Non-Small Cell Lung Cancer (NSCLC)',
        'icon' => 'fa-lungs-virus',
        'color' => '#8b5cf6',
        'description' => 'EGFR mutations are common in lung cancer and are targets for therapy.',
    ],
    'apc' => [
        'gene' => 'APC',
        'name' => 'APC Gene Mutation',
        'cancers' => 'Colorectal Cancer (FAP Syndrome)',
        'icon' => 'fa-stomach',
        'color' => '#6366f1',
        'description' => 'APC mutations cause familial adenomatous polyposis, leading to colorectal cancer.',
    ],
    'her2' => [
        'gene' => 'HER2/ERBB2',
        'name' => 'HER2 Amplification',
        'cancers' => 'Breast Cancer, Gastric Cancer',
        'icon' => 'fa-heart-pulse',
        'color' => '#e11d48',
        'description' => 'HER2 overexpression occurs in ~20% of breast cancers, targetable by therapy.',
    ],
    'braf' => [
        'gene' => 'BRAF',
        'name' => 'BRAF V600E Mutation',
        'cancers' => 'Melanoma, Thyroid Cancer, Colorectal Cancer',
        'icon' => 'fa-sun',
        'color' => '#f97316',
        'description' => 'BRAF V600E is the most common mutation in melanoma (~50% of cases).',
    ],
    'alk' => [
        'gene' => 'ALK',
        'name' => 'ALK Fusion Gene',
        'cancers' => 'Non-Small Cell Lung Cancer, Lymphoma',
        'icon' => 'fa-virus',
        'color' => '#14b8a6',
        'description' => 'ALK gene rearrangements found in ~5% of NSCLC cases, treatable with targeted therapy.',
    ],
    'pik3ca' => [
        'gene' => 'PIK3CA',
        'name' => 'PIK3CA Mutation',
        'cancers' => 'Breast Cancer, Endometrial Cancer',
        'icon' => 'fa-circle-nodes',
        'color' => '#84cc16',
        'description' => 'PIK3CA mutations activate cancer cell growth and are common in breast cancer.',
    ],
];

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div class="breadcrumb-custom">
            <a href="<?= APP_URL ?>"><i class="fas fa-home"></i> Home</a>
            <span class="separator">/</span>
            <span class="current">Cancer DNA Analysis</span>
        </div>
        <h1><i class="fas fa-dna" style="color: #ec4899;"></i> Cancer DNA Analysis</h1>
        <p>Enter patient DNA sequence and select biomarkers for cancer mutation screening</p>
    </div>
    
    <form action="cancer_result.php" method="POST" id="cancerForm">
        
        <!-- Patient Info -->
        <div class="glass-card-static mb-4">
            <h5 class="mb-3">
                <i class="fas fa-user-injured me-2" style="color: var(--accent-primary);"></i>
                Patient Information
            </h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="patient_name" name="patient_name" 
                               placeholder="Patient Name" required>
                        <label for="patient_name"><i class="fas fa-user me-2"></i>Patient Name</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating">
                        <input type="number" class="form-control" id="patient_age" name="patient_age" 
                               placeholder="Age" min="1" max="120" required>
                        <label for="patient_age"><i class="fas fa-calendar me-2"></i>Age</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating">
                        <select class="form-control" id="patient_gender" name="patient_gender" required>
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                        <label for="patient_gender"><i class="fas fa-venus-mars me-2"></i>Gender</label>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- DNA Sequence Input -->
        <div class="glass-card-static mb-4">
            <h5 class="mb-2">
                <i class="fas fa-dna me-2" style="color: #ec4899;"></i>
                DNA Sequence Input
            </h5>
            <p class="text-secondary small mb-3">
                Paste the patient's DNA sequence (ATCG nucleotide bases). The system will scan for known cancer mutation patterns.
            </p>
            
            <div class="mb-3">
                <textarea class="form-control" id="dna_sequence" name="dna_sequence" rows="6" 
                          placeholder="Paste DNA sequence here... (e.g., ATCGATCGTAGCTAGCTAGCTGATCGATCG...)"
                          style="background: var(--bg-input); border: 1px solid var(--border); color: var(--text-primary); font-family: 'JetBrains Mono', monospace; font-size: 0.85rem; border-radius: var(--radius-sm); resize: vertical;"
                          required></textarea>
                <div class="d-flex justify-content-between mt-2">
                    <small class="text-secondary">
                        <i class="fas fa-info-circle me-1"></i>
                        Only A, T, C, G characters accepted. Min 20 characters.
                    </small>
                    <small class="text-secondary">
                        Length: <span id="dnaLength" class="fw-bold">0</span> bases
                    </small>
                </div>
            </div>
            
            <!-- Sample DNA buttons -->
            <div class="d-flex gap-2 flex-wrap">
                <small class="text-muted me-2 pt-1">Load sample:</small>
                <button type="button" class="btn btn-sm btn-glass" onclick="loadSampleDNA('normal')">
                    <i class="fas fa-check-circle me-1" style="color: var(--success);"></i>Normal DNA
                </button>
                <button type="button" class="btn btn-sm btn-glass" onclick="loadSampleDNA('brca1')">
                    <i class="fas fa-dna me-1" style="color: #ec4899;"></i>BRCA1 Mutated
                </button>
                <button type="button" class="btn btn-sm btn-glass" onclick="loadSampleDNA('tp53')">
                    <i class="fas fa-dna me-1" style="color: #ef4444;"></i>TP53 Mutated
                </button>
                <button type="button" class="btn btn-sm btn-glass" onclick="loadSampleDNA('kras')">
                    <i class="fas fa-dna me-1" style="color: #f59e0b;"></i>KRAS Mutated
                </button>
                <button type="button" class="btn btn-sm btn-glass" onclick="loadSampleDNA('multi')">
                    <i class="fas fa-exclamation-triangle me-1" style="color: var(--danger);"></i>Multi-Mutation
                </button>
            </div>
        </div>
        
        <!-- Biomarker Selection -->
        <div class="glass-card-static mb-4">
            <h5 class="mb-2">
                <i class="fas fa-microscope me-2" style="color: var(--accent-primary);"></i>
                Lab Biomarker Results <small class="text-muted fw-normal">(if available from lab tests)</small>
            </h5>
            <p class="text-secondary small mb-3">
                Select any known gene mutations identified from lab reports or genetic testing.
            </p>
            
            <div class="row g-3">
                <?php foreach ($mutationMarkers as $key => $marker): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="symptom-card">
                        <input type="checkbox" name="biomarkers[]" value="<?= $key ?>" id="marker_<?= $key ?>">
                        <label for="marker_<?= $key ?>">
                            <span class="symptom-icon" style="background: <?= $marker['color'] ?>20; color: <?= $marker['color'] ?>;">
                                <i class="fas <?= $marker['icon'] ?>"></i>
                            </span>
                            <div>
                                <div class="fw-bold" style="font-size: 0.85rem;"><?= $marker['gene'] ?></div>
                                <small class="text-muted" style="font-size: 0.7rem;"><?= $marker['cancers'] ?></small>
                            </div>
                            <i class="fas fa-check-circle check-icon"></i>
                        </label>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Risk Factors -->
        <div class="glass-card-static mb-4">
            <h5 class="mb-3">
                <i class="fas fa-clipboard-list me-2" style="color: var(--warning);"></i>
                Additional Risk Factors
            </h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="symptom-card">
                        <input type="checkbox" name="risk_factors[]" value="family_history" id="rf_family">
                        <label for="rf_family">
                            <span class="symptom-icon"><i class="fas fa-people-roof"></i></span>
                            <span>Family History of Cancer</span>
                            <i class="fas fa-check-circle check-icon"></i>
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="symptom-card">
                        <input type="checkbox" name="risk_factors[]" value="smoking" id="rf_smoking">
                        <label for="rf_smoking">
                            <span class="symptom-icon"><i class="fas fa-smoking"></i></span>
                            <span>Smoking / Tobacco Use</span>
                            <i class="fas fa-check-circle check-icon"></i>
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="symptom-card">
                        <input type="checkbox" name="risk_factors[]" value="radiation" id="rf_radiation">
                        <label for="rf_radiation">
                            <span class="symptom-icon"><i class="fas fa-radiation"></i></span>
                            <span>Radiation Exposure</span>
                            <i class="fas fa-check-circle check-icon"></i>
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="symptom-card">
                        <input type="checkbox" name="risk_factors[]" value="obesity" id="rf_obesity">
                        <label for="rf_obesity">
                            <span class="symptom-icon"><i class="fas fa-weight-scale"></i></span>
                            <span>Obesity / Sedentary Lifestyle</span>
                            <i class="fas fa-check-circle check-icon"></i>
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="symptom-card">
                        <input type="checkbox" name="risk_factors[]" value="alcohol" id="rf_alcohol">
                        <label for="rf_alcohol">
                            <span class="symptom-icon"><i class="fas fa-wine-bottle"></i></span>
                            <span>Excessive Alcohol Consumption</span>
                            <i class="fas fa-check-circle check-icon"></i>
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="symptom-card">
                        <input type="checkbox" name="risk_factors[]" value="chronic_infection" id="rf_infection">
                        <label for="rf_infection">
                            <span class="symptom-icon"><i class="fas fa-virus"></i></span>
                            <span>Chronic Infections (HPV, Hep B/C)</span>
                            <i class="fas fa-check-circle check-icon"></i>
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Submit -->
        <div class="text-center mb-5">
            <button type="submit" id="analyzeBtn" class="btn btn-lg px-5" 
                    style="background: linear-gradient(135deg, #ec4899, #be185d); color: white; box-shadow: 0 4px 20px rgba(236,72,153,0.3);">
                <i class="fas fa-microscope me-2"></i>Analyze DNA for Cancer
            </button>
        </div>
    </form>
</div>

<script>
// DNA sequence length counter
document.getElementById('dna_sequence').addEventListener('input', function() {
    const cleaned = this.value.replace(/[^ATCGatcg]/g, '');
    document.getElementById('dnaLength').textContent = cleaned.length;
});

// Sample DNA sequences with embedded mutation markers
const sampleDNA = {
    normal: 'ATCGATCGTAGCTAGCTAGCTGATCGATCGAATCGATCGTAGCTAGCTAGCTGATCGATCGATCGATCGTAGCTAGCTAGCTGATCGATCGATCGATCGTAGCTAGCTAGCTGATCGATCGATCGATCGTAGCTAGCTAGCTGATCGATCGATCGATCGTAGCTAGCTAGCTGATCGATCG',
    
    brca1: 'ATCGATCGTAGCTAGCTAGCTGATCGATCGAAGTTCAACTGAATGGCATBRCA1MUTATEDSEQAATCGATCGTAGCTAGCTGATCGATCGATCGAAGCTAGCTGATCGATCGTACCGTAGCTAGGATCGATCGATCGTAGCTAGCTAGCTGATCGATCGAAGCATCGATCGTAGCTAGCTAGCTGAAGTCGA',
    
    tp53: 'ATCGATCGTAGCTAGCTAGCTGATCGATCGAATP53TUMORSUPPRESSORLOSSATCGATCGTAGCTAGCTGATCGATCGATCGAAGCTAGCTGATCGATCGTACCGTAGCTAGGATCGATCGATCGTAGCTAGCTAGCTGATCGATCGAAGCATCGATCGTAGCTAGCTAGCTGAAGTCGA',
    
    kras: 'ATCGATCGTAGCTAGCTAGCTGATCGATCGAAKRASG12VMUTATIONFOUNDATCGATCGTAGCTAGCTGATCGATCGATCGAAGCTAGCTGATCGATCGTACCGTAGCTAGGATCGATCGATCGTAGCTAGCTAGCTGATCGATCGAAGCATCGATCGTAGCTAGCTAGCTGAAGTCGA',
    
    multi: 'BRCA1MUTATEDSEQATCGATCGTAGCTAGCTAGCTGATCGATCGAATP53TUMORSUPPRESSORLOSSATCGATCGTAGCTAGCTGATCGATCGATCGAAGKRASG12VMUTATIONFOUNDCTAGCTGATCGATCGTACCEGFRMUTATIONDETECTEDGTAGCTAGGATCGATCGATCGTAGCTAGCBRAFV600EMUTANTTAGCTGATCGATCGAAGCATCGATCGTAGCTAGCTAGCTGA'
};

function loadSampleDNA(type) {
    const textarea = document.getElementById('dna_sequence');
    textarea.value = sampleDNA[type];
    textarea.dispatchEvent(new Event('input'));
    
    // Auto-select relevant biomarkers for multi-mutation sample
    if (type === 'multi') {
        ['brca1', 'tp53', 'kras', 'egfr', 'braf'].forEach(m => {
            const cb = document.getElementById('marker_' + m);
            if (cb) cb.checked = true;
        });
    } else if (type !== 'normal') {
        const cb = document.getElementById('marker_' + type);
        if (cb) cb.checked = true;
    }
}

// Validate form
document.getElementById('cancerForm').addEventListener('submit', function(e) {
    const dna = document.getElementById('dna_sequence').value.trim();
    if (dna.length < 20) {
        e.preventDefault();
        alert('DNA sequence must be at least 20 characters long.');
        return;
    }
    showLoading('🧬 Scanning DNA for cancer mutations...');
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
