<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../models/Beca.php';
require_once __DIR__ . '/../models/Estudiante.php';

class BecaController {
    private $db;
    private $beca;
    private $estudiante;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->beca = new Beca($this->db);
        $this->estudiante = new Estudiante($this->db);
    }

    public function listar() {
        $stmt = $this->beca->listar();
        require_once __DIR__ . '/../views/beca/listar.php';
    }

    public function asignar() {
        
        $becas = $this->beca->listar();
        $estudiantes = $this->estudiante->listar();
        
        if (isPost()) {
            $query = "INSERT INTO beca_estudiante 
                      (estudiante_id_estudiante, beca_id_beca) 
                      VALUES (?, ?)";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$_POST['id_estudiante'], $_POST['id_beca']]);
            
            setFlashMessage(MSG_SUCCESS, 'Beca asignada exitosamente');
            redirect('index.php?controller=beca&action=listar');
        }
        
        require_once __DIR__ . '/../views/beca/asignar.php';
    }

    public function solicitudes() {
        
        $query = "SELECT be.*, e.nom_est, e.ape_est, b.nom_bec, b.tipo_bec 
                  FROM beca_estudiante be 
                  LEFT JOIN estudiante e ON be.estudiante_id_estudiante = e.id_estudiante 
                  LEFT JOIN beca b ON be.beca_id_beca = b.id_beca 
                  ORDER BY be.id_beca_estudiante DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        $controller = $this;
        require_once __DIR__ . '/../views/beca/solicitudes.php';
    }
}
?>

