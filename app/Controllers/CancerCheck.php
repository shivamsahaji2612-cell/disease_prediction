<?php

namespace App\Controllers;

class CancerCheck extends BaseController
{
    public function index()
    {
        $mutationMarkers = getCancerMarkers();

        $data = [
            'pageTitle'        => 'Cancer DNA Analysis',
            'pageDescription'  => 'Analyze patient DNA sequence to check for cancer-related genetic mutations.',
            'currentPage'      => 'cancer',
            'isLoggedIn'       => true,
            'session'          => $this->session,
            'mutationMarkers'  => $mutationMarkers,
        ];

        return view('layouts/header', $data)
             . view('cancer_check', $data)
             . view('layouts/footer', $data);
    }

    public function result()
    {
        // Process cancer DNA analysis result
        $patientName   = $this->request->getPost('patient_name') ?? '';
        $patientAge    = $this->request->getPost('patient_age') ?? '';
        $patientGender = $this->request->getPost('patient_gender') ?? '';
        $dnaSequence   = $this->request->getPost('dna_sequence') ?? '';
        $biomarkers    = $this->request->getPost('biomarkers') ?? [];
        $riskFactors   = $this->request->getPost('risk_factors') ?? [];

        $mutationMarkers = getCancerMarkers();

        // Analyze DNA for mutation patterns
        $dnaUpper = strtoupper($dnaSequence);
        $detectedMutations = [];

        $mutationPatterns = [
            'brca1'  => ['BRCA1MUTATEDSEQ', 'BRCA1MUT'],
            'brca2'  => ['BRCA2MUTATEDSEQ', 'BRCA2MUT'],
            'tp53'   => ['TP53TUMORSUPPRESSORLOSS', 'TP53MUT'],
            'kras'   => ['KRASG12VMUTATIONFOUND', 'KRASMUT'],
            'egfr'   => ['EGFRMUTATIONDETECTED', 'EGFRMUT'],
            'apc'    => ['APCMUTATIONFOUND', 'APCMUT'],
            'her2'   => ['HER2AMPLIFICATION', 'HER2MUT'],
            'braf'   => ['BRAFV600EMUTANT', 'BRAFMUT'],
            'alk'    => ['ALKFUSIONGENE', 'ALKMUT'],
            'pik3ca' => ['PIK3CAMUTATION', 'PIK3CAMUT'],
        ];

        foreach ($mutationPatterns as $gene => $patterns) {
            foreach ($patterns as $pattern) {
                if (strpos($dnaUpper, $pattern) !== false) {
                    $detectedMutations[] = $gene;
                    break;
                }
            }
        }

        // Combine DNA-detected mutations with selected biomarkers
        $allDetected = array_unique(array_merge($detectedMutations, $biomarkers));

        // Calculate risk score
        $riskScore = 0;
        $riskScore += count($allDetected) * 15;
        $riskScore += count($riskFactors) * 8;
        if ($patientAge > 50) $riskScore += 10;
        if ($patientAge > 65) $riskScore += 10;
        $riskScore = min($riskScore, 100);

        $riskLevel = 'Low';
        $riskColor = '#10b981';
        if ($riskScore >= 60) {
            $riskLevel = 'High';
            $riskColor = '#ef4444';
        } elseif ($riskScore >= 30) {
            $riskLevel = 'Moderate';
            $riskColor = '#f59e0b';
        }

        $data = [
            'pageTitle'          => 'Cancer Analysis Result',
            'pageDescription'    => 'Results of your DNA cancer mutation analysis.',
            'currentPage'        => 'cancer',
            'isLoggedIn'         => true,
            'session'            => $this->session,
            'patientName'        => $patientName,
            'patientAge'         => $patientAge,
            'patientGender'      => $patientGender,
            'dnaSequence'        => $dnaSequence,
            'detectedMutations'  => $allDetected,
            'riskFactors'        => $riskFactors,
            'riskScore'          => $riskScore,
            'riskLevel'          => $riskLevel,
            'riskColor'          => $riskColor,
            'mutationMarkers'    => $mutationMarkers,
        ];

        return view('layouts/header', $data)
             . view('cancer_result', $data)
             . view('layouts/footer', $data);
    }
}
