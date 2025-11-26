<?php
$page_title = 'Listar Programas';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-diagram-3"></i> Lista de Programas</h5>
        <a href="index.php?controller=programa&action=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo Programa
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
                        <th>Duración (meses)</th>
                        <th>Modalidad</th>
                        <th>Horas Totales</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id_prog']; ?></td>
                        <td><?php echo htmlspecialchars($row['nomb_prog']); ?></td>
                        <td><?php echo htmlspecialchars($row['nom_sed'] ?? 'N/A'); ?></td>
                        <td><?php echo $row['durac_mes_prog']; ?></td>
                        <td><?php echo htmlspecialchars($row['modalidad_prog']); ?></td>
                        <td><?php echo $row['hor_tot_prog']; ?></td>
                        <td>
                            <a href="index.php?controller=programa&action=editar&id=<?php echo $row['id_prog']; ?>" 
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="index.php?controller=programa&action=eliminar&id=<?php echo $row['id_prog']; ?>" 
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

