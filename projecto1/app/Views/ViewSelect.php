<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

    <?php if (session()->getFlashdata('success')) { ?>
        <script>
            alert(<?= json_encode(session()->getFlashdata('success')) ?>);
        </script>
    <?php } ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Panel de Administración</h2>
            <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger">
                <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
            </a>
        </div>
        <table class="table table-sm table-dark">
            <h4>Usuarios</h4>
            <tr>
                <th>ID</th>
                <th>NOMBRE</th>
                <th>CORREO</th>
                <th>CONTRASEÑA</th>
                <th>CEDULA</th>
                <th>ESTADO</th>
                <th>ELIMINAR</th>
            </tr>
            <?php foreach ($DatosVista as $key) : ?>
                <tr>
                    <td><?= $key['usu_id'] ?></td>
                    <td><?= $key['usu_nombre'] ?></td>
                    <td><?= $key['usu_correo'] ?></td>
                    <td><?= $key['usu_pass'] ?></td>
                    <td><?= $key['usu_cedula'] ?></td>
                    <td><?= $key['usu_estado'] ?></td>
                    <td>
                        <a href="<?= base_url() . 'Eliminar/' . $key['usu_id'] ?>" class="btn btn-danger">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach ?>
        </table>
        <h4>Productos</h4>
        <table class="table table-sm table-dark">
            <tr>
                <th>ID</th>
                <th>NOMBRE</th>
                <th>COSTO</th>
                <th>ESTADO</th>
            </tr>
            <?php foreach ($DatosVista2 as $key) : ?>
                <tr>
                    <td><?= $key['pro_id'] ?></td>
                    <td><?= $key['pro_nombre'] ?></td>
                    <td><?= $key['pro_costo'] ?></td>
                    <td><?= $key['pro_estado'] ?></td>
                </tr>
            <?php endforeach ?>
        </table>
    </div>
<?= $this->endSection() ?>