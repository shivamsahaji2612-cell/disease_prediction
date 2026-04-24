<?php

namespace App\Controllers;

class About extends BaseController
{
    public function index()
    {
        $data = [
            'pageTitle'       => 'About',
            'pageDescription' => 'Learn about the Disease Prediction System, its technology stack, and how it works.',
            'currentPage'     => 'about',
            'isLoggedIn'      => $this->isLoggedIn(),
            'session'         => $this->session,
        ];

        return view('layouts/header', $data)
             . view('about', $data)
             . view('layouts/footer', $data);
    }
}
