<?php

namespace App\Controllers;

use App\Models\ReportModel;

class Predict extends BaseController
{
    public function index()
    {
        $allSymptoms = getAllSymptoms();

        // Group symptoms by category
        $categories = [];
        foreach ($allSymptoms as $key => $symptom) {
            $cat = $symptom['category'];
            if (!isset($categories[$cat])) {
                $categories[$cat] = [];
            }
            $categories[$cat][$key] = $symptom;
        }

        $catIcons = [
            'General'       => 'fa-user',
            'Respiratory'   => 'fa-lungs',
            'Digestive'     => 'fa-stomach',
            'Neurological'  => 'fa-brain',
            'Skin'          => 'fa-hand-dots',
            'Cardiac'       => 'fa-heart-pulse',
        ];

        $data = [
            'pageTitle'       => 'Predict Disease',
            'pageDescription' => 'Select your symptoms and get instant disease prediction.',
            'currentPage'     => 'predict',
            'isLoggedIn'      => true,
            'session'         => $this->session,
            'categories'      => $categories,
            'catIcons'        => $catIcons,
        ];

        return view('layouts/header', $data)
             . view('predict', $data)
             . view('layouts/footer', $data);
    }

    public function result()
    {
        $selectedSymptoms = $this->request->getPost('symptoms') ?? [];

        if (count($selectedSymptoms) < 2) {
            $this->session->setFlashdata('error', 'Please select at least 2 symptoms.');
            return redirect()->to(base_url('predict'));
        }

        $allSymptoms = getAllSymptoms();

        // Run prediction
        $predictions = predictDiseases($selectedSymptoms);

        // Get readable symptom labels
        $symptomLabels = [];
        foreach ($selectedSymptoms as $s) {
            if (isset($allSymptoms[$s])) {
                $symptomLabels[] = $allSymptoms[$s]['label'];
            }
        }

        // Save top result to database
        $savedId = null;
        $topResult = !empty($predictions) ? $predictions[0]['disease'] : 'No match found';

        try {
            $reportModel = new ReportModel();
            $userId = $this->session->get('user_id');
            $symptomsStr = implode(', ', $symptomLabels);

            $savedId = $reportModel->insert([
                'user_id'  => $userId,
                'symptoms' => $symptomsStr,
                'result'   => $topResult,
            ]);
        } catch (\Exception $e) {
            // DB save failed, still show results
        }

        $data = [
            'pageTitle'        => 'Prediction Result',
            'pageDescription'  => 'View your disease prediction results based on selected symptoms.',
            'currentPage'      => 'predict',
            'isLoggedIn'       => true,
            'session'          => $this->session,
            'selectedSymptoms' => $selectedSymptoms,
            'predictions'      => $predictions,
            'allSymptoms'      => $allSymptoms,
            'savedId'          => $savedId,
        ];

        return view('layouts/header', $data)
             . view('result', $data)
             . view('layouts/footer', $data);
    }
}
