<?php

namespace App\Controllers;
use App\Models\OutletModel;

class AdminOutlet extends BaseController
{
    public function index()
    {
        if(session()->get('role') != 'admin'){
            return redirect()->to('/');
        }

        $model  = new OutletModel();
        $search = $this->request->getGet('search');

        $builder = $model;

        if($search){
            $builder = $builder->like('nama_outlet',$search);
        }

        $data['outlets'] = $builder->orderBy('nama_outlet', 'ASC')->findAll();
        $data['search']  = $search;

        $data['edit'] = null;
        if($this->request->getGet('edit')){
            $data['edit'] = $model->find($this->request->getGet('edit'));
        }

        return view('admin/manage_outlet',$data);
    }

    public function save()
    {
        $model = new OutletModel();

        $id = $this->request->getPost('id');

        $data = [
            'nama_outlet' => $this->request->getPost('nama_outlet'),
            'alamat'      => $this->request->getPost('alamat'),
            'lat'         => $this->request->getPost('lat'),
            'lng'         => $this->request->getPost('lng')
        ];

        if($id){
            $model->update($id,$data);
        }else{
            $model->insert($data);
        }

        return redirect()->to('/admin/outlets');
    }

    public function delete($id)
    {
        $model = new OutletModel();
        $model->delete($id);

        return redirect()->to('/admin/outlets');
    }
}
