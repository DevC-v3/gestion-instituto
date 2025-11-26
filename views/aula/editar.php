<?php
$page_title = 'Editar Aula';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-door-open"></i> Editar Aula</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="id_sede" class="form-label">Sede *</label>
                <select class="form-select" id="id_sede" name="id_sede" required>
                    <option value="">Seleccione una sede</option>
                    <?php 
                    $sedes->execute();
                    while ($sede = $sedes->fetch(PDO::FETCH_ASSOC)): 
                    ?>
                    <option value="<?php echo $sede['id_sede']; ?>" 
                            <?php echo ($sede['id_sede'] == $controller->aula->id_sede) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($sede['nom_sed']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="nomb_aul" class="form-label">Nombre del Aula *</label>
                <input type="text" class="form-control" id="nomb_aul" name="nomb_aul" 
                       value="<?php echo htmlspecialchars($controller->aula->nomb_aul); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="piso_aul" class="form-label">Piso *</label>
                <input type="number" class="form-control" id="piso_aul" name="piso_aul" 
                       value="<?php echo htmlspecialchars($controller->aula->piso_aul); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="capaci_aul" class="form-label">Capacidad *</label>
                <input type="number" class="form-control" id="capaci_aul" name="capaci_aul" 
                       value="<?php echo htmlspecialchars($controller->aula->capaci_aul); ?>" required>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="index.php?controller=aula&action=listar" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

