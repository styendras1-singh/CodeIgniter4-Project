<?php

namespace App\Controllers;

use App\Controllers\BaseController;
//use CodeIgniter\HTTP\ResponseInterface;
use App\Models\EmployeeModel;
class EmployeeController extends BaseController
{
    public function index()
    {
        $search = $this->request->getGet('search');

        $model = new EmployeeModel();

        if ($search) {
            $model->groupStart()
                ->like('name', $search)
                ->orLike('email', $search)
                ->groupEnd();
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON($model->findAll(50));
        }

        $data['employees'] = $model->paginate(5);

        $data['pager'] = $model->pager;
        $data['search'] = $search ?? '';
        // $data['search'] = $search;

        return view('employees/index', $data);
    }

    public function create()
    {
        return view('employees/create');
    }

    public function store()
    {
        $model = new EmployeeModel();

        if (!$model->save([
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
        ])) {

            return redirect()->back()
                ->withInput()
                ->with('errors', $model->errors());
        }

        return redirect()->to('/employees');
    }

    public function edit($id)
    {
        $model = new EmployeeModel();

        $data['employee'] = $model->find($id);

        return view('employees/edit', $data);
    }

    public function update($id)
    {
        $model = new EmployeeModel();

        $model->update($id, [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
        ]);

        return redirect()->to('/employees');
    }

    public function delete($id)
    {
        $model = new EmployeeModel();

        $model->delete($id);

        return redirect()->to('/employees');
    }
}
