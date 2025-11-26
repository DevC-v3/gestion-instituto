<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../models/Aula.php';
require_once __DIR__ . '/../models/Sede.php';

class AulaController {
    private $db;
    private $aula;
    private $sede;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->aula = new Aula($this->db);
        $this->sede = new Sede($this->db);
    }

    public function listar() {
        $stmt = $this->aula->listar();
        require_once __DIR__ . '/../views/aula/listar.php';
    }

    public function crear() {
        $sedes = $this->sede->listar();
        
        if (isPost()) {
            $this->aula->id_sede = $_POST['id_sede'];
            $this->aula->nomb_aul = $_POST['nomb_aul'];
            $this->aula->piso_aul = $_POST['piso_aul'];
            $this->aula->capaci_aul = $_POST['capaci_aul'];
            
            if ($this->aula->crear()) {
                setFlashMessage(MSG_SUCCESS, 'Aula creada exitosamente');
                redirect('index.php?controller=aula&action=listar');
            } else {
                setFlashMessage(MSG_ERROR, 'Error al crear el aula');
            }
        }
        
        require_once __DIR__ . '/../views/aula/crear.php';
    }

    public function editar() {
        $id = getParam('id');
        if (!$this->aula->obtenerPorId($id)) {
            setFlashMessage(MSG_ERROR, 'Aula no encontrada');
            redirect('index.php?controller=aula&action=listar');
        }
        
        $sedes = $this->sede->listar();
        
        if (isPost()) {
            $this->aula->id_aula = $id;
            $this->aula->id_sede = $_POST['id_sede'];
            $this->aula->nomb_aul = $_POST['nomb_aul'];
            $this->aula->piso_aul = $_POST['piso_aul'];
            $this->aula->capaci_aul = $_POST['capaci_aul'];
            
            if ($this->aula->actualizar()) {
                setFlashMessage(MSG_SUCCESS, 'Aula actualizada exitosamente');
                redirect('index.php?controller=aula&action=listar');
            } else {
                setFlashMessage(MSG_ERROR, 'Error al actualizar el aula');
            }
        }
        
        $controller = $this;
        require_once __DIR__ . '/../views/aula/editar.php';
    }

    public function eliminar() {
        $id = getParam('id');
        $this->aula->id_aula = $id;
        
        if ($this->aula->eliminar()) {
            setFlashMessage(MSG_SUCCESS, 'Aula eliminada exitosamente');
        } else {
            setFlashMessage(MSG_ERROR, 'Error al eliminar el aula');
        }
        
        redirect('index.php?controller=aula&action=listar');
    }
}
?>

