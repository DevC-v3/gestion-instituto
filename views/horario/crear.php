<?php
$page_title = 'Crear Horario';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clock"></i> Nuevo Horario</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="dia_sem_hor" class="form-label">Día de la Semana</label>
                <select class="form-select" id="dia_sem_hor" name="dia_sem_hor">
                    <option value="">Seleccione un día</option>
                    <option value="Lunes">Lunes</option>
                    <option value="Martes">Martes</option>
                    <option value="Miércoles">Miércoles</option>
                    <option value="Jueves">Jueves</option>
                    <option value="Viernes">Viernes</option>
                    <option value="Sábado">Sábado</option>
                    <option value="Domingo">Domingo</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="hra_ini_hor" class="form-label">Hora Inicio *</label>
                <input type="time" class="form-control" id="hra_ini_hor" name="hra_ini_hor" required>
            </div>
            
            <div class="mb-3">
                <label for="hra_fin_hor" class="form-label">Hora Fin *</label>
                <input type="time" class="form-control" id="hra_fin_hor" name="hra_fin_hor" required>
            </div>
            
            <div class="mb-3">
                <label for="id_aula" class="form-label">Aula *</label>
                <select class="form-select" id="id_aula" name="id_aula" required>
                    <option value="">Seleccione un aula</option>
                    <?php while ($aula = $aulas->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?php echo $aula['id_aula']; ?>">
                        <?php echo htmlspecialchars($aula['nomb_aul']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="profesor_curso_id_prof_curso" class="form-label">Profesor-Curso *</label>
                <select class="form-select" id="profesor_curso_id_prof_curso" name="profesor_curso_id_prof_curso" required>
                    <option value="">Seleccione profesor-curso</option>
                    <?php while ($pc = $profesorCursos->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?php echo $pc['id_prof_curso']; ?>">
                        <?php echo htmlspecialchars($pc['profesor'] . ' - ' . $pc['curso']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="index.php?controller=horario&action=listar" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

