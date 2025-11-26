<?php
$page_title = 'Listar Becas';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-award"></i> Lista de Becas</h5>
        <a href="index.php?controller=beca&action=asignar" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Asignar Beca
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Monto Máximo</th>
                        <th>Requisitos</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_beca']; ?></td>
                        <td><?php echo htmlspecialchars($row['nom_bec'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['tipo_bec']); ?></td>
                        <td><?php echo formatMoney($row['mont_max_bec']); ?></td>
                        <td><?php echo htmlspecialchars($row['reqs']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

