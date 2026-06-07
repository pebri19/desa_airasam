<?php namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. Cek apakah user sudah login?
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        // 2. Cek Role (Jika argumen diberikan di Routes)
        // Contoh: auth:operator
        if ($arguments && !empty($arguments)) {
            $roleUser = session()->get('role');
            
            // Jika role user tidak ada di dalam daftar yang diizinkan
            if (!in_array($roleUser, $arguments)) {
                // Lempar ke halaman dashboard masing-masing supaya tidak nyasar
                if($roleUser == 'operator'){
                    return redirect()->to('/operator/dashboard');
                } else {
                    return redirect()->to('/perangkat/dashboard');
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Kosongkan saja, tidak butuh apa-apa setelah request
    }
}