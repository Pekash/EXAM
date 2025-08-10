<?php

namespace App\Models;

use CodeIgniter\Model;

class PrestamoModel extends Model
{
    protected $table            = 'tbl_prestamos';
    protected $primaryKey       = 'pre_id';
    protected $allowedFields    = ['usu_id', 'pre_fecha', 'pre_cantidad', 'pre_estado'];
}
