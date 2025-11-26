<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../models/Asistencia.php';
require_once __DIR__ . '/../models/Estudiante.php';

class AsistenciaController {
    private $db;
    private $asistencia;
    private $estudiante;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->asistencia = new Asistencia($this->db);
        $this->estudiante = new Estudiante($this->db);
    }

    public function listar() {
        $query = "SELECT a.*, 
                         CONCAT(p.nom_prof, ' ', p.apel_prof) as profesor,
                         c.nom_curs as curso
                  FROM asistencia a 
                  LEFT JOIN profesor_curso pc ON a.profesor_curso_id_prof_curso = pc.id_prof_curso
                  LEFT JOIN profesor p ON pc.id_prof = p.id_prof
                  LEFT JOIN curso c ON pc.id_curso = c.id_curso
                  ORDER BY a.fech_asist DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        require_once __DIR__ . '/../views/asistencia/listar.php';
    }

    public function registrar() {
        
        if (isPost()) {
            // Necesitamos profesor_curso_id_prof_curso, por ahora usamos un valor por defecto
            // En producción, esto debería venir del formulario
            $this->asistencia->profesor_curso_id_prof_curso = $_POST['profesor_curso_id'] ?? 1;
            $this->asistencia->fech_asist = $_POST['fech_asist'];
            
            $id_asistencia = $this->asistencia->crear();
            
            if ($id_asistencia) {
                // Registrar detalles de asistencia
                if (isset($_POST['estudiantes'])) {
                    $query = "INSERT INTO detalle_asistencia 
                              (fech_asist, obser_det_asist, id_asistencia, id_estudiante) 
                              VALUES (?, ?, ?, ?)";
                    $stmt = $this->db->prepare($query);
                    
                    foreach ($_POST['estudiantes'] as $estudiante_id) {
                        $fecha = $_POST['fech_asist'];
                        $observacion = $_POST['obser_det_asist_' . $estudiante_id] ?? '';
                        $stmt->execute([$fecha, $observacion, $id_asistencia, $estudiante_id]);
                    }
                }
                
                setFlashMessage(MSG_SUCCESS, 'Asistencia registrada exitosamente');
                redirect('index.php?controller=asistencia&action=registrar');
            } else {
                setFlashMessage(MSG_ERROR, 'Error al registrar la asistencia');
            }
        }
        
        require_once __DIR__ . '/../views/asistencia/registrar.php';
    }

    public function reporte() {
        
        $id_estudiante = getParam('id_estudiante');
        $query = "SELECT da.*, e.nom_est, e.ape_est 
                  FROM detalle_asistencia da 
                  LEFT JOIN estudiante e ON da.id_estudiante = e.id_estudiante 
                  WHERE da.id_estudiante = ? 
                  ORDER BY da.fech_asist DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id_estudiante);
        $stmt->execute();
        
        $controller = $this;
        require_once __DIR__ . '/../views/asistencia/reporte.php';
    }
}
?>

