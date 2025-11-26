<?php
$page_title = 'Listar Profesor-Curso';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-person-workspace"></i> Lista de Profesor-Curso</h5>
        <a href="index.php?controller=profesorcurso&action=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo Profesor-Curso
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Profesor</th>
                        <th>Curso</th>
                        <th>Semestre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_prof_curso']; ?></td>
                        <td><?php echo htmlspecialchars($row['profesor'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['curso'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['semes_prof_curs']); ?></td>
                        <td>
                            <a href="index.php?controller=profesorcurso&action=editar&id=<?php echo $row['id_prof_curso']; ?>" 
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="index.php?controller=profesorcurso&action=eliminar&id=<?php echo $row['id_prof_curso']; ?>" 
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

