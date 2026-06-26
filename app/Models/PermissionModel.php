<?php

namespace App\Models;

use CodeIgniter\Model;

class PermissionModel extends Model
{
    protected $table = 'permissions';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['name'];
    
    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[100]|is_unique[permissions.name,id,{id}]',
    ];
}
