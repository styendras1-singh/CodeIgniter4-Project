<?php

namespace App\Models;

use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;

class UserModel extends ShieldUserModel
{
    public function __construct()
    {
        parent::__construct();
        
        // Append custom allowed fields for our database schema
        $this->allowedFields[] = 'role_id';
        $this->allowedFields[] = 'profile_photo';
    }
}
