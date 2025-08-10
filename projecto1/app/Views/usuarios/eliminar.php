<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-white">Eliminar Usuario</h1>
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

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Buscar Usuario</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('usuarios/buscar') ?>" method="get" class="mb-4">
                <div class="input-group">
                    <input type="text" 
                           name="busqueda" 
                           class="form-control form-control-lg" 
                           placeholder="Ingrese cédula o correo del usuario"
                           required>
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search me-2"></i>Buscar
                    </button>
                </div>
            </form>

            <?php if (isset($usuario)) : ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="mb-1"><?= esc($usuario['usu_nombre']) ?></h5>
                                <p class="text-muted mb-1">
                                    <i class="bi bi-person-badge me-2"></i><?= esc($usuario['usu_cedula']) ?>
                                </p>
                                <p class="text-muted mb-0">
                                    <i class="bi bi-envelope me-2"></i><?= esc($usuario['usu_correo']) ?>
                                </p>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-<?= $usuario['usu_estado'] === 'Activo' ? 'success' : 'secondary' ?> bg-opacity-10 text-<?= $usuario['usu_estado'] === 'Activo' ? 'success' : 'secondary' ?> d-inline-flex align-items-center">
                                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>
                                    <?= esc($usuario['usu_estado']) ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-3 border-top">
                            <form action="<?= base_url('usuarios/eliminar/' . $usuario['usu_id']) ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar este usuario? Esta acción no se puede deshacer.')">
                                    <i class="bi bi-trash me-2"></i>Eliminar Usuario
                                </button>
                            </form>
                            <a href="<?= base_url('usuarios/eliminar') ?>" class="btn btn-outline-secondary ms-2">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </div>
                </div>
            <?php elseif (isset($no_encontrado)) : ?>
                <div class="text-center py-4">
                    <i class="bi bi-person-x text-muted" style="font-size: 2.5rem;"></i>
                    <p class="mt-3 mb-0">No se encontró ningún usuario</p>
                    <p class="text-muted small mt-2">Verifique la cédula o correo e intente nuevamente.</p>
                </div>
            <?php else : ?>
                <div class="text-center py-4">
                    <i class="bi bi-person-lines-fill text-muted" style="font-size: 2.5rem;"></i>
                    <p class="mt-3 mb-0">Busque un usuario para eliminarlo</p>
                    <p class="text-muted small mt-2">Ingrese la cédula o correo del usuario que desea eliminar.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.input-group .form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.1);
}

.input-group .btn {
    padding-left: 1.5rem;
    padding-right: 1.5rem;
}

.card {
    border-radius: 15px;
    overflow: hidden;
}

.badge i {
    position: relative;
    top: -1px;
}
</style>
<?= $this->endSection() ?>
