<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/messages.php';
require_once __DIR__ . '/../includes/validations.php';
require_once __DIR__ . '/../models/Factura.php';
require_once __DIR__ . '/../models/Matricula.php';

class FacturaController {
    private $db;
    private $factura;
    private $matricula;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->factura = new Factura($this->db);
        $this->matricula = new Matricula($this->db);
    }

    public function listar() {
        $stmt = $this->factura->listar();
        require_once __DIR__ . '/../views/factura/listar.php';
    }

    public function generar() {
        
        $matriculas = $this->matricula->listar();
        
        if (isPost()) {
            $errors = validateFactura($_POST);
            
            if (empty($errors)) {
                $this->factura->id_factura = generateCode('FAC-', 10);
                $this->factura->id_matricula = $_POST['id_matricula'];
                $this->factura->fech_emis_fact = $_POST['fech_emis_fact'];
                $this->factura->mont_fact = $_POST['mont_fact'];
                $this->factura->val_fact = $_POST['val_fact'];
                $this->factura->estado_fact = $_POST['estado_fact'];
                
                if ($this->factura->crear()) {
                    setFlashMessage(MSG_SUCCESS, 'Factura generada exitosamente');
                    redirect('index.php?controller=factura&action=listar');
                } else {
                    setFlashMessage(MSG_ERROR, 'Error al generar la factura');
                }
            } else {
                setFlashMessage(MSG_ERROR, implode('<br>', $errors));
            }
        }
        
        require_once __DIR__ . '/../views/factura/generar.php';
    }

    public function detalle() {
        
        $id = getParam('id');
        if (!$this->factura->obtenerPorId($id)) {
            setFlashMessage(MSG_ERROR, 'Factura no encontrada');
            redirect('index.php?controller=factura&action=listar');
        }
        
        $controller = $this;
        require_once __DIR__ . '/../views/factura/detalle.php';
    }
}
?>

