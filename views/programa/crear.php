<?php
$page_title = 'Crear Programa';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-diagram-3"></i> Nuevo Programa</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="id_sede" class="form-label">Sede *</label>
                <select class="form-select" id="id_sede" name="id_sede" required>
                    <option value="">Seleccione una sede</option>
                    <?php while ($sede = $sedes->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?php echo $sede['id_sede']; ?>">
                        <?php echo htmlspecialchars($sede['nom_sed']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="nomb_prog" class="form-label">Nombre del Programa *</label>
                <input type="text" class="form-control" id="nomb_prog" name="nomb_prog" required>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="durac_mes_prog" class="form-label">Duración (meses) *</label>
                    <input type="number" class="form-control" id="durac_mes_prog" name="durac_mes_prog" min="1" required>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="modalidad_prog" class="form-label">Modalidad *</label>
                    <select class="form-select" id="modalidad_prog" name="modalidad_prog" required>
                        <option value="Presencial">Presencial</option>
                        <option value="Virtual">Virtual</option>
                        <option value="Mixta">Mixta</option>
                    </select>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="hor_tot_prog" class="form-label">Horas Totales *</label>
                    <input type="number" class="form-control" id="hor_tot_prog" name="hor_tot_prog" min="1" required>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="index.php?controller=programa&action=listar" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

