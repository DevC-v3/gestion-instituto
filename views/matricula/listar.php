<?php
$page_title = 'Listar Matrículas';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> Lista de Matrículas</h5>
        <a href="index.php?controller=matricula&action=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nueva Matrícula
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Estudiante</th>
                        <th>Curso</th>
                        <th>Fecha</th>
                        <th>Observaciones</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_matricula']; ?></td>
                        <td><?php echo htmlspecialchars($row['nom_est'] . ' ' . $row['ape_est']); ?></td>
                        <td><?php echo htmlspecialchars($row['nom_curs']); ?></td>
                        <td><?php echo formatDate($row['fech_matr']); ?></td>
                        <td><?php echo htmlspecialchars($row['obser_matr']); ?></td>
                        <td>
                            <a href="index.php?controller=matricula&action=historial&id_estudiante=<?php echo $row['id_estudiante']; ?>" 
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

