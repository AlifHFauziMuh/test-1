<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanModel extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'tanggal',
        'kegiatan',
        'created_at'
    ];

    protected $useTimestamps = false;

    public function getLaporanWithUser()
    {
        return $this->select('laporan.*, users.nama, users.divisi, users.posisi')
                    ->join('users', 'users.id = laporan.user_id', 'left')
                    ->orderBy('laporan.id', 'DESC')
                    ->findAll();
    }

    public function getLaporanByUser($userId)
    {
        return $this->select('laporan.*, users.nama')
                    ->join('users', 'users.id = laporan.user_id', 'left')
                    ->where('laporan.user_id', $userId)
                    ->orderBy('laporan.id', 'DESC')
                    ->findAll();
    }
}
