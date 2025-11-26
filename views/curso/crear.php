<?php
$page_title = 'Crear Curso';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-book-plus"></i> Nuevo Curso</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="cod_curs" class="form-label">Código del Curso *</label>
                    <input type="text" class="form-control" id="cod_curs" name="cod_curs" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="credi_curs" class="form-label">Créditos *</label>
                    <input type="number" class="form-control" id="credi_curs" name="credi_curs" min="1" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="nom_curs" class="form-label">Nombre del Curso *</label>
                <input type="text" class="form-control" id="nom_curs" name="nom_curs" required>
            </div>
            
            <div class="mb-3">
                <label for="hrs_pract_curs" class="form-label">Horas Prácticas</label>
                <input type="number" class="form-control" id="hrs_pract_curs" name="hrs_pract_curs" min="0">
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="index.php?controller=curso&action=listar" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

