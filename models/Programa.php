<?php
require_once __DIR__ . '/../config/database.php';

class Programa {
    private $conn;
    private $table = 'programa';

    public $id_prog;
    public $id_sede;
    public $nomb_prog;
    public $durac_mes_prog;
    public $modalidad_prog;
    public $hor_tot_prog;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT p.*, s.nom_sed 
                  FROM " . $this->table . " p 
                  LEFT JOIN sede s ON p.id_sede = s.id_sede 
                  ORDER BY p.nomb_prog";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_prog = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_prog = $row['id_prog'];
            $this->id_sede = $row['id_sede'];
            $this->nomb_prog = $row['nomb_prog'];
            $this->durac_mes_prog = $row['durac_mes_prog'];
            $this->modalidad_prog = $row['modalidad_prog'];
            $this->hor_tot_prog = $row['hor_tot_prog'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET id_sede=:id_sede, nomb_prog=:nomb_prog, durac_mes_prog=:durac_mes_prog, 
                      modalidad_prog=:modalidad_prog, hor_tot_prog=:hor_tot_prog";
        
        $stmt = $this->conn->prepare($query);
        
        $this->id_sede = htmlspecialchars(strip_tags($this->id_sede));
        $this->nomb_prog = htmlspecialchars(strip_tags($this->nomb_prog));
        $this->durac_mes_prog = htmlspecialchars(strip_tags($this->durac_mes_prog));
        $this->modalidad_prog = htmlspecialchars(strip_tags($this->modalidad_prog));
        $this->hor_tot_prog = htmlspecialchars(strip_tags($this->hor_tot_prog));
        
        $stmt->bindParam(':id_sede', $this->id_sede);
        $stmt->bindParam(':nomb_prog', $this->nomb_prog);
        $stmt->bindParam(':durac_mes_prog', $this->durac_mes_prog);
        $stmt->bindParam(':modalidad_prog', $this->modalidad_prog);
        $stmt->bindParam(':hor_tot_prog', $this->hor_tot_prog);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET id_sede=:id_sede, nomb_prog=:nomb_prog, durac_mes_prog=:durac_mes_prog, 
                      modalidad_prog=:modalidad_prog, hor_tot_prog=:hor_tot_prog 
                  WHERE id_prog=:id_prog";
        
        $stmt = $this->conn->prepare($query);
        
        $this->id_sede = htmlspecialchars(strip_tags($this->id_sede));
        $this->nomb_prog = htmlspecialchars(strip_tags($this->nomb_prog));
        $this->durac_mes_prog = htmlspecialchars(strip_tags($this->durac_mes_prog));
        $this->modalidad_prog = htmlspecialchars(strip_tags($this->modalidad_prog));
        $this->hor_tot_prog = htmlspecialchars(strip_tags($this->hor_tot_prog));
        $this->id_prog = htmlspecialchars(strip_tags($this->id_prog));
        
        $stmt->bindParam(':id_sede', $this->id_sede);
        $stmt->bindParam(':nomb_prog', $this->nomb_prog);
        $stmt->bindParam(':durac_mes_prog', $this->durac_mes_prog);
        $stmt->bindParam(':modalidad_prog', $this->modalidad_prog);
        $stmt->bindParam(':hor_tot_prog', $this->hor_tot_prog);
        $stmt->bindParam(':id_prog', $this->id_prog);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_prog = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_prog);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

