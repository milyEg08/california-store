<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Si no está logueado lo mandamos al login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        // Si se especifica rol, validamos acceso
        if ($arguments) {
            if (!in_array(session()->get('role'), $arguments)) {
                return redirect()->to('/dashboard');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No necesario por ahora
    }
}