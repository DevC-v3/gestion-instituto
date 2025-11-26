<?php
$page_title = 'Listar Profesores';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-person-badge"></i> Lista de Profesores</h5>
        <a href="index.php?controller=profesor&action=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo Profesor
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>DNI</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_prof']; ?></td>
                        <td><?php echo htmlspecialchars($row['dni_prof']); ?></td>
                        <td><?php echo htmlspecialchars($row['nom_prof']); ?></td>
                        <td><?php echo htmlspecialchars($row['apel_prof']); ?></td>
                        <td><?php echo htmlspecialchars($row['email_prof']); ?></td>
                        <td><?php echo htmlspecialchars($row['telef_prof']); ?></td>
                        <td>
                            <a href="index.php?controller=profesor&action=editar&id=<?php echo $row['id_prof']; ?>" 
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="index.php?controller=profesor&action=eliminar&id=<?php echo $row['id_prof']; ?>" 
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

