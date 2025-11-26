<?php
$page_title = 'Listar Asistencias';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Lista de Asistencias</h5>
        <a href="index.php?controller=asistencia&action=registrar" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Registrar Asistencia
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Profesor</th>
                        <th>Curso</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_asistencia']; ?></td>
                        <td><?php echo formatDate($row['fech_asist']); ?></td>
                        <td><?php echo htmlspecialchars($row['profesor'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['curso'] ?? 'N/A'); ?></td>
                        <td>
                            <a href="index.php?controller=asistencia&action=reporte&id_asistencia=<?php echo $row['id_asistencia']; ?>" 
                               class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i> Ver Detalle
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

