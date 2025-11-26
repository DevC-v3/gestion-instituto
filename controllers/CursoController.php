<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../includes/validations.php';
require_once __DIR__ . '/../models/Curso.php';

class CursoController {
    private $db;
    private $curso;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->curso = new Curso($this->db);
    }

    public function listar() {
        $stmt = $this->curso->listar();
        require_once __DIR__ . '/../views/curso/listar.php';
    }

    public function crear() {
        
        if (isPost()) {
            $errors = validateCurso($_POST);
            
            if (empty($errors)) {
                $this->curso->cod_curs = $_POST['cod_curs'];
                $this->curso->nom_curs = $_POST['nom_curs'];
                $this->curso->credi_curs = $_POST['credi_curs'];
                $this->curso->hrs_pract_curs = $_POST['hrs_pract_curs'] ?: null;
                
                if ($this->curso->crear()) {
                    setFlashMessage(MSG_SUCCESS, 'Curso creado exitosamente');
                    redirect('index.php?controller=curso&action=listar');
                } else {
                    setFlashMessage(MSG_ERROR, 'Error al crear el curso');
                }
            } else {
                setFlashMessage(MSG_ERROR, implode('<br>', $errors));
            }
        }
        
        require_once __DIR__ . '/../views/curso/crear.php';
    }

    public function editar() {
        
        $id = getParam('id');
        if (!$this->curso->obtenerPorId($id)) {
            setFlashMessage(MSG_ERROR, 'Curso no encontrado');
            redirect('index.php?controller=curso&action=listar');
        }
        
        if (isPost()) {
            $errors = validateCurso($_POST);
            
            if (empty($errors)) {
                $this->curso->id_curso = $id;
                $this->curso->cod_curs = $_POST['cod_curs'];
                $this->curso->nom_curs = $_POST['nom_curs'];
                $this->curso->credi_curs = $_POST['credi_curs'];
                $this->curso->hrs_pract_curs = $_POST['hrs_pract_curs'] ?: null;
                
                if ($this->curso->actualizar()) {
                    setFlashMessage(MSG_SUCCESS, 'Curso actualizado exitosamente');
                    redirect('index.php?controller=curso&action=listar');
                } else {
                    setFlashMessage(MSG_ERROR, 'Error al actualizar el curso');
                }
            } else {
                setFlashMessage(MSG_ERROR, implode('<br>', $errors));
            }
        }
        
        $controller = $this;
        require_once __DIR__ . '/../views/curso/editar.php';
    }

    public function eliminar() {
        
        $id = getParam('id');
        $this->curso->id_curso = $id;
        
        if ($this->curso->eliminar()) {
            setFlashMessage(MSG_SUCCESS, 'Curso eliminado exitosamente');
        } else {
            setFlashMessage(MSG_ERROR, 'Error al eliminar el curso');
        }
        
        redirect('index.php?controller=curso&action=listar');
    }
}
?>

