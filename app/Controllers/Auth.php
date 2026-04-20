<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return redirect()->to('/login');
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        helper(['form']);
        $data = [];

        if ($this->request->getMethod() == 'post' || $this->request->getMethod() == 'POST') {
            $rules = [
                'email' => 'required|valid_email',
                'password' => 'required|min_length[4]'
            ];

            if ($this->validate($rules)) {
                $model = new UserModel();
                $user = $model->getUserWithRole($this->request->getVar('email'));

                if ($user && $user['is_active'] == 1) {
                    if (password_verify($this->request->getVar('password'), $user['password_hash'])) {
                        $this->setUserSession($user);
                        return redirect()->to('/dashboard');
                    }
                }
                $data['error'] = 'Invalid login credentials or inactive account.';
            } else {
                $data['validation'] = $this->validator;
            }
        }

        echo view('templates/header', ['title' => 'Login - LMS']);
        echo view('auth/login', $data);
        echo view('templates/footer');
    }

    private function setUserSession($user)
    {
        $data = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role_id' => $user['role_id'],
            'role' => strtolower($user['role_name']),
            'isLoggedIn' => true,
        ];
        session()->set($data);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
