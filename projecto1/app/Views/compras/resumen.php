<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-white">Historial de Préstamos</h1>
        <a href="<?= base_url('compras/delete-all') ?>" 
           class="btn btn-danger" 
           onclick="return confirm('¿Está seguro de que desea eliminar TODOS los préstamos? Esta acción no se puede deshacer.')">
            <i class="bi bi-trash me-2"></i>Eliminar Todo
        </a>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle me-2"></i><?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Stats Card -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="card-title text-muted mb-1">Total de la Compra</h5>
                    <h2 class="mb-0"><?= esc($total) ?></h2>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <i class="bi bi-journal-text" style="font-size: 3rem; opacity: 0.1; position: absolute; right: 2rem; top: 50%; transform: translateY(-50%);"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Loans Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Lista de Compras</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Usuario</th>
                            <th>Libro</th>
                            <th class="text-center">Cantidad</th>
                            <th>Precio</th>
                            <th>Fecha</th>
                            <th class="pe-4">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($prestamos)) : ?>
                            <?php foreach ($prestamos as $prestamo) : 
                                $statusClass = [
                                    'completado' => 'success',
                                    'pendiente' => 'warning',
                                    'cancelado' => 'danger'
                                ][$prestamo['pre_estado']] ?? 'secondary';
                                
                                $statusIcon = [
                                    'completado' => 'check-circle',
                                    'pendiente' => 'clock',
                                    'cancelado' => 'x-circle'
                                ][$prestamo['pre_estado']] ?? 'info-circle';
                            ?>
                                <tr>
                                    <td class="ps-4">
                                        <span class="text-muted">#<?= esc($prestamo['pre_id']) ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="bi bi-person text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0"><?= esc($prestamo['usu_nombre']) ?></h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-book text-primary me-2"></i>
                                            <span><?= esc($prestamo['lib_nombre']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            <?= esc($prestamo['det_cantidad']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-nowrap">$<?= esc(number_format($prestamo['det_precio_unitario'], 2)) ?></span>
                                    </td>
                                    <td>
                                        <div class="text-muted small">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            <?= esc(date('d M Y', strtotime($prestamo['pre_fecha']))) ?>
                                            <div class="text-muted small">
                                                <?= esc(date('H:i', strtotime($prestamo['pre_fecha']))) ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="pe-4">
                                        <span class="badge bg-<?= $statusClass ?>-subtle text-<?= $statusClass ?> d-inline-flex align-items-center">
                                            <i class="bi bi-<?= $statusIcon ?> me-1"></i>
                                            <?= ucfirst($prestamo['pre_estado']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="bi bi-inbox text-muted" style="font-size: 2.5rem;"></i>
                                        <p class="mt-3 mb-0">No hay compras registradas</p>
                                        <p class="text-muted small mt-2">Las compras aparecerán aquí cuando se realicen.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background-color: rgba(102, 126, 234, 0.1);
    color: #667eea;
    font-size: 0.875rem;
}

.badge {
    font-weight: 500;
    padding: 0.35em 0.65em;
}

.table > :not(caption) > * > * {
    padding: 1rem 0.5rem;
    vertical-align: middle;
}

.table > thead > tr > th {
    padding: 1rem 0.5rem;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.7rem;
    letter-spacing: 0.5px;
    color: #6c757d;
    border-bottom: 1px solid #f0f0f0;
}

tr {
    transition: all 0.2s ease;
}

tr:hover {
    background-color: rgba(0, 0, 0, 0.01) !important;
}
</style>
<?= $this->endSection() ?>
