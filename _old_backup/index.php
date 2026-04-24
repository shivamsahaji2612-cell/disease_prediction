<?php
/**
 * Home Page - Disease Prediction System
 */
$pageTitle = 'Disease Prediction System';
$pageDescription = 'Web-based Disease Prediction System using PHP and MySQL. Enter your symptoms and get instant disease prediction using rule-based logic.';
$currentPage = 'home';

require_once __DIR__ . '/config/app.php';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-badge">
            <i class="fas fa-heartbeat"></i>
            Biotech + PHP Project
        </div>
        
        <h1>
            Predict Diseases from<br>
            <span class="gradient-text">Your Symptoms</span>
        </h1>
        
        <p>
            Enter your symptoms and our intelligent rule-based prediction engine will analyze 
            your health data and predict possible diseases instantly.
        </p>
        
        <div class="hero-actions">
            <?php if (isLoggedIn()): ?>
            <a href="predict.php" class="btn btn-gradient btn-lg px-5">
                <i class="fas fa-stethoscope me-2"></i>
                Start Prediction
            </a>
            <a href="dashboard.php" class="btn btn-glass btn-lg px-4">
                <i class="fas fa-chart-line me-2"></i>
                Dashboard
            </a>
            <?php else: ?>
            <a href="register.php" class="btn btn-gradient btn-lg px-5">
                <i class="fas fa-user-plus me-2"></i>
                Get Started
            </a>
            <a href="login.php" class="btn btn-glass btn-lg px-4">
                <i class="fas fa-right-to-bracket me-2"></i>
                Login
            </a>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- How It Works -->
    <section class="py-5" id="how-it-works">
        <div class="section-header">
            <h2>How It Works</h2>
            <p>Simple 5-step process to get your health prediction</p>
        </div>
        
        <div class="steps-container">
            <div class="step-item animate-in">
                <div class="step-number">1</div>
                <h4>Register / Login</h4>
                <p>Create your account or login to the system</p>
            </div>
            
            <div class="step-item animate-in">
                <div class="step-number">2</div>
                <h4>Enter Symptoms</h4>
                <p>Select symptoms like fever, cough, fatigue</p>
            </div>
            
            <div class="step-item animate-in">
                <div class="step-number">3</div>
                <h4>Process Data</h4>
                <p>System processes using predefined rules</p>
            </div>
            
            <div class="step-item animate-in">
                <div class="step-number">4</div>
                <h4>Get Result</h4>
                <p>Predicted disease is displayed instantly</p>
            </div>
            
            <div class="step-item animate-in">
                <div class="step-number">5</div>
                <h4>Save Report</h4>
                <p>Report is stored in database for future reference</p>
            </div>
        </div>
    </section>
    
    <!-- Features -->
    <section class="py-5">
        <div class="section-header">
            <h2>Key Features</h2>
            <p>Built with modern technology for reliable health insights</p>
        </div>
        
        <div class="feature-grid">
            <div class="feature-card observe-animate">
                <div class="feature-icon" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3>User Authentication</h3>
                <p>Secure registration and login system to protect your health data</p>
            </div>
            
            <div class="feature-card observe-animate">
                <div class="feature-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h3>Symptom Analysis</h3>
                <p>Select from 20+ symptoms and get intelligent disease prediction</p>
            </div>
            
            <div class="feature-card observe-animate">
                <div class="feature-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <i class="fas fa-brain"></i>
                </div>
                <h3>Rule-Based Engine</h3>
                <p>Prediction engine uses biological rules to analyze symptom patterns</p>
            </div>
            
            <div class="feature-card observe-animate">
                <div class="feature-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                    <i class="fas fa-file-medical"></i>
                </div>
                <h3>Report Storage</h3>
                <p>All predictions are stored in database for tracking and future reference</p>
            </div>
            
            <div class="feature-card observe-animate">
                <div class="feature-icon" style="background: linear-gradient(135deg, #ec4899, #be185d);">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <h3>Dashboard Analytics</h3>
                <p>View your prediction history, stats, and health trends on the dashboard</p>
            </div>
            
            <div class="feature-card observe-animate">
                <div class="feature-icon" style="background: linear-gradient(135deg, #14b8a6, #0d9488);">
                    <i class="fas fa-mobile-screen"></i>
                </div>
                <h3>Responsive Design</h3>
                <p>Works seamlessly on desktop, tablet, and mobile devices</p>
            </div>
        </div>
    </section>
    
    <!-- Sample Logic -->
    <section class="py-5">
        <div class="section-header">
            <h2>Sample Prediction Logic</h2>
            <p>How the rule-based prediction engine works</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="glass-card text-center">
                    <i class="fas fa-head-side-cough mb-3" style="font-size: 2rem; color: #ef4444;"></i>
                    <h5>Flu Detection</h5>
                    <p class="text-secondary small mb-2">IF fever + cough + fatigue</p>
                    <span class="severity-badge severity-moderate">→ Flu (Influenza)</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card text-center">
                    <i class="fas fa-virus mb-3" style="font-size: 2rem; color: #f59e0b;"></i>
                    <h5>Viral Infection</h5>
                    <p class="text-secondary small mb-2">IF fever + headache (no cough)</p>
                    <span class="severity-badge severity-moderate">→ Viral Infection</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card text-center">
                    <i class="fas fa-battery-quarter mb-3" style="font-size: 2rem; color: #6366f1;"></i>
                    <h5>Weakness / Anemia</h5>
                    <p class="text-secondary small mb-2">IF fatigue + weakness + dizziness</p>
                    <span class="severity-badge severity-mild">→ Anemia / Weakness</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Disclaimer -->
    <div class="glass-card-static mt-4 mb-5" style="border-left: 3px solid var(--warning);">
        <div class="d-flex gap-3 align-items-start">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--warning-bg); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="fas fa-triangle-exclamation" style="color: var(--warning); font-size: 1.2rem;"></i>
            </div>
            <div>
                <h6 class="mb-1">Important Disclaimer</h6>
                <p class="text-secondary small mb-0">
                    This tool is for educational and informational purposes only. It is NOT a substitute for professional medical advice, 
                    diagnosis, or treatment. Always consult with a qualified healthcare provider for medical decisions.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
