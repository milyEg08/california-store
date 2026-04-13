<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class SecurityHeaders implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // HSTS - Fuerza HTTPS
        $response->setHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');

        // CSP básico
        $response->setHeader('Content-Security-Policy', "default-src 'self' https://cdn.jsdelivr.net");

        return $response;
    }
}