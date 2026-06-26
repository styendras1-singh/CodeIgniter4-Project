<?php
namespace App\Controllers;

use App\Controllers\BaseController;

class ProfileController extends BaseController
{
    public function index()
    {
        return view('profile');
    }

    public function update()
    {
        $user = auth()->user();
        
        $photoFile = $this->request->getFile('profile_photo');
        $hasPhoto = $photoFile && $photoFile->isValid() && !$photoFile->hasMoved();
        
        $rules = [
            'username' => 'required|min_length[3]|max_length[30]'
        ];
        
        if ($hasPhoto) {
            $rules['profile_photo'] = 'uploaded[profile_photo]|is_image[profile_photo]|max_size[profile_photo,2048]|mime_in[profile_photo,image/png,image/jpg,image/jpeg]';
        }
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $user->username = $this->request->getPost('username');
        
        if ($hasPhoto) {
            $newName = $photoFile->getRandomName();
            $photoFile->move(FCPATH . 'uploads/profile_photos/', $newName);
            
            // Delete old photo if it exists
            $oldPhoto = $user->profile_photo;
            if (!empty($oldPhoto) && file_exists(FCPATH . 'uploads/profile_photos/' . $oldPhoto)) {
                @unlink(FCPATH . 'uploads/profile_photos/' . $oldPhoto);
            }
            
            $user->profile_photo = $newName;
        }
        
        auth()->getProvider()->save($user);
        
        return redirect()->back()->with('success', 'Profile updated successfully');
    }

    public function changePassword()
    {
        return view('profile_change_password');
    }

    public function updatePassword()
    {
        $rules = [
            'current_password' => 'required',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = auth()->user();

        // Check if the current password is correct
        $credentials = [
            'email'    => $user->email,
            'password' => $this->request->getPost('current_password')
        ];

        $check = auth()->check($credentials);

        if (!$check->OK()) {
            return redirect()->back()->withInput()->with('errors', ['current_password' => 'Incorrect current password.']);
        }

        // Set the new password and save
        $user->password = $this->request->getPost('password');
        
        $userModel = auth()->getProvider();
        if ($userModel->save($user)) {
            return redirect()->to('/change-password')->with('success', 'Password updated successfully.');
        }

        return redirect()->back()->withInput()->with('errors', $userModel->errors());
    }
}