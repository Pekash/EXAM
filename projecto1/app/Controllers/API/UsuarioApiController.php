<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\UsuarioModel;

class UsuarioApiController extends ResourceController
{
    use ResponseTrait;
    
    protected $modelName = 'App\Models\UsuarioModel';
    protected $format    = 'json';

    public function __construct()
    {
        $this->model = new \App\Models\UsuarioModel();
    }
    
    /**
     * Obtiene todos los usuarios
     */
    public function index()
    {
        try {
            $db = \Config\Database::connect();
            $query = $db->query("CALL SP_SELECT_USUARIO()");
            $usuarios = $query->getResultArray();
            
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $usuarios
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al obtener los usuarios: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
    
    /**
     * Obtiene un usuario por su ID
     */
    public function show($id = null)
    {
        try {
            if (empty($id)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Se requiere el ID del usuario'
                ])->setStatusCode(400);
            }
            
            $usuario = $this->model->find($id);
            
            if (!$usuario) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Usuario no encontrado'
                ])->setStatusCode(404);
            }
            
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $usuario
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al obtener el usuario: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
    
    /**
     * Crea un nuevo usuario
     */
    public function create()
    {
        $input = $this->request->getJSON(true);
        
        try {
            // Validar los datos de entrada
            $requiredFields = ['usu_nombre', 'usu_correo', 'usu_pass', 'usu_cedula', 'usu_estado'];
            foreach ($requiredFields as $field) {
                if (!isset($input[$field]) || empty($input[$field])) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => "El campo $field es requerido"
                    ])->setStatusCode(400);
                }
            }
            
            // Usar el procedimiento almacenado para insertar el usuario
            $db = \Config\Database::connect();
            $query = $db->query("CALL SP_INSERT_USUARIO(
                '{$input['usu_nombre']}',
                '{$input['usu_correo']}',
                '{$input['usu_pass']}',
                '{$input['usu_cedula']}',
                '{$input['usu_estado']}'
            )");
            
            // Obtener el ID del usuario insertado
            $userId = $db->insertID();
            
            // Obtener el usuario recién insertado
            $usuario = $this->model->find($userId);
            
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Usuario creado correctamente',
                'data' => $usuario
            ])->setStatusCode(201);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al crear el usuario: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
    
    /**
     * Elimina un usuario por su ID
     */
    public function delete($id = null)
    {
        try {
            // Verificar si se proporcionó un ID
            if (empty($id)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Se requiere el ID del usuario a eliminar'
                ])->setStatusCode(400);
            }
            
            // Verificar si el usuario existe
            $usuario = $this->model->find($id);
            if (!$usuario) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Usuario no encontrado'
                ])->setStatusCode(404);
            }
            
            // Usar el procedimiento almacenado para eliminar el usuario
            $db = \Config\Database::connect();
            $db->query("CALL SP_DELETE_USUARIO($id)");
            
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Usuario eliminado correctamente',
                'data' => $usuario
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al eliminar el usuario: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
}
