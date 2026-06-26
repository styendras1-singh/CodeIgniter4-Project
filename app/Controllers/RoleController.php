<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RoleModel;
use App\Models\PermissionModel;
use App\Models\RolePermissionModel;

class RoleController extends BaseController
{
    public function index()
    {
        $roleModel = new RoleModel();
        $data['roles'] = $roleModel->findAll();

        return view('User Management/roles', $data);
    }

    public function create()
    {
        $permissionModel = new PermissionModel();
        $data['permissions'] = $permissionModel->findAll();
        
        return view('User Management/roles_create', $data);
    }

    public function store()
    {
        $roleModel = new RoleModel();
        
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]|is_unique[roles.name]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roleData = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ];

        if ($roleModel->insert($roleData)) {
            $roleId = $roleModel->getInsertID();

            // Sync permissions
            $permissions = $this->request->getPost('permissions') ?? [];
            $rolePermissionModel = new RolePermissionModel();
            $rolePermissionModel->syncRolePermissions($roleId, $permissions);

            return redirect()->to('/roles')->with('success', 'Role created successfully.');
        }

        return redirect()->back()->withInput()->with('errors', $roleModel->errors());
    }

    public function edit($id)
    {
        $roleModel = new RoleModel();
        $role = $roleModel->find($id);

        if (!$role) {
            return redirect()->to('/roles')->with('error', 'Role not found.');
        }

        $permissionModel = new PermissionModel();
        $permissions = $permissionModel->findAll();

        $rolePermissionModel = new RolePermissionModel();
        $assignedPermissionIds = $rolePermissionModel->getRolePermissionIds((int)$id);

        return view('User Management/roles_edit', [
            'role' => $role,
            'permissions' => $permissions,
            'assignedPermissionIds' => $assignedPermissionIds
        ]);
    }

    public function update($id)
    {
        $roleModel = new RoleModel();
        $role = $roleModel->find($id);

        if (!$role) {
            return redirect()->to('/roles')->with('error', 'Role not found.');
        }

        $rules = [
            'name' => "required|min_length[3]|max_length[100]|is_unique[roles.name,id,{$id}]"
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roleData = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ];

        if ($roleModel->update($id, $roleData)) {
            // Sync permissions
            $permissions = $this->request->getPost('permissions') ?? [];
            $rolePermissionModel = new RolePermissionModel();
            $rolePermissionModel->syncRolePermissions((int)$id, $permissions);

            return redirect()->to('/roles')->with('success', 'Role updated successfully.');
        }

        return redirect()->back()->withInput()->with('errors', $roleModel->errors());
    }

    public function delete($id)
    {
        // Prevent deleting core roles if needed, e.g., Super Admin (id: 1) or Admin (id: 2)
        if ((int)$id <= 2) {
            return redirect()->to('/roles')->with('error', 'Core roles cannot be deleted.');
        }

        $roleModel = new RoleModel();
        
        // Remove permissions first
        $rolePermissionModel = new RolePermissionModel();
        $rolePermissionModel->deleteByRoleId((int)$id);

        // Delete the role
        $roleModel->delete($id);

        return redirect()->to('/roles')->with('success', 'Role deleted successfully.');
    }
}
