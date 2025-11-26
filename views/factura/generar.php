<?php
$page_title = 'Generar Factura';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-receipt-cutoff"></i> Generar Factura</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="id_matricula" class="form-label">Matrícula *</label>
                <select class="form-select" id="id_matricula" name="id_matricula" required>
                    <option value="">Seleccione una matrícula</option>
                    <?php while ($mat = $matriculas->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?php echo $mat['id_matricula']; ?>">
                        Matrícula #<?php echo $mat['id_matricula']; ?> - 
                        <?php echo htmlspecialchars($mat['nom_est'] . ' ' . $mat['ape_est']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="fech_emis_fact" class="form-label">Fecha de Emisión *</label>
                <input type="date" class="form-control" id="fech_emis_fact" name="fech_emis_fact" 
                       value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="mont_fact" class="form-label">Monto *</label>
                    <input type="number" step="0.01" class="form-control" id="mont_fact" name="mont_fact" 
                           min="0" required>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="val_fact" class="form-label">Valor *</label>
                    <input type="number" step="0.01" class="form-control" id="val_fact" name="val_fact" 
                           min="0" required>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="estado_fact" class="form-label">Estado *</label>
                    <select class="form-select" id="estado_fact" name="estado_fact" required>
                        <option value="Pendiente">Pendiente</option>
                        <option value="Pagada">Pagada</option>
                        <option value="Anulada">Anulada</option>
                    </select>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="index.php?controller=factura&action=listar" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Generar Factura</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

