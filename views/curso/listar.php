<?php
$page_title = 'Listar Cursos';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-book"></i> Lista de Cursos</h5>
        <a href="index.php?controller=curso&action=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo Curso
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Créditos</th>
                        <th>Horas Prácticas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_curso']; ?></td>
                        <td><?php echo htmlspecialchars($row['cod_curs']); ?></td>
                        <td><?php echo htmlspecialchars($row['nom_curs']); ?></td>
                        <td><?php echo $row['credi_curs']; ?></td>
                        <td><?php echo $row['hrs_pract_curs'] ?? 'N/A'; ?></td>
                        <td>
                            <a href="index.php?controller=curso&action=editar&id=<?php echo $row['id_curso']; ?>" 
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="index.php?controller=curso&action=eliminar&id=<?php echo $row['id_curso']; ?>" 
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

