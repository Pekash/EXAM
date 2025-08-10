<?php

namespace App\Models;

use CodeIgniter\Model;

class ApiSelect extends Model
{
    public function getUsuario()
    {
        try {
            $db = \Config\Database::connect();
            $query = $db->query("CALL SP_SELECT_USUARIO()");
            return $query->getResultArray();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function postUsuario($nombre, $correo, $pass, $cedula, $estado)
    {
        try {
            $db = \Config\Database::connect();
            $query = $db->query(
                "CALL SP_INSERT_USUARIO(?,?,?,?,?)",
                [
                    $nombre,
                    $correo,
                    $pass,
                    $cedula,
                    $estado
                ]
            );
            return $db->affectedRows() > 0;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    public function deleteUsuario($id)
    {
        try {
            $db = \Config\Database::connect();
            $query = $db->query("CALL SP_DELETE_USUARIO(?)", [$id]);
            return $db->affectedRows() > 0;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
