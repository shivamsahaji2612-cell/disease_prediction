<?php

namespace App\Controllers;

use App\Models\ReportModel;

class History extends BaseController
{
    public function index()
    {
        $reportModel = new ReportModel();
        $userId = $this->session->get('user_id');

        $total = $reportModel->getTotalByUser($userId);
        $reports = $reportModel->getPaginatedByUser($userId, 10);
        $pager = $reportModel->pager;

        $data = [
            'pageTitle'       => 'Report History',
            'pageDescription' => 'View all your past disease prediction reports.',
            'currentPage'     => 'history',
            'isLoggedIn'      => true,
            'session'         => $this->session,
            'reports'         => $reports,
            'total'           => $total,
            'pager'           => $pager,
        ];

        return view('layouts/header', $data)
             . view('history', $data)
             . view('layouts/footer', $data);
    }

    public function delete($id = null)
    {
        if ($id) {
            $reportModel = new ReportModel();
            $userId = $this->session->get('user_id');
            $reportModel->deleteByUser((int) $id, $userId);
            $this->session->setFlashdata('success', 'Report deleted successfully.');
        }

        return redirect()->to(base_url('history'));
    }
}
