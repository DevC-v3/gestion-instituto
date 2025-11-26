<?php
require_once __DIR__ . '/../config/database.php';

class Beca {
    private $conn;
    private $table = 'beca';

    public $id_beca;
    public $nom_bec;
    public $tipo_bec;
    public $mont_max_bec;
    public $reqs;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY nom_bec";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_beca = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_beca = $row['id_beca'];
            $this->nom_bec = $row['nom_bec'];
            $this->tipo_bec = $row['tipo_bec'];
            $this->mont_max_bec = $row['mont_max_bec'];
            $this->reqs = $row['reqs'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET nom_bec=:nom_bec, tipo_bec=:tipo_bec, mont_max_bec=:mont_max_bec, reqs=:reqs";
        
        $stmt = $this->conn->prepare($query);
        
        $this->nom_bec = htmlspecialchars(strip_tags($this->nom_bec));
        $this->tipo_bec = htmlspecialchars(strip_tags($this->tipo_bec));
        $this->mont_max_bec = htmlspecialchars(strip_tags($this->mont_max_bec));
        $this->reqs = htmlspecialchars(strip_tags($this->reqs));
        
        $stmt->bindParam(':nom_bec', $this->nom_bec);
        $stmt->bindParam(':tipo_bec', $this->tipo_bec);
        $stmt->bindParam(':mont_max_bec', $this->mont_max_bec);
        $stmt->bindParam(':reqs', $this->reqs);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET nom_bec=:nom_bec, tipo_bec=:tipo_bec, mont_max_bec=:mont_max_bec, reqs=:reqs 
                  WHERE id_beca=:id_beca";
        
        $stmt = $this->conn->prepare($query);
        
        $this->nom_bec = htmlspecialchars(strip_tags($this->nom_bec));
        $this->tipo_bec = htmlspecialchars(strip_tags($this->tipo_bec));
        $this->mont_max_bec = htmlspecialchars(strip_tags($this->mont_max_bec));
        $this->reqs = htmlspecialchars(strip_tags($this->reqs));
        $this->id_beca = htmlspecialchars(strip_tags($this->id_beca));
        
        $stmt->bindParam(':nom_bec', $this->nom_bec);
        $stmt->bindParam(':tipo_bec', $this->tipo_bec);
        $stmt->bindParam(':mont_max_bec', $this->mont_max_bec);
        $stmt->bindParam(':reqs', $this->reqs);
        $stmt->bindParam(':id_beca', $this->id_beca);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_beca = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_beca);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

