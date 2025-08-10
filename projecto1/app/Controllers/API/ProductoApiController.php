<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\LibroModel;

class ProductoApiController extends ResourceController
{
    protected $modelName = 'App\Models\LibroModel';
    protected $format    = 'json';

    // GET all books
    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    // GET a single book
    public function show($id = null)
    {
        $data = $this->model->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('No se encontró ningún libro con el id ' . $id);
    }

    // POST - Create a new book
    public function create()
    {
        try {
            // Obtener los datos de la solicitud
            $input = $this->request->getJSON(true);
            
            // Validar los datos de entrada
            if (empty($input) || !isset($input['lib_nombre']) || !isset($input['lib_costo']) || !isset($input['lib_estado'])) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Datos incompletos. Se requieren lib_nombre, lib_costo y lib_estado'
                ])->setStatusCode(400);
            }
            
            // Preparar los datos para insertar
            $data = [
                'lib_nombre' => $input['lib_nombre'],
                'lib_costo' => $input['lib_costo'], // Mantenemos como string según la estructura de la BD
                'lib_estado' => $input['lib_estado']
            ];
            
            // Filtrar solo los campos permitidos
            $data = array_intersect_key($data, array_flip($this->model->allowedFields));

            // Insertar el libro
            $bookId = $this->model->insert($data);
            
            if ($bookId === false) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Error al insertar el libro',
                    'errors' => $this->model->errors()
                ])->setStatusCode(500);
            }
            
            // Obtener el libro recién insertado
            $book = $this->model->find($bookId);
            
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Libro insertado correctamente',
                'data' => $book
            ])->setStatusCode(201);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error interno del servidor: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
    
    /**
     * Elimina un libro por su ID
     */
    public function delete($id = null)
    {
        try {
            // Verificar si se proporcionó un ID
            if (empty($id)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Se requiere el ID del libro a eliminar'
                ])->setStatusCode(400);
            }
            
            // Verificar si el libro existe
            $book = $this->model->find($id);
            if (!$book) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Libro no encontrado'
                ])->setStatusCode(404);
            }
            
            // Usar el procedimiento almacenado para eliminar el libro
            $db = \Config\Database::connect();
            $db->query("CALL SP_DELETE_LIBRO($id)");
            
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Libro eliminado correctamente',
                'data' => $book
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al eliminar el libro: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
}
