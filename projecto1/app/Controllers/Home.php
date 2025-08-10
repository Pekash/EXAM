<?php

namespace App\Controllers;

use App\Models\ModelSelect;
use App\Models\ModelInsert;
use App\Models\ModelDelete;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Controller;

class Home extends BaseController
{
    protected $session;
    
    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper(['form', 'url']);
    }
    public function index()
    {
        // If already logged in, redirect to dashboard
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('dashboard');
        }
        // If not logged in, show login page
        return view('auth/login');
    }
    
    public function dashboard()
    {
        // If not logged in, redirect to login page
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/')->with('error', 'Por favor inicia sesión');
        }
        // Show dashboard
        return view('dashboard');
    }
    
    public function login()
    {
        $db = \Config\Database::connect();
        $email = $this->request->getPost('usu_correo');
        $password = $this->request->getPost('usu_pass');
        
        // Simple direct query to check credentials
        $query = $db->query("SELECT * FROM tbl_usuarios WHERE usu_correo = ? AND usu_pass = ?", [$email, $password]);
        $user = $query->getRowArray();
        
        if ($user) {
            // Set user session
            $sessionData = [
                'id' => $user['usu_id'],
                'name' => $user['usu_nombre'],
                'email' => $user['usu_correo'],
                'isLoggedIn' => true
            ];
            $this->session->set($sessionData);
            $this->session->setFlashdata('message', 'Bienvenido ' . $user['usu_nombre']);
            return redirect()->to('dashboard');
        }
        
        return redirect()->back()->with('error', 'Credenciales incorrectas');
    }
    public function index1()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }
        return view('Vistalogin/Formulario1');
    }
    public function index2()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }
        return view('VistasFormularios/Formulario2');
    }
    public function index3()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }
        echo view('catalogo/header');
        echo view('catalogo/body');
        echo view('catalogo/footer');
    }
    public function suma()
    {
        return view('VistasFormularios/Formulario2');
    }

    // ruta test bdd
    public function MetodoTestear()
    {
        $db = \Config\Database::connect();
        if ($db->connect()) {
            echo 'Conexion Correcta';
        } else {
            echo 'Conexion Faliida';
        }
    }

    public function ControladorSelectFuncion()
    {
        $objetoInstancia = new ModelSelect();
        $datosUsuario = $objetoInstancia->FuncionSelectUsuario();
        $datosProducto = $objetoInstancia->FuncionSelectProducto();
        
        return view('ViewSelect', [
            'DatosVista' => $datosUsuario,
            'DatosVista2' => $datosProducto
        ]);
    }

    // metodo de vista del insert
    public function indexInsert(): string
    {
        return view('ViewInsert');
    }
    public function insertUsuario()
    {
        $instancia = new ModelInsert();
        $data = [
            'usu_nombre' => $this->request->getPost('usu_nombre'),
            'usu_correo' => $this->request->getPost('usu_correo'),
            'usu_pass' => $this->request->getPost('usu_pass'), // Storing password in plain text
            'usu_cedula' => $this->request->getPost('usu_cedula'),
            'usu_estado' => $this->request->getPost('usu_estado')
        ];
        if ($instancia->FuncionInsertUsuario($data)) {
            session()->setFlashdata('success', 'Usuario insertado correctamente :D');
        } else {
            session()->setFlashdata('error', 'Error al insertar el usuario :c');
        }
        // Return to the same page instead of redirecting to /select
        return redirect()->back();
    }
    public function deleteUsuario($id)
    {
        $instancia = new ModelDelete();
        if ($instancia->FuncionDeleteUsuario($id)) {
            session()->setFlashdata('success', 'Usuario eliminado correctamente :D');
        } else {
            session()->setFlashdata('error', 'Error al eliminar el usuario :c');
        }
        return redirect()->to(base_url('/select'));
    }
    
    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/');
    }
}
