<?php

/**
 * Disease Prediction Helper
 * Contains all prediction rules, symptoms data, and prediction engine logic
 */

if (!function_exists('getPredictionRules')) {
    function getPredictionRules(): array
    {
        return [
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
        ];
    }
}

if (!function_exists('getAllSymptoms')) {
    function getAllSymptoms(): array
    {
        return [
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
        ];
    }
}

if (!function_exists('getCancerMarkers')) {
    function getCancerMarkers(): array
    {
        return [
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
    }
}

if (!function_exists('predictDiseases')) {
    /**
     * Disease Prediction Engine
     * Matches selected symptoms against predefined rules
     */
    function predictDiseases(array $selectedSymptoms): array
    {
        $results = [];
        $rules = getPredictionRules();

        foreach ($rules as $rule) {
            $ruleSymptoms = $rule['symptoms'];
            $matched = array_intersect($selectedSymptoms, $ruleSymptoms);
            $matchCount = count($matched);
            $totalRequired = count($ruleSymptoms);
            $matchPercentage = round(($matchCount / $totalRequired) * 100);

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
        usort($results, function ($a, $b) {
            return $b['match_percentage'] - $a['match_percentage'];
        });

        return $results;
    }
}
