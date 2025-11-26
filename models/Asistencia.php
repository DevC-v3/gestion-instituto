<?php
require_once __DIR__ . '/../config/database.php';

class Asistencia {
    private $conn;
    private $table = 'asistencia';

    public $id_asistencia;
    public $fech_asist;
    public $profesor_curso_id_prof_curso;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT a.*, pc.id_prof_curso, p.nom_prof, p.apel_prof, c.nom_curs 
                  FROM " . $this->table . " a 
                  LEFT JOIN profesor_curso pc ON a.profesor_curso_id_prof_curso = pc.id_prof_curso 
                  LEFT JOIN profesor p ON pc.id_prof = p.id_prof 
                  LEFT JOIN curso c ON pc.id_curso = c.id_curso 
                  ORDER BY a.fech_asist DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_asistencia = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_asistencia = $row['id_asistencia'];
            $this->fech_asist = $row['fech_asist'];
            $this->profesor_curso_id_prof_curso = $row['profesor_curso_id_prof_curso'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET fech_asist=:fech_asist, profesor_curso_id_prof_curso=:profesor_curso_id_prof_curso";
        
        $stmt = $this->conn->prepare($query);
        
        $this->profesor_curso_id_prof_curso = htmlspecialchars(strip_tags($this->profesor_curso_id_prof_curso));
        
        $stmt->bindParam(':fech_asist', $this->fech_asist);
        $stmt->bindParam(':profesor_curso_id_prof_curso', $this->profesor_curso_id_prof_curso);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_asistencia = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_asistencia);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

