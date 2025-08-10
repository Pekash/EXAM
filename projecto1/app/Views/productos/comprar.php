<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-white">Catálogo de Libros</h1>
        <a href="<?= base_url('productos/insertar') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Agregar Libro
        </a>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Libros Disponibles</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Título del Libro</th>
                            <th>Costo del Libro</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($libros)) : ?>
                            <?php foreach ($libros as $libro) : ?>
                                <tr class="position-relative">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-book text-primary me-3" style="font-size: 1.25rem;"></i>
                                            <div>
                                                <h6 class="mb-0"><?= esc($libro['lib_nombre']) ?></h6>
                                                <small class="text-muted">ID: <?= $libro['lib_id'] ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            $<?= esc(number_format((float)$libro['lib_costo'], 2)) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= base_url('compras/buy/' . $libro['lib_id']) ?>" 
                                           class="btn btn-sm btn-primary px-3"
                                           data-bs-toggle="tooltip" 
                                           title="Solicitar compra de este libro">
                                            <i class="bi bi-book me-1"></i> Comprar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    <div class="py-4">
                                        <i class="bi bi-book text-muted" style="font-size: 2.5rem;"></i>
                                        <p class="mt-2 mb-0">No hay libros disponibles en este momento.</p>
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

<script>
// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
});
</script>

<style>
.table > :not(caption) > * > * {
    padding: 1rem 0.5rem;
}

.table > thead > tr > th {
    padding: 1rem 0.5rem;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    color: #6c757d;
}

tr {
    transition: all 0.2s ease;
}

tr:hover {
    background-color: rgba(0, 0, 0, 0.02) !important;
}
</style>
<?= $this->endSection() ?>
