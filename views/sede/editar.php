<?php
$page_title = 'Editar Sede';
require_once __DIR__ . '/../layouts/header.php';
$sede = $controller->sede;
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-building"></i> Editar Sede</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="nom_sed" class="form-label">Nombre de la Sede *</label>
                <input type="text" class="form-control" id="nom_sed" name="nom_sed" 
                       value="<?php echo htmlspecialchars($sede->nom_sed); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="jef_sed" class="form-label">Jefe de Sede *</label>
                <input type="text" class="form-control" id="jef_sed" name="jef_sed" 
                       value="<?php echo htmlspecialchars($sede->jef_sed); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="email_sed" class="form-label">Email *</label>
                <input type="email" class="form-control" id="email_sed" name="email_sed" 
                       value="<?php echo htmlspecialchars($sede->email_sed); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="telf_sed" class="form-label">Teléfono *</label>
                <input type="text" class="form-control" id="telf_sed" name="telf_sed" 
                       value="<?php echo htmlspecialchars($sede->telf_sed); ?>" required>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="index.php?controller=sede&action=listar" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

