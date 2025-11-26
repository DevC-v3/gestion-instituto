<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../models/ProfesorCurso.php';
require_once __DIR__ . '/../models/Profesor.php';
require_once __DIR__ . '/../models/Curso.php';

class ProfesorCursoController {
    private $db;
    private $profesorCurso;
    private $profesor;
    private $curso;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->profesorCurso = new ProfesorCurso($this->db);
        $this->profesor = new Profesor($this->db);
        $this->curso = new Curso($this->db);
    }

    public function listar() {
        $stmt = $this->profesorCurso->listar();
        require_once __DIR__ . '/../views/profesorcurso/listar.php';
    }

    public function crear() {
        $profesores = $this->profesor->listar();
        $cursos = $this->curso->listar();
        
        if (isPost()) {
            $this->profesorCurso->id_prof = $_POST['id_prof'];
            $this->profesorCurso->id_curso = $_POST['id_curso'];
            $this->profesorCurso->semes_prof_curs = $_POST['semes_prof_curs'];
            
            if ($this->profesorCurso->crear()) {
                setFlashMessage(MSG_SUCCESS, 'Profesor-Curso creado exitosamente');
                redirect('index.php?controller=profesorcurso&action=listar');
            } else {
                setFlashMessage(MSG_ERROR, 'Error al crear el profesor-curso');
            }
        }
        
        require_once __DIR__ . '/../views/profesorcurso/crear.php';
    }

    public function editar() {
        $id = getParam('id');
        if (!$this->profesorCurso->obtenerPorId($id)) {
            setFlashMessage(MSG_ERROR, 'Profesor-Curso no encontrado');
            redirect('index.php?controller=profesorcurso&action=listar');
        }
        
        $profesores = $this->profesor->listar();
        $cursos = $this->curso->listar();
        
        if (isPost()) {
            $this->profesorCurso->id_prof_curso = $id;
            $this->profesorCurso->id_prof = $_POST['id_prof'];
            $this->profesorCurso->id_curso = $_POST['id_curso'];
            $this->profesorCurso->semes_prof_curs = $_POST['semes_prof_curs'];
            
            if ($this->profesorCurso->actualizar()) {
                setFlashMessage(MSG_SUCCESS, 'Profesor-Curso actualizado exitosamente');
                redirect('index.php?controller=profesorcurso&action=listar');
            } else {
                setFlashMessage(MSG_ERROR, 'Error al actualizar el profesor-curso');
            }
        }
        
        $controller = $this;
        require_once __DIR__ . '/../views/profesorcurso/editar.php';
    }

    public function eliminar() {
        $id = getParam('id');
        $this->profesorCurso->id_prof_curso = $id;
        
        if ($this->profesorCurso->eliminar()) {
            setFlashMessage(MSG_SUCCESS, 'Profesor-Curso eliminado exitosamente');
        } else {
            setFlashMessage(MSG_ERROR, 'Error al eliminar el profesor-curso');
        }
        
        redirect('index.php?controller=profesorcurso&action=listar');
    }
}
?>

