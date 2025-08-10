<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();
        $uri = service('uri');
        $path = $uri->getPath();
        
        // Allow access to these routes without authentication
        $publicRoutes = ['', '/', 'home/login', 'insert'];
        
        // If this is a public route, allow access
        if (in_array($path, $publicRoutes, true)) {
            // If already logged in and trying to access login page, redirect to dashboard
            if ($session->get('isLoggedIn') && ($path === '' || $path === '/' || $path === 'home/login')) {
                return redirect()->to('dashboard');
            }
            return; // Allow access to public routes
        }
        
        // Allow POST requests to login endpoint
        if ($request->getMethod() === 'post' && $path === 'home/login') {
            return;
        }
        
        // If user is not logged in, redirect to login page
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}
