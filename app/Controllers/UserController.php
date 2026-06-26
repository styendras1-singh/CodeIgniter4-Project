<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\RoleModel;

class UserController extends BaseController
{
    public function index()
    {
        $search = $this->request->getGet('search');

        $userModel = new UserModel();

        $userModel->select('users.*, auth_identities.secret as email, roles.name as role_name')
            ->join('auth_identities', 'auth_identities.user_id = users.id AND auth_identities.type = "email_password"', 'left')
            ->join('roles', 'roles.id = users.role_id', 'left');

        if ($search) {
            $userModel->groupStart()
                ->like('users.username', $search)
                ->orLike('auth_identities.secret', $search)
                ->groupEnd();
        }

        $data['users'] = $userModel->paginate(10);
        $data['pager'] = $userModel->pager;
        $data['search'] = $search ?? '';

        // Get all roles for the edit user dropdown
        $roleModel = new RoleModel();
        $data['roles'] = $roleModel->findAll();

        return view('User Management/users', $data);
    }

    public function edit($id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }

        // Get email from identities
        $db = \Config\Database::connect();
        $identity = $db->table('auth_identities')
            ->where('user_id', $id)
            ->where('type', 'email_password')
            ->get()
            ->getRowArray();

        $user->email = $identity['secret'] ?? '';

        $roleModel = new RoleModel();
        $roles = $roleModel->findAll();

        return view('User Management/users_edit', [
            'user' => $user,
            'roles' => $roles
        ]);
    }

    public function update($id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }

        $validationRules = [
            'username' => "required|alpha_numeric_space|min_length[3]|max_length[30]|is_unique[users.username,id,{$id}]",
            'email'    => "required|valid_email", // Custom email validation logic below
            'role_id'  => "permit_empty|integer"
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        
        // Manual validation for unique email in auth_identities
        $db = \Config\Database::connect();
        $existingEmail = $db->table('auth_identities')
            ->where('type', 'email_password')
            ->where('secret', $email)
            ->where('user_id !=', $id)
            ->get()
            ->getRow();

        if ($existingEmail) {
            return redirect()->back()->withInput()->with('errors', ['email' => 'The email address is already in use by another account.']);
        }

        // Update fields
        $user->username = $this->request->getPost('username');
        $user->email = $email;
        
        $roleId = $this->request->getPost('role_id');
        $user->role_id = empty($roleId) ? null : (int)$roleId;

        if ($userModel->save($user)) {
            // Synchronize Shield groups based on assigned role
            $roleGroups = [
                1 => 'superadmin',
                2 => 'admin',
                3 => 'developer',
                4 => 'user'
            ];
            if ($user->role_id && isset($roleGroups[$user->role_id])) {
                $user->syncGroups($roleGroups[$user->role_id]);
            } else {
                $user->syncGroups('user'); // default fallback
            }

            return redirect()->to('/users')->with('success', 'User updated successfully');
        }

        return redirect()->back()->withInput()->with('errors', $userModel->errors());
    }

    public function delete($id)
    {
        // Don't allow deleting self
        if ((int)$id === (int)auth()->id()) {
            return redirect()->to('/users')->with('error', 'You cannot delete your own account.');
        }

        $userModel = new UserModel();
        $userModel->delete($id);

        return redirect()->to('/users')->with('success', 'User deleted successfully.');
    }

    public function updateStatus($id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found.');
        }

        $status = $this->request->getPost('status');

        if ($status === 'banned') {
            $user->ban('Banned by Admin');
        } else {
            if ($user->isBanned()) {
                $user->unban();
            }
            $user->active = ($status === 'active') ? 1 : 0;
            $user->status = $status;
            $user->status_message = ($status === 'active') ? 'Account Active' : 'Account Inactive';
            $userModel->save($user);
        }

        return redirect()->to('/users')->with('success', 'User status updated successfully.');
    }

    public function activationList()
    {
        $userModel = new UserModel();
        $userModel->select('users.*, auth_identities.secret as email')
            ->join('auth_identities', 'auth_identities.user_id = users.id AND auth_identities.type = "email_password"', 'left');

        $data['users'] = $userModel->paginate(15);
        $data['pager'] = $userModel->pager;

        return view('User Management/user_activation', $data);
    }

    public function toggleActivation($id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/user-activation')->with('error', 'User not found.');
        }

        if ($user->active == 1) {
            $user->active = 0;
            $user->status = 'inactive';
            $user->status_message = 'Account Inactive';
        } else {
            $user->active = 1;
            $user->status = 'active';
            $user->status_message = 'Account Active';
            if ($user->isBanned()) {
                $user->unban();
            }
        }

        $userModel->save($user);

        return redirect()->to('/user-activation')->with('success', 'User activation toggled successfully.');
    }

    public function passwordResetList()
    {
        $userModel = new UserModel();
        $userModel->select('users.*, auth_identities.secret as email')
            ->join('auth_identities', 'auth_identities.user_id = users.id AND auth_identities.type = "email_password"', 'left');

        $data['users'] = $userModel->findAll();

        return view('User Management/password_reset', $data);
    }

    public function resetPassword($id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/password-reset')->with('error', 'User not found.');
        }

        $rules = [
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user->password = $this->request->getPost('password');
        
        if ($userModel->save($user)) {
            return redirect()->to('/password-reset')->with('success', 'Password reset successfully for user: ' . esc($user->username));
        }

        return redirect()->back()->withInput()->with('errors', $userModel->errors());
    }
}
