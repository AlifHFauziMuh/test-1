<?php

namespace App\Controllers;

use App\Models\UserModel;

class AdminUser extends BaseController
{
    public function index()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/');
        }

        $model = new UserModel();

        $search        = $this->request->getGet('search');
        $filter_divisi = $this->request->getGet('divisi');

        $builder = $model;

        if ($search) {
            $builder = $builder->groupStart()
                ->like('nama', $search)
                ->orLike('email', $search)
                ->groupEnd();
        }

        if ($filter_divisi) {
            $builder = $builder->where('divisi', $filter_divisi);
        }

        $data['users'] = $builder->orderBy('nama', 'ASC')->findAll();
        $data['edit']  = null;

        if ($this->request->getGet('edit')) {
            $data['edit'] = $model->find($this->request->getGet('edit'));
        }

        $data['search'] = $search;
        $data['filter_divisi'] = $filter_divisi;

        $data['divisi_list'] = [
            'HRD',
            'Marketing dan Kerjasama',
            'Keuangan',
            'Audit',
            'General Affair',
            'Gudang dan Rumah Tangga',
            'RND',
            'Purchasing',
            'Business Development',
            'Pengawas Internal',
            'Operasional'
        ];

        return view('admin/manage_user', $data);
    }


    public function save()
    {
        $model = new UserModel();

        $id = $this->request->getPost('id');

        $data = [
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'divisi'        => $this->request->getPost('divisi'),
            'posisi'        => $this->request->getPost('posisi'),
            'alamat'        => $this->request->getPost('alamat'),
            'lat'           => $this->request->getPost('lat'),
            'lng'           => $this->request->getPost('lng'),
            'email_asli'    => $this->request->getPost('email_asli'),
            'role'          => 'user',
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/admin/users');
    }

    public function delete($id)
    {
        $model = new UserModel();
        $model->delete($id);

        return redirect()->to('/admin/users');
    }

    public function searchUser()
    {
        $keyword = $this->request->getGet('q');
        $results = [];

        if ($keyword) {
            $users = (new UserModel())
                ->select('id, nama')
                ->like('nama', $keyword)
                ->where('role', 'user')
                ->orderBy('nama', 'ASC')
                ->findAll(10); // maksimal 10 hasil

            foreach ($users as $u) {
                $results[] = [
                    'id'   => $u['id'],
                    'nama' => $u['nama']
                ];
            }
        }

        return $this->response->setJSON($results);
    }

}
