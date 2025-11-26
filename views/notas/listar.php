<?php
$page_title = 'Listar Notas';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-journal-text"></i> Lista de Notas</h5>
        <a href="index.php?controller=nota&action=registrar" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Registrar Nota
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
                        <th>Tipo</th>
                        <th>Calificación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_notas']; ?></td>
                        <td><?php echo htmlspecialchars($row['nom_est'] . ' ' . $row['ape_est']); ?></td>
                        <td><?php echo htmlspecialchars($row['nom_curs']); ?></td>
                        <td><?php echo htmlspecialchars($row['tipo_not'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['calif_not']); ?></td>
                        <td>
                            <a href="index.php?controller=nota&action=boletin&id_estudiante=<?php echo $row['id_estudiante']; ?>" 
                               class="btn btn-sm btn-info">
                                <i class="bi bi-file-text"></i> Ver Boletín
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

