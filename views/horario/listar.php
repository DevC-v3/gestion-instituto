<?php
$page_title = 'Listar Horarios';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-clock"></i> Lista de Horarios</h5>
        <a href="index.php?controller=horario&action=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo Horario
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Día</th>
                        <th>Hora Inicio</th>
                        <th>Hora Fin</th>
                        <th>Aula</th>
                        <th>Profesor</th>
                        <th>Curso</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_horario']; ?></td>
                        <td><?php echo htmlspecialchars($row['dia_sem_hor'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['hra_ini_hor']); ?></td>
                        <td><?php echo htmlspecialchars($row['hra_fin_hor']); ?></td>
                        <td><?php echo htmlspecialchars($row['nomb_aul'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['profesor'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['curso'] ?? 'N/A'); ?></td>
                        <td>
                            <a href="index.php?controller=horario&action=editar&id=<?php echo $row['id_horario']; ?>" 
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="index.php?controller=horario&action=eliminar&id=<?php echo $row['id_horario']; ?>" 
                               class="btn btn-sm btn-danger btn-delete">
                                <i class="bi bi-trash"></i>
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

