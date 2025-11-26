<?php
$page_title = 'Editar Profesor';
require_once __DIR__ . '/../layouts/header.php';
$profesor = $controller->profesor;
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-person-gear"></i> Editar Profesor</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="dni_prof" class="form-label">DNI *</label>
                    <input type="text" class="form-control" id="dni_prof" name="dni_prof" 
                           value="<?php echo htmlspecialchars($profesor->dni_prof); ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="nac_prof" class="form-label">Fecha de Nacimiento</label>
                    <input type="date" class="form-control" id="nac_prof" name="nac_prof" 
                           value="<?php echo $profesor->nac_prof; ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nom_prof" class="form-label">Nombre *</label>
                    <input type="text" class="form-control" id="nom_prof" name="nom_prof" 
                           value="<?php echo htmlspecialchars($profesor->nom_prof); ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="apel_prof" class="form-label">Apellido *</label>
                    <input type="text" class="form-control" id="apel_prof" name="apel_prof" 
                           value="<?php echo htmlspecialchars($profesor->apel_prof); ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="direc_prof" class="form-label">Dirección *</label>
                <input type="text" class="form-control" id="direc_prof" name="direc_prof" 
                       value="<?php echo htmlspecialchars($profesor->direc_prof); ?>" required>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email_prof" class="form-label">Email *</label>
                    <input type="email" class="form-control" id="email_prof" name="email_prof" 
                           value="<?php echo htmlspecialchars($profesor->email_prof); ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="telef_prof" class="form-label">Teléfono *</label>
                    <input type="text" class="form-control" id="telef_prof" name="telef_prof" 
                           value="<?php echo htmlspecialchars($profesor->telef_prof); ?>" required>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="index.php?controller=profesor&action=listar" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

