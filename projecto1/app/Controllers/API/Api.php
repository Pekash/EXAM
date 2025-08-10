<?php

namespace App\Controllers\API;

use App\Controllers\BaseController;
use App\Models\ApiSelect;

class Api extends BaseController
{
    public function ApiSelectControlador()
    {
     $instancia = new ApiSelect();   
     $data = $instancia->getUsuario();
     return $this->response->setJSON($data);
    }

    public function crear(){
        $data = $this->request->getJSON(true);
        $nombre = $data['nombre'] ?? null;
        $correo = $data['correo'] ?? null;
        $pass = $data['pass'] ?? null;
        $cedula = $data['cedula'] ?? null;
        $estado = $data['estado'] ?? null;
        if(!$nombre || !$correo || !$pass || !$cedula || !$estado){
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Todos los campos son obligatorios'
            ]);
        }
        $instancia = new ApiSelect();
        $resultado = $instancia->postUsuario($nombre, $correo, $pass, $cedula, $estado);
        if(!$resultado){
            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Error al crear el usuario'
            ]);
        }
        return $this->response->setStatusCode(201)->setJSON([
            'status' => true,
            'message' => 'Usuario creado correctamente'
        ]);
    }
    public function eliminar($id){
        $instancia = new ApiSelect();
        $resultado = $instancia->deleteUsuario($id);
        if(!$resultado){
            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Error al eliminar el usuario'
            ]);
        }
        return $this->response->setStatusCode(200)->setJSON([
            'status' => true,
            'message' => 'Usuario eliminado correctamente'
        ]);
    }
}