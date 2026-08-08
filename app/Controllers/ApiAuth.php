<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ApiAuth extends BaseController
{
    public function loginProcess()
    {
        // Pastikan request datang dari AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Direct access not allowed']);
        }

        $email    = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        // 1. Cari user berdasarkan email
        $user = model('User')->select('*')->where('email', $email)->first();

        if ($user) {
            // 2. Validasi Status Akun
            if ($user['status'] !== 'ACTIVE') {
                return $this->response->setJSON([
                    'success' => false, 
                    'message' => 'Akun Anda tidak aktif (INACTIVE). Silakan hubungi Super Admin.'
                ]);
            }

            // 3. Validasi Password
            if ($password === $user['password']) {
                
                // Set Session
                $sessionData = [
                    'user_id'   => $user['id'],
                    'user_name' => $user['name'],
                    'user_email'=> $user['email'],
                    'user_role' => $user['role'],
                    'isLoggedIn'=> true
                ];
                session()->set($sessionData);

                // Tentukan redirect URL berdasarkan Role
                $redirectUrl = base_url('dashboard');
                if ($user['role'] === 'SYS_ADMIN') {
                    $redirectUrl = base_url('user');
                } else if ($user['role'] === 'ADMIN') {
                    $redirectUrl = base_url('');
                }

                return $this->response->setJSON([
                    'success' => true,
                    'redirect' => $redirectUrl
                ]);

            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Password yang Anda masukkan salah.']);
            }
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Email tidak terdaftar.']);
        }
    }
    public function logout()
    {
        // Hancurkan seluruh session user yang aktif
        session()->destroy();
        
        return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu.');
    }
}
