<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../models/Matricula.php';
require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../models/Curso.php';

class MatriculaController {
    private $db;
    private $matricula;
    private $estudiante;
    private $curso;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->matricula = new Matricula($this->db);
        $this->estudiante = new Estudiante($this->db);
        $this->curso = new Curso($this->db);
    }

    public function listar() {
        $stmt = $this->matricula->listar();
        require_once __DIR__ . '/../views/matricula/listar.php';
    }

    public function crear() {
        
        $estudiantes = $this->estudiante->listar();
        $cursos = $this->curso->listar();
        
        if (isPost()) {
            $this->matricula->id_curso = $_POST['id_curso'];
            $this->matricula->id_estudiante = $_POST['id_estudiante'];
            $this->matricula->fech_matr = $_POST['fech_matr'];
            $this->matricula->obser_matr = $_POST['obser_matr'];
            
            if ($this->matricula->crear()) {
                setFlashMessage(MSG_SUCCESS, 'Matrícula creada exitosamente');
                redirect('index.php?controller=matricula&action=listar');
            } else {
                setFlashMessage(MSG_ERROR, 'Error al crear la matrícula');
            }
        }
        
        require_once __DIR__ . '/../views/matricula/crear.php';
    }

    public function historial() {
        
        $id_estudiante = getParam('id_estudiante');
        $query = "SELECT m.*, c.nom_curs, c.cod_curs 
                  FROM matricula m 
                  LEFT JOIN curso c ON m.id_curso = c.id_curso 
                  WHERE m.id_estudiante = ? 
                  ORDER BY m.fech_matr DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id_estudiante);
        $stmt->execute();
        
        $controller = $this;
        require_once __DIR__ . '/../views/matricula/historial.php';
    }
}
?>

