<?php

namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('login');
    }

    public function prosesLogin()
    {
        $session = session();
        $model   = new UserModel();

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $model->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {

            $session->set([
                'id'        => $user['id'],
                'nama'      => $user['nama'],
                'posisi'    => $user['posisi'],
                'divisi'    => $user['divisi'],
                'alamat'    => $user['alamat'],
                'role'      => $user['role'],
                'login'     => true
            ]);

            // Redirect berdasarkan role
            if ($user['role'] == 'admin') {
                return redirect()->to('/admin/dashboard');
            } else {
                return redirect()->to('/user/dashboard');
            }
        }

        return redirect()->back()->with('error', 'Email / Password salah');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
