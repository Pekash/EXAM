<?php

namespace App\Controllers;

use App\Models\LibroModel;

class ProductoController extends BaseController
{
    protected $libroModel;

    // List all books for loan
    public function index()
    {
        $data['libros'] = $this->libroModel->where('lib_estado', 'Disponible')->findAll();
        return view('productos/comprar', $data);
    }
    public function __construct()
    {
        $this->libroModel = new LibroModel();
    }

    // Show page to insert a new product
    public function create()
    {
        return view('productos/insertar');
    }

    // Handle the submission of the new product form
    public function store()
    {
        $data = [
            'lib_nombre' => $this->request->getPost('nombre'),
            'lib_costo' => $this->request->getPost('costo'),
            'lib_estado' => 'Disponible' // Default to available
        ];

        if ($this->libroModel->save($data)) {
            return redirect()->to('productos/insertar')->with('success', 'Producto agregado exitosamente.');
        } else {
            return redirect()->back()->withInput()->with('error', 'No se pudo agregar el producto.');
        }
    }
}
