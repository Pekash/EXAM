<?php

namespace App\Controllers;

use App\Models\LibroModel;
use App\Models\PrestamoModel;
use App\Models\DetallePrestamoModel;

class CompraController extends BaseController
{
    protected $libroModel;
    protected $prestamoModel;
    protected $detallePrestamoModel;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->libroModel = new LibroModel();
        $this->prestamoModel = new PrestamoModel();
        $this->detallePrestamoModel = new DetallePrestamoModel();
        $this->session = \Config\Services::session();
        $this->db = \Config\Database::connect();
    }

    // Handle the loan of a single book
    public function buy($bookId)
    {
        $userId = $this->session->get('id');
        if (!$userId) {
            return redirect()->to('/')->with('error', 'Debe iniciar sesión para solicitar un préstamo.');
        }

        $book = $this->libroModel->find($bookId);
        if (!$book) {
            return redirect()->back()->with('error', 'Libro no encontrado.');
        }

        // Start a transaction
        $this->db->transStart();

        // 1. Create the main loan record
        $prestamoId = $this->prestamoModel->insert([
            'usu_id' => $userId,
            'pre_cantidad' => 1, // One book per loan for simplicity
            'pre_estado' => 'pendiente' // Mark as pending
        ]);

        // 2. Create the loan detail record
        $this->detallePrestamoModel->insert([
            'pre_id' => $prestamoId,
            'lib_id' => $bookId,
            'det_cantidad' => 1, // One book per loan
            'det_precio_unitario' => $book['lib_costo']
        ]);

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->to('productos')->with('error', 'Hubo un error al procesar el préstamo.');
        }

        return redirect()->to('productos')->with('success', '¡' . $book['lib_nombre'] . ' solicitado en préstamo exitosamente!');
    }

    // Show loan summary
    public function summary()
    {
        $builder = $this->db->table('tbl_prestamos p');
        $builder->select('p.pre_id, u.usu_nombre, l.lib_nombre, dp.det_cantidad, dp.det_precio_unitario, p.pre_fecha, p.pre_estado');
        $builder->join('tbl_usuarios u', 'u.usu_id = p.usu_id');
        $builder->join('tbl_detalle_prestamos dp', 'dp.pre_id = p.pre_id');
        $builder->join('tbl_libros l', 'l.lib_id = dp.lib_id');
        $builder->orderBy('p.pre_fecha', 'DESC');
        $data['prestamos'] = $builder->get()->getResultArray();

        $totalBuilder = $this->db->table('tbl_prestamos');
        $totalBuilder->select('COUNT(*) as totalPrestamos');
        $data['total'] = $totalBuilder->get()->getRow()->totalPrestamos ?? 0;

        return view('compras/resumen', $data);
    }

    // Delete all purchases
    public function deleteAll()
    {
        // Temporarily disable foreign key checks to allow truncation
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');

        // Truncate tables, which is faster and resets auto-increment
        $this->db->table('tbl_detalle_prestamos')->truncate();
        $this->db->table('tbl_prestamos')->truncate();

        // Re-enable foreign key checks
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        return redirect()->to('compras/summary')->with('success', 'Todos los préstamos han sido eliminados.');
    }
}
