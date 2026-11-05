<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Auth extends BaseController
{
    // Display the admin login page
    public function login()
    {
        return view('admin/auth/login', [
            'title' => 'Admin Login | TuneLog',
        ]);
    }

    // Process login credentials
    public function authenticate()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $adminModel = new AdminModel();

        $admin = $adminModel
            ->where('username', $username)
            ->first();

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            return redirect()->to('/admin/login')
                ->with('error', 'Invalid username or password.');
        }

        // Regenerate session ID after successful login
        $session = session();
        $session->regenerate(true);

        // Store authenticated admin information
        $session->set([
            'admin_id' => $admin['id'],
            'admin_username' => $admin['username'],
            'is_admin_logged_in' => true,
        ]);

        return redirect()->to('/admin');
    }

    // Log out the administrator
    public function logout()
    {
        session()->destroy();

        return redirect()->to('/admin/login');
    }
}
