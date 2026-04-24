<?php
/**
 * About Page
 */
$pageTitle = 'About';
$pageDescription = 'Learn about the Disease Prediction System, its technology stack, and how it works.';
$currentPage = 'about';

require_once __DIR__ . '/config/app.php';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div class="breadcrumb-custom">
            <a href="<?= APP_URL ?>"><i class="fas fa-home"></i> Home</a>
            <span class="separator">/</span>
            <span class="current">About</span>
        </div>
        <h1><i class="fas fa-circle-info" style="color: var(--accent-primary);"></i> About This Project</h1>
        <p>Disease Prediction System (Biotech + PHP Project)</p>
    </div>
    
    <!-- Project Overview -->
    <div class="glass-card mb-4">
        <div class="d-flex gap-4 align-items-start flex-wrap">
            <div style="width: 64px; height: 64px; border-radius: 16px; background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary)); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="fas fa-dna" style="color: white; font-size: 1.5rem;"></i>
            </div>
            <div class="flex-grow-1" style="min-width: 280px;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">Project Overview</h2>
                <p class="text-secondary" style="line-height: 1.8; margin-bottom: 1rem;">
                    This is a web-based <strong style="color: var(--accent-primary);">Disease Prediction System</strong> 
                    developed using <strong>PHP</strong> and <strong>MySQL</strong>. It allows users to input symptoms and predicts 
                    possible diseases using <strong>rule-based logic</strong>. The system also stores reports for future reference.
                </p>
                <p class="text-secondary" style="line-height: 1.8;">
                    This project demonstrates the integration of <strong style="color: var(--success);">biotechnology concepts</strong> 
                    with web development. It analyzes biological symptoms, predicts diseases using predefined medical rules, 
                    and helps in basic disease prediction.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Objectives -->
    <div class="glass-card-static mb-4">
        <h3 class="mb-3">
            <i class="fas fa-bullseye me-2" style="color: var(--accent-primary);"></i>
            Project Objectives
        </h3>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3 p-3" style="background: var(--bg-input); border-radius: var(--radius-sm);">
                    <i class="fas fa-check-circle" style="color: var(--success); font-size: 1.2rem;"></i>
                    <span>To build a healthcare support system</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3 p-3" style="background: var(--bg-input); border-radius: var(--radius-sm);">
                    <i class="fas fa-check-circle" style="color: var(--success); font-size: 1.2rem;"></i>
                    <span>To analyze biological symptoms</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3 p-3" style="background: var(--bg-input); border-radius: var(--radius-sm);">
                    <i class="fas fa-check-circle" style="color: var(--success); font-size: 1.2rem;"></i>
                    <span>To predict diseases using logic</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3 p-3" style="background: var(--bg-input); border-radius: var(--radius-sm);">
                    <i class="fas fa-check-circle" style="color: var(--success); font-size: 1.2rem;"></i>
                    <span>To store user health records</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Technology Stack -->
    <div class="section-header mt-5">
        <h2>Technology Stack</h2>
        <p>Built with reliable and proven technologies</p>
    </div>
    
    <div class="feature-grid mb-5">
        <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #e34c26, #f06529);">
                <i class="fab fa-html5"></i>
            </div>
            <h3>HTML5</h3>
            <p>Semantic markup for structured and accessible web pages</p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #264de4, #2965f1);">
                <i class="fab fa-css3-alt"></i>
            </div>
            <h3>CSS3 + Bootstrap</h3>
            <p>Modern responsive styling with Bootstrap 5 framework and custom dark theme</p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #4f46e5, #7c3aed);">
                <i class="fab fa-php"></i>
            </div>
            <h3>PHP Backend</h3>
            <p>Server-side processing, form handling, session management, and user authentication</p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <i class="fas fa-database"></i>
            </div>
            <h3>MySQL Database</h3>
            <p>Stores user accounts and prediction reports for history tracking</p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #fb7b33, #ea6220);">
                <i class="fas fa-server"></i>
            </div>
            <h3>XAMPP Server</h3>
            <p>Local development server with Apache, MySQL, and PHP integrated</p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                <i class="fas fa-brain"></i>
            </div>
            <h3>Rule-Based Logic</h3>
            <p>Predefined medical rules to match symptom patterns with diseases</p>
        </div>
    </div>
    
    <!-- System Architecture -->
    <div class="glass-card-static mb-4">
        <h3 class="mb-4">
            <i class="fas fa-diagram-project me-2" style="color: var(--accent-primary);"></i>
            System Architecture
        </h3>
        
        <div class="steps-container">
            <div class="step-item">
                <div class="step-number"><i class="fas fa-user" style="font-size: 0.9rem;"></i></div>
                <h4>User Login</h4>
                <p>User logs into the system</p>
            </div>
            
            <div class="step-item">
                <div class="step-number"><i class="fas fa-clipboard-list" style="font-size: 0.9rem;"></i></div>
                <h4>Enter Symptoms</h4>
                <p>Selects symptoms like fever, cough, fatigue</p>
            </div>
            
            <div class="step-item">
                <div class="step-number"><i class="fas fa-gears" style="font-size: 0.9rem;"></i></div>
                <h4>Process Data</h4>
                <p>System processes using predefined rules</p>
            </div>
            
            <div class="step-item">
                <div class="step-number"><i class="fas fa-chart-pie" style="font-size: 0.9rem;"></i></div>
                <h4>Display Result</h4>
                <p>Predicted disease is displayed</p>
            </div>
            
            <div class="step-item">
                <div class="step-number"><i class="fas fa-database" style="font-size: 0.9rem;"></i></div>
                <h4>Store Report</h4>
                <p>Report is saved in database</p>
            </div>
        </div>
    </div>
    
    <!-- Modules -->
    <div class="glass-card-static mb-4">
        <h3 class="mb-3">
            <i class="fas fa-cubes me-2" style="color: var(--accent-primary);"></i>
            Project Modules
        </h3>
        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <div class="d-flex align-items-center gap-3 p-3" style="background: var(--bg-input); border-radius: var(--radius-sm);">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #6366f1, #8b5cf6); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-user-plus" style="color: white; font-size: 0.9rem;"></i>
                    </div>
                    <span>User Registration & Login</span>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="d-flex align-items-center gap-3 p-3" style="background: var(--bg-input); border-radius: var(--radius-sm);">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #10b981, #059669); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-clipboard-check" style="color: white; font-size: 0.9rem;"></i>
                    </div>
                    <span>Symptom Input System</span>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="d-flex align-items-center gap-3 p-3" style="background: var(--bg-input); border-radius: var(--radius-sm);">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #f59e0b, #d97706); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-brain" style="color: white; font-size: 0.9rem;"></i>
                    </div>
                    <span>Disease Prediction Engine</span>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="d-flex align-items-center gap-3 p-3" style="background: var(--bg-input); border-radius: var(--radius-sm);">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #ef4444, #dc2626); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-file-medical" style="color: white; font-size: 0.9rem;"></i>
                    </div>
                    <span>Report Storage</span>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="d-flex align-items-center gap-3 p-3" style="background: var(--bg-input); border-radius: var(--radius-sm);">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #ec4899, #be185d); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-chart-line" style="color: white; font-size: 0.9rem;"></i>
                    </div>
                    <span>Dashboard Analytics</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Future Enhancements -->
    <div class="glass-card-static mb-4">
        <h3 class="mb-3">
            <i class="fas fa-rocket me-2" style="color: var(--accent-primary);"></i>
            Future Enhancements
        </h3>
        <div class="row g-2">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 p-2">
                    <i class="fas fa-angle-right" style="color: var(--accent-primary);"></i>
                    <span class="text-secondary">AI/ML integration for smarter predictions</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 p-2">
                    <i class="fas fa-angle-right" style="color: var(--accent-primary);"></i>
                    <span class="text-secondary">PDF report generation</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 p-2">
                    <i class="fas fa-angle-right" style="color: var(--accent-primary);"></i>
                    <span class="text-secondary">Graph analysis and health visualization</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 p-2">
                    <i class="fas fa-angle-right" style="color: var(--accent-primary);"></i>
                    <span class="text-secondary">Doctor recommendation system</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Conclusion -->
    <div class="glass-card-static mb-4" style="border-left: 3px solid var(--accent-primary);">
        <h3 class="mb-3">
            <i class="fas fa-flag-checkered me-2" style="color: var(--accent-primary);"></i>
            Conclusion
        </h3>
        <p class="text-secondary" style="line-height: 1.8;">
            This project demonstrates the integration of biotechnology concepts with web development. 
            It helps in basic disease prediction and can be extended further with advanced technologies 
            like AI/ML for more accurate predictions, PDF report generation for medical records, 
            and doctor recommendation systems for better healthcare outcomes.
        </p>
    </div>
    
    <!-- Disclaimer -->
    <div class="glass-card-static mb-5" style="border-left: 3px solid var(--warning);">
        <div class="d-flex gap-3 align-items-start">
            <i class="fas fa-triangle-exclamation mt-1" style="color: var(--warning);"></i>
            <div>
                <strong>Disclaimer:</strong> 
                <span class="text-secondary">
                    This system is built for educational and research purposes only. 
                    It should NOT be used as a substitute for professional medical advice, diagnosis, or treatment. 
                    Always consult qualified healthcare providers for medical decisions.
                </span>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
