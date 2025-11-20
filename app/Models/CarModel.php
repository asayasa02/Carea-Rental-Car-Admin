<?php

namespace App\Models;

use CodeIgniter\Model;

class CarModel extends Model
{
    protected $table = 'cars';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'brand','model','license_plate','year','color','price_per_day','status','created_at','updated_at'
    ];

    // optional server-side validation (create only)
    protected $validationRules = [
        'brand'         => 'required',
        'model'         => 'required',
        'license_plate' => 'required'
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected bool $allowEmptyInserts = false;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}