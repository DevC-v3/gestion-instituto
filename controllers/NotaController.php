<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../models/Nota.php';
require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../models/Curso.php';

class NotaController {
    private $db;
    private $nota;
    private $estudiante;
    private $curso;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->nota = new Nota($this->db);
        $this->estudiante = new Estudiante($this->db);
        $this->curso = new Curso($this->db);
    }

    public function listar() {
        $stmt = $this->nota->listar();
        require_once __DIR__ . '/../views/notas/listar.php';
    }

    public function registrar() {
        
        $estudiantes = $this->estudiante->listar();
        $cursos = $this->curso->listar();
        
        if (isPost()) {
            $this->nota->id_estudiante = $_POST['id_estudiante'];
            $this->nota->id_curso = $_POST['id_curso'];
            $this->nota->tipo_not = $_POST['tipo_not'];
            $this->nota->calif_not = $_POST['calif_not'];
            
            if ($this->nota->crear()) {
                setFlashMessage(MSG_SUCCESS, 'Nota registrada exitosamente');
                redirect('index.php?controller=nota&action=registrar');
            } else {
                setFlashMessage(MSG_ERROR, 'Error al registrar la nota');
            }
        }
        
        require_once __DIR__ . '/../views/notas/registrar.php';
    }

    public function boletin() {
        
        $id_estudiante = getParam('id_estudiante');
        $query = "SELECT n.*, c.nom_curs, c.cod_curs 
                  FROM notas n 
                  LEFT JOIN curso c ON n.id_curso = c.id_curso 
                  WHERE n.id_estudiante = ? 
                  ORDER BY c.nom_curs, n.tipo_not";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id_estudiante);
        $stmt->execute();
        
        $controller = $this;
        require_once __DIR__ . '/../views/notas/boletin.php';
    }
}
?>

