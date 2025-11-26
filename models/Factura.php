<?php
require_once __DIR__ . '/../config/database.php';

class Factura {
    private $conn;
    private $table = 'factura';

    public $id_factura;
    public $id_matricula;
    public $fech_emis_fact;
    public $mont_fact;
    public $val_fact;
    public $estado_fact;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT f.*, m.id_matricula, e.nom_est, e.ape_est 
                  FROM " . $this->table . " f 
                  LEFT JOIN matricula m ON f.id_matricula = m.id_matricula 
                  LEFT JOIN estudiante e ON m.id_estudiante = e.id_estudiante 
                  ORDER BY f.fech_emis_fact DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_factura = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_factura = $row['id_factura'];
            $this->id_matricula = $row['id_matricula'];
            $this->fech_emis_fact = $row['fech_emis_fact'];
            $this->mont_fact = $row['mont_fact'];
            $this->val_fact = $row['val_fact'];
            $this->estado_fact = $row['estado_fact'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET id_factura=:id_factura, id_matricula=:id_matricula, fech_emis_fact=:fech_emis_fact, 
                      mont_fact=:mont_fact, val_fact=:val_fact, estado_fact=:estado_fact";
        
        $stmt = $this->conn->prepare($query);
        
        $this->id_factura = htmlspecialchars(strip_tags($this->id_factura));
        $this->id_matricula = htmlspecialchars(strip_tags($this->id_matricula));
        $this->mont_fact = htmlspecialchars(strip_tags($this->mont_fact));
        $this->val_fact = htmlspecialchars(strip_tags($this->val_fact));
        $this->estado_fact = htmlspecialchars(strip_tags($this->estado_fact));
        
        $stmt->bindParam(':id_factura', $this->id_factura);
        $stmt->bindParam(':id_matricula', $this->id_matricula);
        $stmt->bindParam(':fech_emis_fact', $this->fech_emis_fact);
        $stmt->bindParam(':mont_fact', $this->mont_fact);
        $stmt->bindParam(':val_fact', $this->val_fact);
        $stmt->bindParam(':estado_fact', $this->estado_fact);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET id_matricula=:id_matricula, fech_emis_fact=:fech_emis_fact, 
                      mont_fact=:mont_fact, val_fact=:val_fact, estado_fact=:estado_fact 
                  WHERE id_factura=:id_factura";
        
        $stmt = $this->conn->prepare($query);
        
        $this->id_matricula = htmlspecialchars(strip_tags($this->id_matricula));
        $this->mont_fact = htmlspecialchars(strip_tags($this->mont_fact));
        $this->val_fact = htmlspecialchars(strip_tags($this->val_fact));
        $this->estado_fact = htmlspecialchars(strip_tags($this->estado_fact));
        $this->id_factura = htmlspecialchars(strip_tags($this->id_factura));
        
        $stmt->bindParam(':id_matricula', $this->id_matricula);
        $stmt->bindParam(':fech_emis_fact', $this->fech_emis_fact);
        $stmt->bindParam(':mont_fact', $this->mont_fact);
        $stmt->bindParam(':val_fact', $this->val_fact);
        $stmt->bindParam(':estado_fact', $this->estado_fact);
        $stmt->bindParam(':id_factura', $this->id_factura);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_factura = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_factura);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

