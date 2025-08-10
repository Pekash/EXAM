<?php

namespace App\Models;

use CodeIgniter\Model;

class DetallePrestamoModel extends Model
{
    protected $table            = 'tbl_detalle_prestamos';
    protected $primaryKey       = 'det_id';
    protected $allowedFields    = ['pre_id', 'lib_id', 'det_cantidad', 'det_precio_unitario'];
}
