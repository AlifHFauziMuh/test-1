<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanFileModel extends Model
{
    protected $table = 'laporan_files';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'laporan_id',
        'file_name',
        'file_path',
        'file_type'
    ];
}
