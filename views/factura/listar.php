<?php
$page_title = 'Listar Facturas';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-receipt"></i> Lista de Facturas</h5>
        <a href="index.php?controller=factura&action=generar" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Generar Factura
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>N° Factura</th>
                        <th>Estudiante</th>
                        <th>Fecha</th>
                        <th>Monto</th>
                        <th>Valor</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id_factura']); ?></td>
                        <td><?php echo htmlspecialchars($row['nom_est'] . ' ' . $row['ape_est']); ?></td>
                        <td><?php echo formatDate($row['fech_emis_fact']); ?></td>
                        <td><?php echo formatMoney($row['mont_fact']); ?></td>
                        <td><?php echo formatMoney($row['val_fact']); ?></td>
                        <td>
                            <span class="badge bg-<?php 
                                echo $row['estado_fact'] == 'Pagada' ? 'success' : 
                                    ($row['estado_fact'] == 'Pendiente' ? 'warning' : 'danger'); 
                            ?>">
                                <?php echo htmlspecialchars($row['estado_fact']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="index.php?controller=factura&action=detalle&id=<?php echo $row['id_factura']; ?>" 
                               class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

