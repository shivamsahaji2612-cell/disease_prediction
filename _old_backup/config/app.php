<?php
/**
 * Application Configuration
 * Disease Prediction System
 * Reads settings from .env file
 */

session_start();

require_once __DIR__ . '/env.php';

define('APP_NAME', env('APP_NAME', 'Disease Prediction System'));
define('APP_VERSION', env('APP_VERSION', '1.0.0'));
define('APP_URL', env('APP_URL', 'http://localhost/Project'));
define('APP_DEBUG', env('APP_DEBUG', false));

/**
 * Disease Prediction Rules
 * Maps symptom combinations to diseases
 */
define('PREDICTION_RULES', [
    [
        'disease' => 'Flu (Influenza)',
        'symptoms' => ['fever', 'cough', 'fatigue', 'body_ache'],
        'min_match' => 3,
        'icon' => 'fa-head-side-cough',
        'color' => '#ef4444',
        'severity' => 'Moderate',
        'description' => 'Influenza is a viral infection that attacks your respiratory system. Rest, fluids, and antiviral medications may help.',
        'advice' => 'Take rest, drink plenty of fluids, and consult a doctor if symptoms persist for more than a week.',
    ],
    [
        'disease' => 'Common Cold',
        'symptoms' => ['sneezing', 'runny_nose', 'sore_throat', 'cough'],
        'min_match' => 3,
        'icon' => 'fa-disease',
        'color' => '#3b82f6',
        'severity' => 'Mild',
        'description' => 'The common cold is a viral infection of your nose and throat. It is usually harmless and resolves within 7-10 days.',
        'advice' => 'Rest well, stay hydrated, use saline nasal drops, and take vitamin C supplements.',
    ],
    [
        'disease' => 'Viral Infection',
        'symptoms' => ['fever', 'headache', 'fatigue'],
        'min_match' => 2,
        'icon' => 'fa-virus',
        'color' => '#f59e0b',
        'severity' => 'Moderate',
        'description' => 'A viral infection causing fever without respiratory symptoms. Usually resolves on its own.',
        'advice' => 'Monitor temperature, take paracetamol if needed, drink fluids, and rest.',
    ],
    [
        'disease' => 'Gastroenteritis',
        'symptoms' => ['nausea', 'vomiting', 'diarrhea', 'stomach_pain'],
        'min_match' => 2,
        'icon' => 'fa-stomach',
        'color' => '#8b5cf6',
        'severity' => 'Moderate',
        'description' => 'Gastroenteritis is an inflammation of the stomach and intestines, typically caused by viral or bacterial infection.',
        'advice' => 'Stay hydrated with ORS, eat light bland food, avoid dairy and spicy food.',
    ],
    [
        'disease' => 'Migraine',
        'symptoms' => ['headache', 'nausea', 'dizziness', 'sensitivity_to_light'],
        'min_match' => 2,
        'icon' => 'fa-brain',
        'color' => '#ec4899',
        'severity' => 'Moderate',
        'description' => 'Migraine is a neurological condition characterized by intense, debilitating headaches, often accompanied by nausea.',
        'advice' => 'Rest in a dark quiet room, apply cold compress, take pain relief medication.',
    ],
    [
        'disease' => 'Typhoid Fever',
        'symptoms' => ['fever', 'stomach_pain', 'weakness', 'loss_of_appetite'],
        'min_match' => 3,
        'icon' => 'fa-temperature-high',
        'color' => '#dc2626',
        'severity' => 'Severe',
        'description' => 'Typhoid fever is a bacterial infection that can spread through contaminated food and water.',
        'advice' => 'See a doctor immediately. Antibiotics are required. Maintain hygiene and drink boiled water.',
    ],
    [
        'disease' => 'Dengue Fever',
        'symptoms' => ['fever', 'body_ache', 'rash', 'fatigue', 'headache'],
        'min_match' => 3,
        'icon' => 'fa-mosquito',
        'color' => '#f97316',
        'severity' => 'Severe',
        'description' => 'Dengue is a mosquito-borne viral infection causing severe flu-like illness. Can be life-threatening.',
        'advice' => 'Seek medical attention immediately. Monitor platelet count. Stay hydrated and avoid aspirin.',
    ],
    [
        'disease' => 'Allergic Reaction',
        'symptoms' => ['sneezing', 'rash', 'itching', 'runny_nose'],
        'min_match' => 2,
        'icon' => 'fa-allergies',
        'color' => '#14b8a6',
        'severity' => 'Mild',
        'description' => 'An allergic reaction occurs when your immune system overreacts to a substance that is normally harmless.',
        'advice' => 'Identify and avoid allergens. Take antihistamines. Consult an allergist if recurring.',
    ],
    [
        'disease' => 'Anemia / Weakness',
        'symptoms' => ['fatigue', 'weakness', 'dizziness', 'shortness_of_breath'],
        'min_match' => 2,
        'icon' => 'fa-droplet',
        'color' => '#6366f1',
        'severity' => 'Moderate',
        'description' => 'Anemia is a condition where you lack enough healthy red blood cells to carry adequate oxygen to your tissues.',
        'advice' => 'Eat iron-rich foods, take iron supplements, and get blood tests done.',
    ],
    [
        'disease' => 'COVID-19 (Suspected)',
        'symptoms' => ['fever', 'cough', 'shortness_of_breath', 'loss_of_taste', 'fatigue'],
        'min_match' => 3,
        'icon' => 'fa-lungs-virus',
        'color' => '#e11d48',
        'severity' => 'Severe',
        'description' => 'COVID-19 is a respiratory illness caused by the SARS-CoV-2 virus. Seek testing and medical advice.',
        'advice' => 'Get tested immediately. Self-isolate. Monitor oxygen levels. Seek emergency care if breathing difficulty worsens.',
    ],
    [
        'disease' => 'Malaria',
        'symptoms' => ['fever', 'chills', 'sweating', 'headache', 'body_ache'],
        'min_match' => 3,
        'icon' => 'fa-bugs',
        'color' => '#84cc16',
        'severity' => 'Severe',
        'description' => 'Malaria is a life-threatening disease caused by parasites transmitted through mosquito bites.',
        'advice' => 'Consult a doctor immediately for blood test. Anti-malarial drugs are essential.',
    ],
    [
        'disease' => 'Hypertension Symptoms',
        'symptoms' => ['headache', 'dizziness', 'chest_pain', 'shortness_of_breath'],
        'min_match' => 2,
        'icon' => 'fa-heart-pulse',
        'color' => '#be123c',
        'severity' => 'Severe',
        'description' => 'High blood pressure can cause headaches, dizziness, and chest pain. Requires medical attention.',
        'advice' => 'Check blood pressure regularly. Reduce salt intake. Exercise daily. See a cardiologist.',
    ],
]);

/**
 * All available symptoms
 */
define('ALL_SYMPTOMS', [
    'fever' => ['label' => 'Fever', 'icon' => 'fa-temperature-high', 'category' => 'General'],
    'cough' => ['label' => 'Cough', 'icon' => 'fa-head-side-cough', 'category' => 'Respiratory'],
    'fatigue' => ['label' => 'Fatigue / Tiredness', 'icon' => 'fa-bed', 'category' => 'General'],
    'headache' => ['label' => 'Headache', 'icon' => 'fa-head-side-virus', 'category' => 'General'],
    'body_ache' => ['label' => 'Body Ache / Muscle Pain', 'icon' => 'fa-person-falling', 'category' => 'General'],
    'weakness' => ['label' => 'Weakness', 'icon' => 'fa-battery-quarter', 'category' => 'General'],
    'sore_throat' => ['label' => 'Sore Throat', 'icon' => 'fa-comment-medical', 'category' => 'Respiratory'],
    'sneezing' => ['label' => 'Sneezing', 'icon' => 'fa-spray-can', 'category' => 'Respiratory'],
    'runny_nose' => ['label' => 'Runny Nose', 'icon' => 'fa-droplet', 'category' => 'Respiratory'],
    'shortness_of_breath' => ['label' => 'Shortness of Breath', 'icon' => 'fa-lungs', 'category' => 'Respiratory'],
    'nausea' => ['label' => 'Nausea', 'icon' => 'fa-face-dizzy', 'category' => 'Digestive'],
    'vomiting' => ['label' => 'Vomiting', 'icon' => 'fa-glass-water', 'category' => 'Digestive'],
    'diarrhea' => ['label' => 'Diarrhea', 'icon' => 'fa-toilet', 'category' => 'Digestive'],
    'stomach_pain' => ['label' => 'Stomach Pain', 'icon' => 'fa-stomach', 'category' => 'Digestive'],
    'loss_of_appetite' => ['label' => 'Loss of Appetite', 'icon' => 'fa-utensils', 'category' => 'Digestive'],
    'dizziness' => ['label' => 'Dizziness', 'icon' => 'fa-circle-notch', 'category' => 'Neurological'],
    'sensitivity_to_light' => ['label' => 'Sensitivity to Light', 'icon' => 'fa-sun', 'category' => 'Neurological'],
    'loss_of_taste' => ['label' => 'Loss of Taste/Smell', 'icon' => 'fa-lemon', 'category' => 'Neurological'],
    'rash' => ['label' => 'Skin Rash', 'icon' => 'fa-hand-dots', 'category' => 'Skin'],
    'itching' => ['label' => 'Itching', 'icon' => 'fa-hand', 'category' => 'Skin'],
    'chest_pain' => ['label' => 'Chest Pain', 'icon' => 'fa-heart-crack', 'category' => 'Cardiac'],
    'chills' => ['label' => 'Chills / Shivering', 'icon' => 'fa-snowflake', 'category' => 'General'],
    'sweating' => ['label' => 'Excessive Sweating', 'icon' => 'fa-fire', 'category' => 'General'],
]);

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Redirect to login if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }
}

/**
 * Get current user info
 */
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
    ];
}

/**
 * Flash message helper
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
