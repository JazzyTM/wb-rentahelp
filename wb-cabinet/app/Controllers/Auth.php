<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->getMethod() === 'POST') {
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            $user = $this->userModel->getUserByEmail($email);

            if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
                $this->session->set([
                    'user_id' => $user['id'],
                    'user_email' => $user['email'],
                    'user_name' => $user['first_name'] . ' ' . $user['last_name'],
                    'logged_in' => true
                ]);

                return redirect()->to('/dashboard');
            } else {
                $data['error'] = 'Неверный email или пароль';
            }
        }

        return view('auth/login', $data ?? []);
    }

    public function register()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->getMethod() === 'POST') {
            $data = [
                'email' => $this->request->getPost('email'),
                'password' => $this->request->getPost('password'),
                'first_name' => $this->request->getPost('first_name'),
                'last_name' => $this->request->getPost('last_name'),
            ];

            if ($this->userModel->insert($data)) {
                $this->session->setFlashdata('success', 'Регистрация успешна! Войдите в систему.');
                return redirect()->to('/auth/login');
            } else {
                $viewData['errors'] = $this->userModel->errors();
            }
        }

        return view('auth/register', $viewData ?? []);
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/auth/login');
    }
}