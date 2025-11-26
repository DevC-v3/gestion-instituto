<?php
$page_title = 'Detalle de Factura';
require_once __DIR__ . '/../layouts/header.php';
$factura = $controller->factura;
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-receipt"></i> Detalle de Factura</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Información de la Factura</h6>
                <table class="table table-borderless">
                    <tr>
                        <th>N° Factura:</th>
                        <td><?php echo htmlspecialchars($factura->id_factura); ?></td>
                    </tr>
                    <tr>
                        <th>Fecha de Emisión:</th>
                        <td><?php echo formatDate($factura->fech_emis_fact); ?></td>
                    </tr>
                    <tr>
                        <th>Monto:</th>
                        <td><?php echo formatMoney($factura->mont_fact); ?></td>
                    </tr>
                    <tr>
                        <th>Valor:</th>
                        <td><?php echo formatMoney($factura->val_fact); ?></td>
                    </tr>
                    <tr>
                        <th>Estado:</th>
                        <td>
                            <span class="badge bg-<?php 
                                echo $factura->estado_fact == 'Pagada' ? 'success' : 
                                    ($factura->estado_fact == 'Pendiente' ? 'warning' : 'danger'); 
                            ?>">
                                <?php echo htmlspecialchars($factura->estado_fact); ?>
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="index.php?controller=factura&action=listar" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

