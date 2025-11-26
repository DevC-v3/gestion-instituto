<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../includes/validations.php';
require_once __DIR__ . '/../models/Profesor.php';

class ProfesorController {
    private $db;
    private $profesor;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->profesor = new Profesor($this->db);
    }

    public function listar() {
        $stmt = $this->profesor->listar();
        require_once __DIR__ . '/../views/profesor/listar.php';
    }

    public function crear() {
        
        if (isPost()) {
            $errors = validateProfesor($_POST);
            
            if (empty($errors)) {
                $this->profesor->dni_prof = $_POST['dni_prof'];
                $this->profesor->nom_prof = $_POST['nom_prof'];
                $this->profesor->apel_prof = $_POST['apel_prof'];
                $this->profesor->nac_prof = $_POST['nac_prof'] ?: null;
                $this->profesor->telef_prof = $_POST['telef_prof'];
                $this->profesor->direc_prof = $_POST['direc_prof'];
                $this->profesor->email_prof = $_POST['email_prof'];
                
                if ($this->profesor->crear()) {
                    setFlashMessage(MSG_SUCCESS, 'Profesor creado exitosamente');
                    redirect('index.php?controller=profesor&action=listar');
                } else {
                    setFlashMessage(MSG_ERROR, 'Error al crear el profesor');
                }
            } else {
                setFlashMessage(MSG_ERROR, implode('<br>', $errors));
            }
        }
        
        require_once __DIR__ . '/../views/profesor/crear.php';
    }

    public function editar() {
        
        $id = getParam('id');
        if (!$this->profesor->obtenerPorId($id)) {
            setFlashMessage(MSG_ERROR, 'Profesor no encontrado');
            redirect('index.php?controller=profesor&action=listar');
        }
        
        if (isPost()) {
            $errors = validateProfesor($_POST);
            
            if (empty($errors)) {
                $this->profesor->id_prof = $id;
                $this->profesor->dni_prof = $_POST['dni_prof'];
                $this->profesor->nom_prof = $_POST['nom_prof'];
                $this->profesor->apel_prof = $_POST['apel_prof'];
                $this->profesor->nac_prof = $_POST['nac_prof'] ?: null;
                $this->profesor->telef_prof = $_POST['telef_prof'];
                $this->profesor->direc_prof = $_POST['direc_prof'];
                $this->profesor->email_prof = $_POST['email_prof'];
                
                if ($this->profesor->actualizar()) {
                    setFlashMessage(MSG_SUCCESS, 'Profesor actualizado exitosamente');
                    redirect('index.php?controller=profesor&action=listar');
                } else {
                    setFlashMessage(MSG_ERROR, 'Error al actualizar el profesor');
                }
            } else {
                setFlashMessage(MSG_ERROR, implode('<br>', $errors));
            }
        }
        
        $controller = $this;
        require_once __DIR__ . '/../views/profesor/editar.php';
    }

    public function eliminar() {
        
        $id = getParam('id');
        $this->profesor->id_prof = $id;
        
        if ($this->profesor->eliminar()) {
            setFlashMessage(MSG_SUCCESS, 'Profesor eliminado exitosamente');
        } else {
            setFlashMessage(MSG_ERROR, 'Error al eliminar el profesor');
        }
        
        redirect('index.php?controller=profesor&action=listar');
    }
}
?>

