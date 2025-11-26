<?php
$page_title = 'Listar Sedes';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-building"></i> Lista de Sedes</h5>
        <a href="index.php?controller=sede&action=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nueva Sede
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Jefe de Sede</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_sede']; ?></td>
                        <td><?php echo htmlspecialchars($row['nom_sed']); ?></td>
                        <td><?php echo htmlspecialchars($row['jef_sed']); ?></td>
                        <td><?php echo htmlspecialchars($row['email_sed']); ?></td>
                        <td><?php echo htmlspecialchars($row['telf_sed']); ?></td>
                        <td>
                            <a href="index.php?controller=sede&action=editar&id=<?php echo $row['id_sede']; ?>" 
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="index.php?controller=sede&action=eliminar&id=<?php echo $row['id_sede']; ?>" 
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

