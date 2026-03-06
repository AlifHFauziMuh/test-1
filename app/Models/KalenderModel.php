<?php

namespace App\Models;
use CodeIgniter\Model;

class KalenderModel extends Model
{
    protected $table = 'kalender';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'tanggal',
        'is_libur',
        'keterangan'
    ];
}