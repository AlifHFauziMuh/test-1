<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama',
        'email',
        'password',
        'divisi',
        'posisi',
        'alamat',
        'lat',
        'lng',
        'email_asli',
        'role',
        'nama_fingerprint'
    ];

    protected $useTimestamps = true;
}
