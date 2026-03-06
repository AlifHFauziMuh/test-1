<?php

namespace App\Models;
use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'tanggal',
        'status',
        'jam_masuk',
        'terlambat_menit'
    ];

    protected $useTimestamps = true;
}