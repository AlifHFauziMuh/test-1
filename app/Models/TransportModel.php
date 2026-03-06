<?php

namespace App\Models;

use CodeIgniter\Model;

class TransportModel extends Model
{
    protected $table = 'transport';
    protected $primaryKey = 'id';
    
    protected $allowedFields = [
        'user_id',
        'tanggal',
        'total',
        'outlet1_id',
        'outlet1_label',
        'outletcustom1_lat',
        'outletcustom1_lng',
        'jarak1',
        'biaya1',
        'outlet2_id',
        'outlet2_label',
        'outletcustom2_lat',
        'outletcustom2_lng',
        'jarak2',
        'biaya2',
        'outlet3_id',
        'outlet3_label',
        'outletcustom3_lat',
        'outletcustom3_lng',
        'jarak3',
        'biaya3',
        'outlet4_id',
        'outlet4_label',
        'outletcustom4_lat',
        'outletcustom4_lng',
        'jarak4',
        'biaya4',
        'outlet5_id',
        'outlet5_label',
        'outletcustom5_lat',
        'outletcustom5_lng',
        'jarak5',
        'biaya5',
        'outlet6_id',
        'outlet6_label',
        'outletcustom6_lat',
        'outletcustom6_lng',
        'jarak6',
        'biaya6',
        'outlet7_id',
        'outlet7_label',
        'outletcustom7_lat',
        'outletcustom7_lng',
        'jarak7',
        'biaya7',
        'outlet8_id',
        'outlet8_label',
        'outletcustom8_lat',
        'outletcustom8_lng',
        'jarak8',
        'biaya8',
        'outlet9_id',
        'outlet9_label',
        'outletcustom9_lat',
        'outletcustom9_lng',
        'jarak9',
        'biaya9',
        'outlet10_id',
        'outlet10_label',
        'outletcustom10_lat',
        'outletcustom10_lng',
        'jarak10',
        'biaya10'
    ];
}
