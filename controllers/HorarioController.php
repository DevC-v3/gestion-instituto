<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../models/Horario.php';
require_once __DIR__ . '/../models/Aula.php';
require_once __DIR__ . '/../models/ProfesorCurso.php';

class HorarioController {
    private $db;
    private $horario;
    private $aula;
    private $profesorCurso;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->horario = new Horario($this->db);
        $this->aula = new Aula($this->db);
        $this->profesorCurso = new ProfesorCurso($this->db);
    }

    public function listar() {
        $stmt = $this->horario->listar();
        require_once __DIR__ . '/../views/horario/listar.php';
    }

    public function crear() {
        $aulas = $this->aula->listar();
        $profesorCursos = $this->profesorCurso->listar();
        
        if (isPost()) {
            $this->horario->dia_sem_hor = $_POST['dia_sem_hor'];
            $this->horario->hra_ini_hor = $_POST['hra_ini_hor'];
            $this->horario->hra_fin_hor = $_POST['hra_fin_hor'];
            $this->horario->id_aula = $_POST['id_aula'];
            $this->horario->profesor_curso_id_prof_curso = $_POST['profesor_curso_id_prof_curso'];
            
            if ($this->horario->crear()) {
                setFlashMessage(MSG_SUCCESS, 'Horario creado exitosamente');
                redirect('index.php?controller=horario&action=listar');
            } else {
                setFlashMessage(MSG_ERROR, 'Error al crear el horario');
            }
        }
        
        require_once __DIR__ . '/../views/horario/crear.php';
    }

    public function editar() {
        $id = getParam('id');
        if (!$this->horario->obtenerPorId($id)) {
            setFlashMessage(MSG_ERROR, 'Horario no encontrado');
            redirect('index.php?controller=horario&action=listar');
        }
        
        $aulas = $this->aula->listar();
        $profesorCursos = $this->profesorCurso->listar();
        
        if (isPost()) {
            $this->horario->id_horario = $id;
            $this->horario->dia_sem_hor = $_POST['dia_sem_hor'];
            $this->horario->hra_ini_hor = $_POST['hra_ini_hor'];
            $this->horario->hra_fin_hor = $_POST['hra_fin_hor'];
            $this->horario->id_aula = $_POST['id_aula'];
            $this->horario->profesor_curso_id_prof_curso = $_POST['profesor_curso_id_prof_curso'];
            
            if ($this->horario->actualizar()) {
                setFlashMessage(MSG_SUCCESS, 'Horario actualizado exitosamente');
                redirect('index.php?controller=horario&action=listar');
            } else {
                setFlashMessage(MSG_ERROR, 'Error al actualizar el horario');
            }
        }
        
        $controller = $this;
        require_once __DIR__ . '/../views/horario/editar.php';
    }

    public function eliminar() {
        $id = getParam('id');
        $this->horario->id_horario = $id;
        
        if ($this->horario->eliminar()) {
            setFlashMessage(MSG_SUCCESS, 'Horario eliminado exitosamente');
        } else {
            setFlashMessage(MSG_ERROR, 'Error al eliminar el horario');
        }
        
        redirect('index.php?controller=horario&action=listar');
    }
}
?>

