<?php
$page_title = 'Editar Profesor-Curso';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-person-workspace"></i> Editar Profesor-Curso</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="id_prof" class="form-label">Profesor *</label>
                <select class="form-select" id="id_prof" name="id_prof" required>
                    <option value="">Seleccione un profesor</option>
                    <?php 
                    $profesores->execute();
                    while ($prof = $profesores->fetch(PDO::FETCH_ASSOC)): 
                    ?>
                    <option value="<?php echo $prof['id_prof']; ?>" 
                            <?php echo ($prof['id_prof'] == $controller->profesorCurso->id_prof) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($prof['nom_prof'] . ' ' . $prof['apel_prof']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="id_curso" class="form-label">Curso *</label>
                <select class="form-select" id="id_curso" name="id_curso" required>
                    <option value="">Seleccione un curso</option>
                    <?php 
                    $cursos->execute();
                    while ($cur = $cursos->fetch(PDO::FETCH_ASSOC)): 
                    ?>
                    <option value="<?php echo $cur['id_curso']; ?>" 
                            <?php echo ($cur['id_curso'] == $controller->profesorCurso->id_curso) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cur['nom_curs']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="semes_prof_curs" class="form-label">Semestre *</label>
                <input type="text" class="form-control" id="semes_prof_curs" name="semes_prof_curs" 
                       value="<?php echo htmlspecialchars($controller->profesorCurso->semes_prof_curs); ?>" required>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="index.php?controller=profesorcurso&action=listar" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

