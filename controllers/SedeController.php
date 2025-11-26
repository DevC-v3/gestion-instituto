<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../includes/validations.php';
require_once __DIR__ . '/../models/Sede.php';

class SedeController {
    private $db;
    private $sede;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->sede = new Sede($this->db);
    }

    public function listar() {
        $stmt = $this->sede->listar();
        require_once __DIR__ . '/../views/sede/listar.php';
    }

    public function crear() {
        
        if (isPost()) {
            $errors = validateSede($_POST);
            
            if (empty($errors)) {
                $this->sede->nom_sed = $_POST['nom_sed'];
                $this->sede->jef_sed = $_POST['jef_sed'];
                $this->sede->email_sed = $_POST['email_sed'];
                $this->sede->telf_sed = $_POST['telf_sed'];
                
                if ($this->sede->crear()) {
                    setFlashMessage(MSG_SUCCESS, 'Sede creada exitosamente');
                    redirect('index.php?controller=sede&action=listar');
                } else {
                    setFlashMessage(MSG_ERROR, 'Error al crear la sede');
                }
            } else {
                setFlashMessage(MSG_ERROR, implode('<br>', $errors));
            }
        }
        
        require_once __DIR__ . '/../views/sede/crear.php';
    }

    public function editar() {
        
        $id = getParam('id');
        if (!$this->sede->obtenerPorId($id)) {
            setFlashMessage(MSG_ERROR, 'Sede no encontrada');
            redirect('index.php?controller=sede&action=listar');
        }
        
        if (isPost()) {
            $errors = validateSede($_POST);
            
            if (empty($errors)) {
                $this->sede->id_sede = $id;
                $this->sede->nom_sed = $_POST['nom_sed'];
                $this->sede->jef_sed = $_POST['jef_sed'];
                $this->sede->email_sed = $_POST['email_sed'];
                $this->sede->telf_sed = $_POST['telf_sed'];
                
                if ($this->sede->actualizar()) {
                    setFlashMessage(MSG_SUCCESS, 'Sede actualizada exitosamente');
                    redirect('index.php?controller=sede&action=listar');
                } else {
                    setFlashMessage(MSG_ERROR, 'Error al actualizar la sede');
                }
            } else {
                setFlashMessage(MSG_ERROR, implode('<br>', $errors));
            }
        }
        
        $controller = $this;
        require_once __DIR__ . '/../views/sede/editar.php';
    }

    public function eliminar() {
        
        $id = getParam('id');
        $this->sede->id_sede = $id;
        
        if ($this->sede->eliminar()) {
            setFlashMessage(MSG_SUCCESS, 'Sede eliminada exitosamente');
        } else {
            setFlashMessage(MSG_ERROR, 'Error al eliminar la sede');
        }
        
        redirect('index.php?controller=sede&action=listar');
    }
}
?>

