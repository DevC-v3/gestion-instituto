<?php
require_once __DIR__ . '/../config/database.php';

class Aula {
    private $conn;
    private $table = 'aula';

    public $id_aula;
    public $id_sede;
    public $nomb_aul;
    public $piso_aul;
    public $capaci_aul;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT a.*, s.nom_sed 
                  FROM " . $this->table . " a 
                  LEFT JOIN sede s ON a.id_sede = s.id_sede 
                  ORDER BY a.nomb_aul";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_aula = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_aula = $row['id_aula'];
            $this->id_sede = $row['id_sede'];
            $this->nomb_aul = $row['nomb_aul'];
            $this->piso_aul = $row['piso_aul'];
            $this->capaci_aul = $row['capaci_aul'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET id_sede=:id_sede, nomb_aul=:nomb_aul, piso_aul=:piso_aul, capaci_aul=:capaci_aul";
        
        $stmt = $this->conn->prepare($query);
        
        $this->id_sede = htmlspecialchars(strip_tags($this->id_sede));
        $this->nomb_aul = htmlspecialchars(strip_tags($this->nomb_aul));
        $this->piso_aul = htmlspecialchars(strip_tags($this->piso_aul));
        $this->capaci_aul = htmlspecialchars(strip_tags($this->capaci_aul));
        
        $stmt->bindParam(':id_sede', $this->id_sede);
        $stmt->bindParam(':nomb_aul', $this->nomb_aul);
        $stmt->bindParam(':piso_aul', $this->piso_aul);
        $stmt->bindParam(':capaci_aul', $this->capaci_aul);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET id_sede=:id_sede, nomb_aul=:nomb_aul, piso_aul=:piso_aul, capaci_aul=:capaci_aul 
                  WHERE id_aula=:id_aula";
        
        $stmt = $this->conn->prepare($query);
        
        $this->id_sede = htmlspecialchars(strip_tags($this->id_sede));
        $this->nomb_aul = htmlspecialchars(strip_tags($this->nomb_aul));
        $this->piso_aul = htmlspecialchars(strip_tags($this->piso_aul));
        $this->capaci_aul = htmlspecialchars(strip_tags($this->capaci_aul));
        $this->id_aula = htmlspecialchars(strip_tags($this->id_aula));
        
        $stmt->bindParam(':id_sede', $this->id_sede);
        $stmt->bindParam(':nomb_aul', $this->nomb_aul);
        $stmt->bindParam(':piso_aul', $this->piso_aul);
        $stmt->bindParam(':capaci_aul', $this->capaci_aul);
        $stmt->bindParam(':id_aula', $this->id_aula);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_aula = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_aula);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

