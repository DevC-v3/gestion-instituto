<?php
require_once __DIR__ . '/../config/database.php';

class ProfesorCurso {
    private $conn;
    private $table = 'profesor_curso';

    public $id_prof_curso;
    public $id_prof;
    public $id_curso;
    public $semes_prof_curs;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT pc.*, 
                         CONCAT(p.nom_prof, ' ', p.apel_prof) as profesor,
                         c.nom_curs as curso
                  FROM " . $this->table . " pc 
                  LEFT JOIN profesor p ON pc.id_prof = p.id_prof
                  LEFT JOIN curso c ON pc.id_curso = c.id_curso
                  ORDER BY pc.semes_prof_curs, p.apel_prof";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_prof_curso = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_prof_curso = $row['id_prof_curso'];
            $this->id_prof = $row['id_prof'];
            $this->id_curso = $row['id_curso'];
            $this->semes_prof_curs = $row['semes_prof_curs'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET id_prof=:id_prof, id_curso=:id_curso, semes_prof_curs=:semes_prof_curs";
        
        $stmt = $this->conn->prepare($query);
        
        $this->id_prof = htmlspecialchars(strip_tags($this->id_prof));
        $this->id_curso = htmlspecialchars(strip_tags($this->id_curso));
        $this->semes_prof_curs = htmlspecialchars(strip_tags($this->semes_prof_curs));
        
        $stmt->bindParam(':id_prof', $this->id_prof);
        $stmt->bindParam(':id_curso', $this->id_curso);
        $stmt->bindParam(':semes_prof_curs', $this->semes_prof_curs);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET id_prof=:id_prof, id_curso=:id_curso, semes_prof_curs=:semes_prof_curs 
                  WHERE id_prof_curso=:id_prof_curso";
        
        $stmt = $this->conn->prepare($query);
        
        $this->id_prof = htmlspecialchars(strip_tags($this->id_prof));
        $this->id_curso = htmlspecialchars(strip_tags($this->id_curso));
        $this->semes_prof_curs = htmlspecialchars(strip_tags($this->semes_prof_curs));
        $this->id_prof_curso = htmlspecialchars(strip_tags($this->id_prof_curso));
        
        $stmt->bindParam(':id_prof', $this->id_prof);
        $stmt->bindParam(':id_curso', $this->id_curso);
        $stmt->bindParam(':semes_prof_curs', $this->semes_prof_curs);
        $stmt->bindParam(':id_prof_curso', $this->id_prof_curso);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_prof_curso = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_prof_curso);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

