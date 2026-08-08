<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Logika sebelum request diproses (Proteksi Halaman)
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Jika session 'isLoggedIn' tidak ada atau bernilai false
        if (!session()->get('isLoggedIn')) {
            // Lempar user kembali ke halaman login
             if ($request->isAJAX()) {
                return response()
                    ->setStatusCode(401) // Fix: Gunakan 401 (Unauthorized) sebagai pengganti 404
                    ->setJSON([
                        'status'  => false,
                        'message' => 'Session Expired',
                        'token'   => csrf_hash()
                    ]);
            }
            
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    /**
     * Logika setelah request diproses (Bisa dikosongkan)
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu diisi untuk keperluan auth basic
    }
}