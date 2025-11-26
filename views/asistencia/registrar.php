<?php
$page_title = 'Registrar Asistencia';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../models/Estudiante.php';
require_once __DIR__ . '/../../config/database.php';

$database = new Database();
$db = $database->getConnection();
$estudiante = new Estudiante($db);
$estudiantes = $estudiante->listar();
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Registrar Asistencia</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="fech_asist" class="form-label">Fecha *</label>
                <input type="date" class="form-control" id="fech_asist" name="fech_asist" 
                       value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Estudiantes Presentes *</label>
                <div class="border p-3" style="max-height: 300px; overflow-y: auto;">
                    <?php while ($est = $estudiantes->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="estudiantes[]" 
                               value="<?php echo $est['id_estudiante']; ?>" id="est_<?php echo $est['id_estudiante']; ?>">
                        <label class="form-check-label" for="est_<?php echo $est['id_estudiante']; ?>">
                            <?php echo htmlspecialchars($est['nom_est'] . ' ' . $est['ape_est']); ?>
                        </label>
                        <input type="text" class="form-control form-control-sm mt-1" 
                               name="obser_det_asist_<?php echo $est['id_estudiante']; ?>" 
                               placeholder="Observación (opcional)">
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary">Registrar Asistencia</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

