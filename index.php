<?php
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/messages.php';

// Obtener controlador y acción
$controller_name = getParam('controller', 'dashboard');
$action = getParam('action', 'index');

// Cargar controlador
$controller_file = __DIR__ . '/controllers/' . ucfirst($controller_name) . 'Controller.php';

if (file_exists($controller_file)) {
    require_once $controller_file;
    $controller_class = ucfirst($controller_name) . 'Controller';
    
    if (class_exists($controller_class)) {
        $controller = new $controller_class();
        
        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            echo "Acción no encontrada: $action";
        }
    } else {
        echo "Clase no encontrada: $controller_class";
    }
} else {
    // Dashboard por defecto
    require_once __DIR__ . '/views/layouts/header.php';
    ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-speedometer2"></i> Dashboard</h5>
                </div>
                <div class="card-body">
                    <h4>Bienvenido al Sistema de Gestión de Instituto</h4>
                    <p class="text-muted">Seleccione una opción del menú para comenzar.</p>
                    
                    <div class="row mt-4">
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-building"></i></h5>
                                    <a href="index.php?controller=sede&action=listar" class="btn btn-primary">Sedes</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-diagram-3"></i></h5>
                                    <a href="index.php?controller=programa&action=listar" class="btn btn-primary">Programas</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-door-open"></i></h5>
                                    <a href="index.php?controller=aula&action=listar" class="btn btn-primary">Aulas</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-people"></i></h5>
                                    <a href="index.php?controller=estudiante&action=listar" class="btn btn-primary">Estudiantes</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-person-badge"></i></h5>
                                    <a href="index.php?controller=profesor&action=listar" class="btn btn-primary">Profesores</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-book"></i></h5>
                                    <a href="index.php?controller=curso&action=listar" class="btn btn-primary">Cursos</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-person-workspace"></i></h5>
                                    <a href="index.php?controller=profesorcurso&action=listar" class="btn btn-primary">Profesor-Curso</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-clock"></i></h5>
                                    <a href="index.php?controller=horario&action=listar" class="btn btn-primary">Horarios</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-clipboard-check"></i></h5>
                                    <a href="index.php?controller=matricula&action=listar" class="btn btn-primary">Matrículas</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-journal-text"></i></h5>
                                    <a href="index.php?controller=nota&action=listar" class="btn btn-primary">Notas</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-receipt"></i></h5>
                                    <a href="index.php?controller=factura&action=listar" class="btn btn-primary">Facturas</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-calendar-check"></i></h5>
                                    <a href="index.php?controller=asistencia&action=listar" class="btn btn-primary">Asistencia</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5><i class="bi bi-award"></i></h5>
                                    <a href="index.php?controller=beca&action=listar" class="btn btn-primary">Becas</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    require_once __DIR__ . '/views/layouts/footer.php';
}
?>
