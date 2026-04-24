<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        // Redirect if already logged in
        if ($this->isLoggedIn()) {
            return redirect()->to(base_url('dashboard'));
        }

        $data = [
            'pageTitle'       => 'Login',
            'pageDescription' => 'Login to the Disease Prediction System to access predictions and reports.',
            'currentPage'     => 'login',
            'isLoggedIn'      => false,
            'session'         => $this->session,
            'errors'          => [],
            'oldEmail'        => '',
        ];

        return view('layouts/header', $data)
             . view('auth/login', $data)
             . view('layouts/footer', $data);
    }

    public function loginSubmit()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to(base_url('dashboard'));
        }

        $email = trim($this->request->getPost('email') ?? '');
        $password = $this->request->getPost('password') ?? '';
        $errors = [];
        $oldEmail = $email;

        if (empty($email)) $errors[] = 'Email is required.';
        if (empty($password)) $errors[] = 'Password is required.';

        if (empty($errors)) {
            $userModel = new UserModel();
            $user = $userModel->where('email', $email)->first();

            if ($user && password_verify($password, $user['password'])) {
                // Login success
                $this->session->set([
                    'user_id'    => $user['id'],
                    'user_name'  => $user['name'],
                    'user_email' => $user['email'],
                ]);

                $this->session->setFlashdata('success', 'Welcome back, ' . $user['name'] . '!');
                return redirect()->to(base_url('dashboard'));
            } else {
                $errors[] = 'Invalid email or password.';
            }
        }

        $data = [
            'pageTitle'       => 'Login',
            'pageDescription' => 'Login to the Disease Prediction System to access predictions and reports.',
            'currentPage'     => 'login',
            'isLoggedIn'      => false,
            'session'         => $this->session,
            'errors'          => $errors,
            'oldEmail'        => $oldEmail,
        ];

        return view('layouts/header', $data)
             . view('auth/login', $data)
             . view('layouts/footer', $data);
    }

    public function register()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to(base_url('dashboard'));
        }

        $data = [
            'pageTitle'       => 'Register',
            'pageDescription' => 'Create your account to start predicting diseases.',
            'currentPage'     => 'register',
            'isLoggedIn'      => false,
            'session'         => $this->session,
            'errors'          => [],
            'old'             => ['name' => '', 'email' => ''],
        ];

        return view('layouts/header', $data)
             . view('auth/register', $data)
             . view('layouts/footer', $data);
    }

    public function registerSubmit()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to(base_url('dashboard'));
        }

        $name = trim($this->request->getPost('name') ?? '');
        $email = trim($this->request->getPost('email') ?? '');
        $password = $this->request->getPost('password') ?? '';
        $confirmPassword = $this->request->getPost('confirm_password') ?? '';

        $errors = [];
        $old = ['name' => $name, 'email' => $email];

        // Validation
        if (empty($name)) $errors[] = 'Name is required.';
        if (strlen($name) < 2) $errors[] = 'Name must be at least 2 characters.';
        if (empty($email)) $errors[] = 'Email is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
        if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
        if ($password !== $confirmPassword) $errors[] = 'Passwords do not match.';

        if (empty($errors)) {
            $userModel = new UserModel();

            // Check if email already exists
            if ($userModel->where('email', $email)->first()) {
                $errors[] = 'This email is already registered. Please login instead.';
            }

            if (empty($errors)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $userId = $userModel->insert([
                    'name'     => $name,
                    'email'    => $email,
                    'password' => $hashedPassword,
                ]);

                if ($userId) {
                    // Auto login after registration
                    $this->session->set([
                        'user_id'    => $userId,
                        'user_name'  => $name,
                        'user_email' => $email,
                    ]);

                    $this->session->setFlashdata('success', 'Account created successfully! Welcome, ' . $name . '!');
                    return redirect()->to(base_url('dashboard'));
                } else {
                    $errors[] = 'Registration failed. Please try again.';
                }
            }
        }

        $data = [
            'pageTitle'       => 'Register',
            'pageDescription' => 'Create your account to start predicting diseases.',
            'currentPage'     => 'register',
            'isLoggedIn'      => false,
            'session'         => $this->session,
            'errors'          => $errors,
            'old'             => $old,
        ];

        return view('layouts/header', $data)
             . view('auth/register', $data)
             . view('layouts/footer', $data);
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(base_url('login'));
    }
}
