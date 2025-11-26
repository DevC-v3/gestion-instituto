<?php
$page_title = 'Solicitudes de Becas';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-award"></i> Solicitudes de Becas</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Estudiante</th>
                        <th>Beca</th>
                        <th>Tipo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_beca_estudiante']; ?></td>
                        <td><?php echo htmlspecialchars($row['nom_est'] . ' ' . $row['ape_est']); ?></td>
                        <td><?php echo htmlspecialchars($row['nom_bec'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['tipo_bec']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

