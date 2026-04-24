<?php

namespace App\Controllers;

use App\Models\ReportModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $reportModel = new ReportModel();
        $userId = $this->session->get('user_id');

        $totalReports   = $reportModel->getTotalByUser($userId);
        $todayReports   = $reportModel->getTodayCountByUser($userId);
        $uniqueDiseases = $reportModel->getUniqueDiseasesByUser($userId);
        $mostCommon     = $reportModel->getMostCommonByUser($userId);
        $recentReports  = $reportModel->getRecentByUser($userId, 5);

        $data = [
            'pageTitle'       => 'Dashboard',
            'pageDescription' => 'View your prediction statistics and recent reports.',
            'currentPage'     => 'dashboard',
            'isLoggedIn'      => true,
            'session'         => $this->session,
            'totalReports'    => $totalReports,
            'todayReports'    => $todayReports,
            'uniqueDiseases'  => $uniqueDiseases,
            'mostCommon'      => $mostCommon,
            'recentReports'   => $recentReports,
        ];

        return view('layouts/header', $data)
             . view('dashboard', $data)
             . view('layouts/footer', $data);
    }
}
