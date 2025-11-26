<?php
require_once __DIR__ . '/../config/database.php';

class Curso {
    private $conn;
    private $table = 'curso';

    public $id_curso;
    public $cod_curs;
    public $nom_curs;
    public $credi_curs;
    public $hrs_pract_curs;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY nom_curs";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_curso = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_curso = $row['id_curso'];
            $this->cod_curs = $row['cod_curs'];
            $this->nom_curs = $row['nom_curs'];
            $this->credi_curs = $row['credi_curs'];
            $this->hrs_pract_curs = $row['hrs_pract_curs'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET cod_curs=:cod_curs, nom_curs=:nom_curs, credi_curs=:credi_curs, hrs_pract_curs=:hrs_pract_curs";
        
        $stmt = $this->conn->prepare($query);
        
        $this->cod_curs = htmlspecialchars(strip_tags($this->cod_curs));
        $this->nom_curs = htmlspecialchars(strip_tags($this->nom_curs));
        $this->credi_curs = htmlspecialchars(strip_tags($this->credi_curs));
        $this->hrs_pract_curs = htmlspecialchars(strip_tags($this->hrs_pract_curs));
        
        $stmt->bindParam(':cod_curs', $this->cod_curs);
        $stmt->bindParam(':nom_curs', $this->nom_curs);
        $stmt->bindParam(':credi_curs', $this->credi_curs);
        $stmt->bindParam(':hrs_pract_curs', $this->hrs_pract_curs);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET cod_curs=:cod_curs, nom_curs=:nom_curs, credi_curs=:credi_curs, hrs_pract_curs=:hrs_pract_curs 
                  WHERE id_curso=:id_curso";
        
        $stmt = $this->conn->prepare($query);
        
        $this->cod_curs = htmlspecialchars(strip_tags($this->cod_curs));
        $this->nom_curs = htmlspecialchars(strip_tags($this->nom_curs));
        $this->credi_curs = htmlspecialchars(strip_tags($this->credi_curs));
        $this->hrs_pract_curs = htmlspecialchars(strip_tags($this->hrs_pract_curs));
        $this->id_curso = htmlspecialchars(strip_tags($this->id_curso));
        
        $stmt->bindParam(':cod_curs', $this->cod_curs);
        $stmt->bindParam(':nom_curs', $this->nom_curs);
        $stmt->bindParam(':credi_curs', $this->credi_curs);
        $stmt->bindParam(':hrs_pract_curs', $this->hrs_pract_curs);
        $stmt->bindParam(':id_curso', $this->id_curso);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_curso = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_curso);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

