<?php

namespace App\Controllers;
use App\Models\UserModel;

class Profile extends BaseController
{
    public function index()
    {
        if (!session()->get('login')) {
            return redirect()->to('/');
        }

        $model = new UserModel();

        $data['user'] = $model->find(session()->get('id'));

        return view('profile', $data);
    }

    public function update()
    {
        if (!session()->get('login')) {
            return redirect()->to('/');
        }

        $model = new UserModel();
        $id    = session()->get('id');

        $data = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email')
        ];

        // jika password diisi
        if ($this->request->getPost('password') != '') {
            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );
        }

        $model->update($id, $data);

        // update juga session agar nama langsung berubah di sidebar
        session()->set('nama', $data['nama']);

        return redirect()->to('/profile')
                         ->with('success', 'Profil berhasil diperbarui');
    }
}
