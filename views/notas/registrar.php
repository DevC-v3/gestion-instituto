<?php
$page_title = 'Registrar Notas';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-journal-text"></i> Registrar Nota</h5>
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
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tipo_not" class="form-label">Tipo de Nota</label>
                    <select class="form-select" id="tipo_not" name="tipo_not">
                        <option value="Parcial">Parcial</option>
                        <option value="Final">Final</option>
                        <option value="Práctica">Práctica</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="calif_not" class="form-label">Calificación *</label>
                    <input type="text" class="form-control" id="calif_not" name="calif_not" 
                           placeholder="Ej: 15, 18, 20" maxlength="2" required>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary">Registrar Nota</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

