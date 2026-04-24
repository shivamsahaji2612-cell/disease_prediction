<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'pageTitle'       => 'Disease Prediction System',
            'pageDescription' => 'Web-based Disease Prediction System using PHP and MySQL. Enter your symptoms and get instant disease prediction using rule-based logic.',
            'currentPage'     => 'home',
            'isLoggedIn'      => $this->isLoggedIn(),
            'session'         => $this->session,
        ];

        return view('layouts/header', $data)
             . view('home', $data)
             . view('layouts/footer', $data);
    }
}
