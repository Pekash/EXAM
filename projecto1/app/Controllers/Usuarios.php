<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\AuthModel;

class Usuarios extends BaseController
{
    protected $authModel;

    public function __construct()
    {
        $this->authModel = new AuthModel();
        helper(['form', 'url']);
    }

    // Mostrar formulario de búsqueda de usuario
    public function eliminar()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        $data = [];
        
        // Verificar si hay un parámetro de búsqueda
        $busqueda = $this->request->getGet('busqueda');
        
        if ($busqueda) {
            // Buscar usuario por cédula o correo
            $usuario = $this->authModel->where('usu_cedula', $busqueda)
                                     ->orWhere('usu_correo', $busqueda)
                                     ->first();
            
            if ($usuario) {
                $data['usuario'] = $usuario;
            } else {
                $data['no_encontrado'] = true;
            }
        }

        return view('usuarios/eliminar', $data);
    }

    // Procesar eliminación de usuario
    public function eliminarUsuario($id = null)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        if ($this->request->getMethod() === 'delete' && $id) {
            try {
                // Llamar al procedimiento almacenado SP_DELETE_USUARIO
                $db = db_connect();
                $query = "CALL SP_DELETE_USUARIO(?)";
                $db->query($query, [$id]);
                
                return redirect()->to('/usuarios/eliminar')
                               ->with('success', 'Usuario eliminado correctamente.');
            } catch (\Exception $e) {
                log_message('error', 'Error al eliminar usuario: ' . $e->getMessage());
                return redirect()->back()
                               ->with('error', 'No se pudo eliminar el usuario. ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('error', 'Solicitud inválida.');
    }
}
