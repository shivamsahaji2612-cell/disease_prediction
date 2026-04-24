/**
 * Disease Prediction System - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    initNavbar();
    initParticles();
    initAnimations();
    initSymptomCounter();
});

// ---- Navbar scroll effect ----
function initNavbar() {
    const navbar = document.querySelector('.glass-nav');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        });
    }
}

// ---- Floating particles background ----
function initParticles() {
    const container = document.getElementById('particles');
    if (!container) return;
    
    const colors = ['#6366f1', '#8b5cf6', '#3b82f6', '#ec4899'];
    
    for (let i = 0; i < 25; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');
        particle.style.left = Math.random() * 100 + '%';
        particle.style.width = (Math.random() * 4 + 2) + 'px';
        particle.style.height = particle.style.width;
        particle.style.background = colors[Math.floor(Math.random() * colors.length)];
        particle.style.animationDuration = (Math.random() * 20 + 15) + 's';
        particle.style.animationDelay = (Math.random() * 15) + 's';
        container.appendChild(particle);
    }
}

// ---- Intersection Observer for fade in ----
function initAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    
    document.querySelectorAll('.observe-animate').forEach(el => {
        observer.observe(el);
    });
}

// ---- Symptom counter for predict form ----
function initSymptomCounter() {
    const checkboxes = document.querySelectorAll('.symptom-card input[type="checkbox"]');
    const counter = document.getElementById('symptomCount');
    const submitBtn = document.getElementById('predictBtn');
    
    if (!checkboxes.length) return;
    
    function updateCount() {
        const checked = document.querySelectorAll('.symptom-card input:checked').length;
        if (counter) {
            counter.textContent = checked;
            counter.style.color = checked >= 2 ? 'var(--success)' : 'var(--text-muted)';
        }
        if (submitBtn) {
            submitBtn.disabled = checked < 2;
            if (checked < 2) {
                submitBtn.innerHTML = '<i class="fas fa-lock me-2"></i>Select at least 2 symptoms';
            } else {
                submitBtn.innerHTML = '<i class="fas fa-brain me-2"></i>Analyze & Predict';
            }
        }
    }
    
    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateCount);
    });
    
    updateCount();
}

// ---- Show loading overlay ----
function showLoading(message = 'Analyzing your symptoms...') {
    const overlay = document.createElement('div');
    overlay.classList.add('loading-overlay');
    overlay.id = 'loadingOverlay';
    overlay.innerHTML = `
        <div class="spinner-custom"></div>
        <p>${message}</p>
    `;
    document.body.appendChild(overlay);
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.remove();
}

// ---- Form submit with loading ----
document.addEventListener('submit', function(e) {
    const form = e.target;
    if (form.id === 'predictForm') {
        const checked = form.querySelectorAll('input[name="symptoms[]"]:checked').length;
        if (checked < 2) {
            e.preventDefault();
            showAlert('Please select at least 2 symptoms for accurate prediction.', 'warning');
            return;
        }
        showLoading('🧬 Analyzing your symptoms...');
    }
});

// ---- Dynamic alert ----
function showAlert(message, type = 'info') {
    const icons = {
        danger: 'fa-circle-exclamation',
        success: 'fa-circle-check',
        warning: 'fa-triangle-exclamation',
        info: 'fa-circle-info',
    };
    
    const alertEl = document.createElement('div');
    alertEl.className = `alert alert-${type} glass-alert alert-dismissible fade show`;
    alertEl.innerHTML = `
        <i class="fas ${icons[type]} me-2"></i>${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.main-content .container');
    if (container) {
        container.insertBefore(alertEl, container.firstChild);
        setTimeout(() => alertEl.remove(), 5000);
    }
}

// ---- Delete confirmation ----
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this report?')) {
        // Build base path dynamically for CI4 routing
        const basePath = document.querySelector('meta[name="base-url"]')?.content || '';
        window.location.href = `${basePath}history/delete/${id}`;
    }
}

// ---- Smooth number counter ----
function animateCounter(element, target, duration = 1000) {
    let start = 0;
    const increment = target / (duration / 16);
    
    function update() {
        start += increment;
        if (start >= target) {
            element.textContent = target;
            return;
        }
        element.textContent = Math.floor(start);
        requestAnimationFrame(update);
    }
    
    update();
}

// Initialize counters on page load
document.querySelectorAll('[data-counter]').forEach(el => {
    const target = parseInt(el.getAttribute('data-counter'));
    if (target > 0) animateCounter(el, target);
});

// ---- Password toggle ----
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = event.currentTarget.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
