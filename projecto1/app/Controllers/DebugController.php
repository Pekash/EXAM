<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\Database\BaseConnection;

class DebugController extends Controller
{
    public function checkTableStructure()
    {
        // Verificar si el usuario está autenticado
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'No autorizado. Inicie sesión primero.'
            ])->setStatusCode(401);
        }

        try {
            // Obtener la conexión a la base de datos
            $db = \Config\Database::connect();
            
            // Verificar si la tabla existe
            if (!$db->tableExists('tbl_libros')) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'La tabla tbl_libros no existe en la base de datos.'
                ])->setStatusCode(404);
            }
            
            // Obtener la estructura de la tabla
            $query = $db->query("SHOW COLUMNS FROM tbl_libros");
            $columns = $query->getResultArray();
            
            // Obtener los datos de ejemplo para insertar un libro
            // Usando solo los campos que sabemos que existen
            $sampleData = [
                'lib_nombre' => 'Libro de prueba ' . time(),
                'lib_costo' => 19.99,
                'lib_estado' => 'Disponible',
                'lib_fecha_creacion' => date('Y-m-d H:i:s')
            ];
            
            // Verificar qué columnas existen realmente en la tabla
            $existingColumns = array_column($columns, 'Field');
            $sampleData = array_intersect_key($sampleData, array_flip($existingColumns));
            
            // Intentar insertar un registro de prueba
            $db->table('tbl_libros')->insert($sampleData);
            $insertedId = $db->insertID();
            $insertSuccess = $insertedId > 0;
            
            // Si se insertó correctamente, eliminar el registro de prueba
            if ($insertSuccess) {
                $db->table('tbl_libros')->delete(['lib_id' => $insertedId]);
            }
            
            return $this->response->setJSON([
                'status' => 'success',
                'table_exists' => true,
                'columns' => $columns,
                'test_insert' => $insertSuccess ? 'success' : 'failed',
                'insert_error' => $insertSuccess ? null : $db->error(),
                'sample_data' => $sampleData
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al verificar la estructura de la tabla',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ])->setStatusCode(500);
        }
    }
}
