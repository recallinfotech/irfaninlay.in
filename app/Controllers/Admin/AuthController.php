<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use App\Models\SiteSettingModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to(site_url('admin/dashboard'));
        }

        $settingModel = new SiteSettingModel();

        return view('admin/login', [
            'settings' => $settingModel->getActiveSettings(),
        ]);
    }

    public function attempt()
    {
        $identity = trim((string) $this->request->getPost('identity'));
        $password = (string) $this->request->getPost('password');

        if ($identity === '' || $password === '') {
            return redirect()->to(site_url('admin/login'))
                ->withInput()
                ->with('error', 'Username/Email and password are required.');
        }

        $adminModel = new AdminModel();
        $admin      = $adminModel->groupStart()
            ->where('username', $identity)
            ->orWhere('email', $identity)
            ->groupEnd()
            ->where('is_active', 1)
            ->first();

        if (! $admin || ! password_verify($password, $admin['password_hash'])) {
            return redirect()->to(site_url('admin/login'))
                ->withInput()
                ->with('error', 'Invalid credentials. Please check your username/email and password.');
        }

        $adminModel->update($admin['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        session()->regenerate();
        session()->set([
            'admin_logged_in' => true,
            'admin_id'        => (int) $admin['id'],
            'admin_name'      => $admin['name'],
            'admin_username'  => $admin['username'],
            'admin_email'     => $admin['email'],
            'admin_role'      => $admin['role'],
        ]);

        return redirect()->to(site_url('admin/dashboard'))
            ->with('success', 'Welcome back, ' . $admin['name'] . '.');
    }

    public function logout()
    {
        session()->remove(['admin_logged_in', 'admin_id', 'admin_name', 'admin_username', 'admin_email', 'admin_role']);
        session()->destroy();

        return redirect()->to(site_url('admin/login'))
            ->with('success', 'You have been signed out.');
    }
}
