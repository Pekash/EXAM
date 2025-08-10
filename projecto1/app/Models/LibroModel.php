<?php

namespace App\Models;

use CodeIgniter\Model;

class LibroModel extends Model
{
    protected $table            = 'tbl_libros';
    protected $primaryKey       = 'lib_id';
    protected $allowedFields    = ['lib_nombre', 'lib_costo', 'lib_estado'];
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false;
    
    // Validación
    protected $validationRules = [
        'lib_nombre' => 'required|min_length[3]|max_length[255]',
        'lib_costo' => 'required|numeric',
        'lib_estado' => 'required|in_list[Disponible,No disponible]'
    ];
    
    protected $validationMessages = [
        'lib_nombre' => [
            'required' => 'El nombre del libro es obligatorio',
            'min_length' => 'El nombre debe tener al menos 3 caracteres',
            'max_length' => 'El nombre no puede exceder los 255 caracteres'
        ],
        'lib_costo' => [
            'required' => 'El costo del libro es obligatorio',
            'numeric' => 'El costo debe ser un valor numérico'
        ],
        'lib_estado' => [
            'required' => 'El estado del libro es obligatorio',
            'in_list' => 'El estado debe ser "Disponible" o "No disponible"'
        ]
    ];
}
