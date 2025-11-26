<?php
$page_title = 'Perfil del Estudiante';
require_once __DIR__ . '/../layouts/header.php';
$estudiante = $controller->estudiante;
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-person-circle"></i> Perfil del Estudiante</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Información Personal</h6>
                <table class="table table-borderless">
                    <tr>
                        <th>DNI:</th>
                        <td><?php echo htmlspecialchars($estudiante->dni_est); ?></td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td><?php echo htmlspecialchars($estudiante->nom_est); ?></td>
                    </tr>
                    <tr>
                        <th>Apellido:</th>
                        <td><?php echo htmlspecialchars($estudiante->ape_est); ?></td>
                    </tr>
                    <tr>
                        <th>Fecha de Nacimiento:</th>
                        <td><?php echo formatDate($estudiante->nac_est); ?></td>
                    </tr>
                    <tr>
                        <th>Dirección:</th>
                        <td><?php echo htmlspecialchars($estudiante->direc_est); ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Información de Contacto</h6>
                <table class="table table-borderless">
                    <tr>
                        <th>Email:</th>
                        <td><?php echo htmlspecialchars($estudiante->email_est); ?></td>
                    </tr>
                    <tr>
                        <th>Teléfono:</th>
                        <td><?php echo htmlspecialchars($estudiante->telf_est); ?></td>
                    </tr>
                    <tr>
                        <th>Fecha de Ingreso:</th>
                        <td><?php echo formatDate($estudiante->fech_ingr_est); ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="index.php?controller=estudiante&action=editar&id=<?php echo $estudiante->id_estudiante; ?>" 
               class="btn btn-primary">
                <i class="bi bi-pencil"></i> Editar
            </a>
            <a href="index.php?controller=matricula&action=historial&id_estudiante=<?php echo $estudiante->id_estudiante; ?>" 
               class="btn btn-info">
                <i class="bi bi-clipboard-check"></i> Ver Matrículas
            </a>
            <a href="index.php?controller=nota&action=boletin&id_estudiante=<?php echo $estudiante->id_estudiante; ?>" 
               class="btn btn-success">
                <i class="bi bi-journal-text"></i> Ver Boletín
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

