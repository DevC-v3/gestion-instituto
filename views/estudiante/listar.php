<?php
$page_title = 'Listar Estudiantes';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-people"></i> Lista de Estudiantes</h5>
        <a href="index.php?controller=estudiante&action=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo Estudiante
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
                        <th>Programa</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_estudiante']; ?></td>
                        <td><?php echo htmlspecialchars($row['dni_est']); ?></td>
                        <td><?php echo htmlspecialchars($row['nom_est']); ?></td>
                        <td><?php echo htmlspecialchars($row['ape_est']); ?></td>
                        <td><?php echo htmlspecialchars($row['email_est']); ?></td>
                        <td><?php echo htmlspecialchars($row['nomb_prog'] ?? 'N/A'); ?></td>
                        <td>
                            <a href="index.php?controller=estudiante&action=perfil&id=<?php echo $row['id_estudiante']; ?>" 
                               class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="index.php?controller=estudiante&action=editar&id=<?php echo $row['id_estudiante']; ?>" 
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="index.php?controller=estudiante&action=eliminar&id=<?php echo $row['id_estudiante']; ?>" 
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

