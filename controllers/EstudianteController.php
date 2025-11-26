<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../includes/validations.php';
require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../models/Programa.php';

class EstudianteController {
    private $db;
    private $estudiante;
    private $programa;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->estudiante = new Estudiante($this->db);
        $this->programa = new Programa($this->db);
    }

    public function listar() {
        $stmt = $this->estudiante->listar();
        require_once __DIR__ . '/../views/estudiante/listar.php';
    }

    public function crear() {
        
        $programas = $this->programa->listar();
        
        if (isPost()) {
            $errors = validateEstudiante($_POST);
            
            if (empty($errors)) {
                $this->estudiante->dni_est = $_POST['dni_est'];
                $this->estudiante->nom_est = $_POST['nom_est'];
                $this->estudiante->ape_est = $_POST['ape_est'];
                $this->estudiante->nac_est = $_POST['nac_est'] ?: null;
                $this->estudiante->direc_est = $_POST['direc_est'];
                $this->estudiante->email_est = $_POST['email_est'];
                $this->estudiante->telf_est = $_POST['telf_est'];
                $this->estudiante->fech_ingr_est = $_POST['fech_ingr_est'];
                $this->estudiante->id_prog = $_POST['id_prog'];
                
                if ($this->estudiante->crear()) {
                    setFlashMessage(MSG_SUCCESS, 'Estudiante creado exitosamente');
                    redirect('index.php?controller=estudiante&action=listar');
                } else {
                    setFlashMessage(MSG_ERROR, 'Error al crear el estudiante');
                }
            } else {
                setFlashMessage(MSG_ERROR, implode('<br>', $errors));
            }
        }
        
        require_once __DIR__ . '/../views/estudiante/crear.php';
    }

    public function editar() {
        
        $id = getParam('id');
        if (!$this->estudiante->obtenerPorId($id)) {
            setFlashMessage(MSG_ERROR, 'Estudiante no encontrado');
            redirect('index.php?controller=estudiante&action=listar');
        }
        
        $programas = $this->programa->listar();
        
        if (isPost()) {
            $errors = validateEstudiante($_POST);
            
            if (empty($errors)) {
                $this->estudiante->id_estudiante = $id;
                $this->estudiante->dni_est = $_POST['dni_est'];
                $this->estudiante->nom_est = $_POST['nom_est'];
                $this->estudiante->ape_est = $_POST['ape_est'];
                $this->estudiante->nac_est = $_POST['nac_est'] ?: null;
                $this->estudiante->direc_est = $_POST['direc_est'];
                $this->estudiante->email_est = $_POST['email_est'];
                $this->estudiante->telf_est = $_POST['telf_est'];
                $this->estudiante->fech_ingr_est = $_POST['fech_ingr_est'];
                $this->estudiante->id_prog = $_POST['id_prog'];
                
                if ($this->estudiante->actualizar()) {
                    setFlashMessage(MSG_SUCCESS, 'Estudiante actualizado exitosamente');
                    redirect('index.php?controller=estudiante&action=listar');
                } else {
                    setFlashMessage(MSG_ERROR, 'Error al actualizar el estudiante');
                }
            } else {
                setFlashMessage(MSG_ERROR, implode('<br>', $errors));
            }
        }
        
        $controller = $this;
        require_once __DIR__ . '/../views/estudiante/editar.php';
    }

    public function eliminar() {
        
        $id = getParam('id');
        $this->estudiante->id_estudiante = $id;
        
        if ($this->estudiante->eliminar()) {
            setFlashMessage(MSG_SUCCESS, 'Estudiante eliminado exitosamente');
        } else {
            setFlashMessage(MSG_ERROR, 'Error al eliminar el estudiante');
        }
        
        redirect('index.php?controller=estudiante&action=listar');
    }

    public function perfil() {
        
        $id = getParam('id');
        if (!$this->estudiante->obtenerPorId($id)) {
            setFlashMessage(MSG_ERROR, 'Estudiante no encontrado');
            redirect('index.php?controller=estudiante&action=listar');
        }
        
        $controller = $this;
        require_once __DIR__ . '/../views/estudiante/perfil.php';
    }
}
?>

