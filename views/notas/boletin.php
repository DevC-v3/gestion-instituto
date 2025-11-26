<?php
$page_title = 'Boletín de Notas';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-journal-text"></i> Boletín de Notas</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Curso</th>
                        <th>Código</th>
                        <th>Tipo</th>
                        <th>Calificación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nom_curs']); ?></td>
                        <td><?php echo htmlspecialchars($row['cod_curs']); ?></td>
                        <td><?php echo htmlspecialchars($row['tipo_not'] ?? 'N/A'); ?></td>
                        <td><strong><?php echo htmlspecialchars($row['calif_not']); ?></strong></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

