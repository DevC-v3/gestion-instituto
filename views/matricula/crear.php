<?php
$page_title = 'Crear Matrícula';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clipboard-plus"></i> Nueva Matrícula</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="id_estudiante" class="form-label">Estudiante *</label>
                    <select class="form-select" id="id_estudiante" name="id_estudiante" required>
                        <option value="">Seleccione un estudiante</option>
                        <?php while ($est = $estudiantes->fetch(PDO::FETCH_ASSOC)): ?>
                        <option value="<?php echo $est['id_estudiante']; ?>">
                            <?php echo htmlspecialchars($est['nom_est'] . ' ' . $est['ape_est']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="id_curso" class="form-label">Curso *</label>
                    <select class="form-select" id="id_curso" name="id_curso" required>
                        <option value="">Seleccione un curso</option>
                        <?php while ($cur = $cursos->fetch(PDO::FETCH_ASSOC)): ?>
                        <option value="<?php echo $cur['id_curso']; ?>">
                            <?php echo htmlspecialchars($cur['nom_curs']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="fech_matr" class="form-label">Fecha de Matrícula *</label>
                <input type="date" class="form-control" id="fech_matr" name="fech_matr" 
                       value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="obser_matr" class="form-label">Observaciones *</label>
                <textarea class="form-control" id="obser_matr" name="obser_matr" rows="3" required></textarea>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="index.php?controller=matricula&action=listar" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

