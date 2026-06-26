<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PermissionModel;
use App\Models\RolePermissionModel;

class PermissionController extends BaseController
{
    public function index()
    {
        $permissionModel = new PermissionModel();
        $data['permissions'] = $permissionModel->findAll();

        return view('User Management/permissions', $data);
    }

    public function create()
    {
        return view('User Management/permissions_create');
    }

    public function store()
    {
        $permissionModel = new PermissionModel();

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]|is_unique[permissions.name]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $permissionData = [
            'name' => $this->request->getPost('name')
        ];

        if ($permissionModel->insert($permissionData)) {
            return redirect()->to('/permissions')->with('success', 'Permission created successfully.');
        }

        return redirect()->back()->withInput()->with('errors', $permissionModel->errors());
    }

    public function edit($id)
    {
        $permissionModel = new PermissionModel();
        $permission = $permissionModel->find($id);

        if (!$permission) {
            return redirect()->to('/permissions')->with('error', 'Permission not found.');
        }

        return view('User Management/permissions_edit', [
            'permission' => $permission
        ]);
    }

    public function update($id)
    {
        $permissionModel = new PermissionModel();
        $permission = $permissionModel->find($id);

        if (!$permission) {
            return redirect()->to('/permissions')->with('error', 'Permission not found.');
        }

        $rules = [
            'name' => "required|min_length[3]|max_length[100]|is_unique[permissions.name,id,{$id}]"
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $permissionData = [
            'name' => $this->request->getPost('name')
        ];

        if ($permissionModel->update($id, $permissionData)) {
            return redirect()->to('/permissions')->with('success', 'Permission updated successfully.');
        }

        return redirect()->back()->withInput()->with('errors', $permissionModel->errors());
    }

    public function delete($id)
    {
        $permissionModel = new PermissionModel();

        // Remove from role_permissions first
        $rolePermissionModel = new RolePermissionModel();
        $rolePermissionModel->deleteByPermissionId((int)$id);

        // Delete permission
        $permissionModel->delete($id);

        return redirect()->to('/permissions')->with('success', 'Permission deleted successfully.');
    }
}
