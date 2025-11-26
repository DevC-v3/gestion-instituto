<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../models/Programa.php';
require_once __DIR__ . '/../models/Sede.php';

class ProgramaController {
    private $db;
    private $programa;
    private $sede;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->programa = new Programa($this->db);
        $this->sede = new Sede($this->db);
    }

    public function listar() {
        $stmt = $this->programa->listar();
        require_once __DIR__ . '/../views/programa/listar.php';
    }

    public function crear() {
        
        $sedes = $this->sede->listar();
        
        if (isPost()) {
            $this->programa->id_sede = $_POST['id_sede'];
            $this->programa->nomb_prog = $_POST['nomb_prog'];
            $this->programa->durac_mes_prog = $_POST['durac_mes_prog'];
            $this->programa->modalidad_prog = $_POST['modalidad_prog'];
            $this->programa->hor_tot_prog = $_POST['hor_tot_prog'];
            
            if ($this->programa->crear()) {
                setFlashMessage(MSG_SUCCESS, 'Programa creado exitosamente');
                redirect('index.php?controller=programa&action=listar');
            } else {
                setFlashMessage(MSG_ERROR, 'Error al crear el programa');
            }
        }
        
        require_once __DIR__ . '/../views/programa/crear.php';
    }

    public function editar() {
        
        $id = getParam('id');
        if (!$this->programa->obtenerPorId($id)) {
            setFlashMessage(MSG_ERROR, 'Programa no encontrado');
            redirect('index.php?controller=programa&action=listar');
        }
        
        $sedes = $this->sede->listar();
        
        if (isPost()) {
            $this->programa->id_prog = $id;
            $this->programa->id_sede = $_POST['id_sede'];
            $this->programa->nomb_prog = $_POST['nomb_prog'];
            $this->programa->durac_mes_prog = $_POST['durac_mes_prog'];
            $this->programa->modalidad_prog = $_POST['modalidad_prog'];
            $this->programa->hor_tot_prog = $_POST['hor_tot_prog'];
            
            if ($this->programa->actualizar()) {
                setFlashMessage(MSG_SUCCESS, 'Programa actualizado exitosamente');
                redirect('index.php?controller=programa&action=listar');
            } else {
                setFlashMessage(MSG_ERROR, 'Error al actualizar el programa');
            }
        }
        
        $controller = $this;
        require_once __DIR__ . '/../views/programa/editar.php';
    }

    public function eliminar() {
        
        $id = getParam('id');
        $this->programa->id_prog = $id;
        
        if ($this->programa->eliminar()) {
            setFlashMessage(MSG_SUCCESS, 'Programa eliminado exitosamente');
        } else {
            setFlashMessage(MSG_ERROR, 'Error al eliminar el programa');
        }
        
        redirect('index.php?controller=programa&action=listar');
    }
}
?>

