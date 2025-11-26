<?php
$page_title = 'Editar Estudiante';
require_once __DIR__ . '/../layouts/header.php';
$estudiante = $controller->estudiante;
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-person-gear"></i> Editar Estudiante</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="dni_est" class="form-label">DNI *</label>
                    <input type="text" class="form-control" id="dni_est" name="dni_est" 
                           value="<?php echo htmlspecialchars($estudiante->dni_est); ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="id_prog" class="form-label">Programa *</label>
                    <select class="form-select" id="id_prog" name="id_prog" required>
                        <option value="">Seleccione un programa</option>
                        <?php 
                        $programas->execute();
                        while ($prog = $programas->fetch(PDO::FETCH_ASSOC)): 
                        ?>
                        <option value="<?php echo $prog['id_prog']; ?>" 
                                <?php echo ($prog['id_prog'] == $estudiante->id_prog) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($prog['nomb_prog']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nom_est" class="form-label">Nombre *</label>
                    <input type="text" class="form-control" id="nom_est" name="nom_est" 
                           value="<?php echo htmlspecialchars($estudiante->nom_est); ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="ape_est" class="form-label">Apellido *</label>
                    <input type="text" class="form-control" id="ape_est" name="ape_est" 
                           value="<?php echo htmlspecialchars($estudiante->ape_est); ?>" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nac_est" class="form-label">Fecha de Nacimiento</label>
                    <input type="date" class="form-control" id="nac_est" name="nac_est" 
                           value="<?php echo $estudiante->nac_est; ?>">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="fech_ingr_est" class="form-label">Fecha de Ingreso *</label>
                    <input type="date" class="form-control" id="fech_ingr_est" name="fech_ingr_est" 
                           value="<?php echo $estudiante->fech_ingr_est; ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="direc_est" class="form-label">Dirección *</label>
                <input type="text" class="form-control" id="direc_est" name="direc_est" 
                       value="<?php echo htmlspecialchars($estudiante->direc_est); ?>" required>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email_est" class="form-label">Email *</label>
                    <input type="email" class="form-control" id="email_est" name="email_est" 
                           value="<?php echo htmlspecialchars($estudiante->email_est); ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="telf_est" class="form-label">Teléfono *</label>
                    <input type="text" class="form-control" id="telf_est" name="telf_est" 
                           value="<?php echo htmlspecialchars($estudiante->telf_est); ?>" required>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="index.php?controller=estudiante&action=listar" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

