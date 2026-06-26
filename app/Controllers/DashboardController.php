<?php

namespace App\Controllers;

use App\Controllers\BaseController;
//use CodeIgniter\HTTP\ResponseInterface;

use App\Models\EmployeeModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        if (! auth()->loggedIn()) {
            return redirect()->to('/login');
        }

        $employeeModel = new EmployeeModel();
        $userModel = new UserModel();

        $data = [
            'totalEmployees' => $employeeModel->countAllResults(),
            'totalUsers'     => $userModel->countAllResults(),
        ];

        return view('dashboard', $data);
    }
}