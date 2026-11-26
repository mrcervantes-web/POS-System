<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    private function isAdmin(): bool
    {
        return session()->get('role') === 'Admin';
    }

    public function index()
    {
        $userModel = new UserModel();

        $data['users'] = $userModel
            ->select('id, username, full_name, role, avatar, created_at')
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('users', $data);
    }

    public function add()
    {
        if (!$this->isAdmin()) {
            return redirect()->to(site_url('users'))
                ->with('error', 'You are not authorized to add accounts.');
        }

        return view('user_form');
    }

    public function create()
    {
        if (!$this->isAdmin()) {
            return redirect()->to(site_url('users'))
                ->with('error', 'You are not authorized to create accounts.');
        }

        $rules = [
            'username' => [
                'rules' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
                'errors' => [
                    'required' => 'Username is required.',
                    'min_length' => 'Username must be at least 3 characters.',
                    'is_unique' => 'Username already exists.'
                ]
            ],
            'full_name' => 'required|min_length[2]|max_length[100]',
            'role' => 'required|in_list[Admin,Staff]',
            'password' => 'required|min_length[8]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $avatar = $this->request->getFile('avatar');
        $avatarName = null;

        if ($avatar && $avatar->getError() !== UPLOAD_ERR_NO_FILE) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            if (
                !$avatar->isValid() ||
                $avatar->hasMoved() ||
                !in_array($avatar->getMimeType(), $allowedTypes, true) ||
                $avatar->getSize() > 2048 * 1024 ||
                @getimagesize($avatar->getTempName()) === false
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', ['Invalid avatar. Use a valid JPG, PNG, or WebP image under 2 MB.']);
            }

            $uploadPath = FCPATH . 'uploads/avatars/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            if (!is_writable($uploadPath)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', ['Avatar directory is not writable.']);
            }

            $avatarName = $avatar->getRandomName();

            if (!$avatar->move($uploadPath, $avatarName)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', ['Avatar upload failed.']);
            }
        }

        $userModel = new UserModel();

        $result = $userModel->insert([
            'username' => $this->request->getPost('username'),
            'full_name' => $this->request->getPost('full_name'),
            'role' => $this->request->getPost('role'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'avatar' => $avatarName
        ]);

        if (!$result) {
            if ($avatarName !== null) {
                $path = FCPATH . 'uploads/avatars/' . $avatarName;

                if (is_file($path)) {
                    unlink($path);
                }
            }

            return redirect()->back()
                ->withInput()
                ->with('errors', ['Unable to create staff account.']);
        }

        return redirect()->to(site_url('users'))
            ->with('success', 'Account created successfully!');
    }

    public function edit($id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Account not found.');
        }

        // Staff can only edit their own account.
        if (!$this->isAdmin() && (int) $id !== (int) session()->get('user_id')) {
            return redirect()->to(site_url('users'))
                ->with('error', 'You can only edit your own account.');
        }

        return view('user_form', [
            'user' => $user,
            'title' => 'Edit Account'
        ]);
    }

    public function update($id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Account not found.');
        }

        // Staff cannot update another user's account.
        if (!$this->isAdmin() && (int) $id !== (int) session()->get('user_id')) {
            return redirect()->to(site_url('users'))
                ->with('error', 'You can only update your own account.');
        }

        $rules = [
            'username' => [
                'rules' => 'required|min_length[3]|max_length[50]|is_unique[users.username,id,' . $id . ']'
            ],
            'full_name' => 'required|min_length[2]|max_length[100]',
            'password' => 'permit_empty|min_length[8]'
        ];

        // Only Admin can change account roles.
        if ($this->isAdmin()) {
            $rules['role'] = 'required|in_list[Admin,Staff]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'full_name' => $this->request->getPost('full_name')
        ];

        if ($this->isAdmin()) {
            $data['role'] = $this->request->getPost('role');
        }

        $password = $this->request->getPost('password');

        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $avatar = $this->request->getFile('avatar');
        $newAvatarName = null;

        if ($avatar && $avatar->getError() !== UPLOAD_ERR_NO_FILE) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            if (
                !$avatar->isValid() ||
                $avatar->hasMoved() ||
                !in_array($avatar->getMimeType(), $allowedTypes, true) ||
                $avatar->getSize() > 2048 * 1024 ||
                @getimagesize($avatar->getTempName()) === false
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', ['Invalid avatar. Use a valid JPG, PNG, or WebP image under 2 MB.']);
            }

            $uploadPath = FCPATH . 'uploads/avatars/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            if (!is_writable($uploadPath)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', ['Avatar directory is not writable.']);
            }

            $newAvatarName = $avatar->getRandomName();

            if (!$avatar->move($uploadPath, $newAvatarName)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', ['Avatar upload failed.']);
            }

            $data['avatar'] = $newAvatarName;
        }

        if (!$userModel->update($id, $data)) {
            if ($newAvatarName !== null) {
                $newPath = FCPATH . 'uploads/avatars/' . $newAvatarName;

                if (is_file($newPath)) {
                    unlink($newPath);
                }
            }

            return redirect()->back()
                ->withInput()
                ->with('errors', ['Unable to update account.']);
        }

        if ($newAvatarName !== null && !empty($user['avatar'])) {
            $oldPath = FCPATH . 'uploads/avatars/' . $user['avatar'];

            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }

        // Refresh session details if the logged-in user edited their own account.
        if ((int) $id === (int) session()->get('user_id')) {
            session()->set([
                'username' => $data['username'],
                'full_name' => $data['full_name']
            ]);
        }

        return redirect()->to(site_url('users'))
            ->with('success', 'Account updated successfully!');
    }

    public function delete($id)
    {
        // Only Admin can delete accounts.
        if (!$this->isAdmin()) {
            return redirect()->to(site_url('users'))
                ->with('error', 'You are not authorized to delete accounts.');
        }

        // Prevent Admin from accidentally deleting their own account.
        if ((int) $id === (int) session()->get('user_id')) {
            return redirect()->to(site_url('users'))
                ->with('error', 'You cannot delete your own account while logged in.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Account not found.');
        }

        if (!$userModel->delete($id)) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Unable to delete account.');
        }

        if (!empty($user['avatar'])) {
            $avatarPath = FCPATH . 'uploads/avatars/' . $user['avatar'];

            if (is_file($avatarPath)) {
                unlink($avatarPath);
            }
        }

        return redirect()->to(site_url('users'))
            ->with('success', 'Account deleted successfully!');
    }
}