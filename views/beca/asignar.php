<?php
$page_title = 'Asignar Beca';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-award"></i> Asignar Beca a Estudiante</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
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
            
            <div class="mb-3">
                <label for="id_beca" class="form-label">Beca *</label>
                <select class="form-select" id="id_beca" name="id_beca" required>
                    <option value="">Seleccione una beca</option>
                    <?php while ($bec = $becas->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?php echo $bec['id_beca']; ?>">
                        <?php echo htmlspecialchars($bec['nom_bec'] ?? 'Beca #' . $bec['id_beca']); ?> - 
                        <?php echo htmlspecialchars($bec['tipo_bec']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="index.php?controller=beca&action=listar" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Asignar Beca</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

