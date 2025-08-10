<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\AuthModel;

class Auth extends Controller
{
    protected $session;
    protected $authModel;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->authModel = new \App\Models\AuthModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('dashboard'));
        }
        return view('auth/login');
    }

    public function login()
    {
        $rules = [
            'usu_correo' => 'required|valid_email',
            'usu_pass'   => 'required|min_length[4]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('usu_correo');
        $password = $this->request->getPost('usu_pass');

        $user = $this->authModel->where('usu_correo', $email)->first();

        if ($user && $password === $user['usu_pass']) {
            $sessionData = [
                'id' => $user['usu_id'],
                'name' => $user['usu_nombre'],
                'email' => $user['usu_correo'],
                'isLoggedIn' => true
            ];

            $this->session->set($sessionData);
            return redirect()->to(base_url('dashboard'))->with('message', 'Bienvenido ' . $user['usu_nombre']);
        }

        return redirect()->back()->withInput()->with('error', 'Credenciales incorrectas');
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(base_url('/'));
    }
}
