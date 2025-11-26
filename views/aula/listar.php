<?php
$page_title = 'Listar Aulas';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-door-open"></i> Lista de Aulas</h5>
        <a href="index.php?controller=aula&action=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nueva Aula
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Sede</th>
                        <th>Piso</th>
                        <th>Capacidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_aula']; ?></td>
                        <td><?php echo htmlspecialchars($row['nomb_aul']); ?></td>
                        <td><?php echo htmlspecialchars($row['nom_sed'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['piso_aul']); ?></td>
                        <td><?php echo htmlspecialchars($row['capaci_aul']); ?></td>
                        <td>
                            <a href="index.php?controller=aula&action=editar&id=<?php echo $row['id_aula']; ?>" 
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="index.php?controller=aula&action=eliminar&id=<?php echo $row['id_aula']; ?>" 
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

