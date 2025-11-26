<?php
require_once __DIR__ . '/../config/database.php';

class Nota {
    private $conn;
    private $table = 'notas';

    public $id_notas;
    public $id_estudiante;
    public $id_curso;
    public $tipo_not;
    public $calif_not;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT n.*, e.nom_est, e.ape_est, c.nom_curs 
                  FROM " . $this->table . " n 
                  LEFT JOIN estudiante e ON n.id_estudiante = e.id_estudiante 
                  LEFT JOIN curso c ON n.id_curso = c.id_curso 
                  ORDER BY n.id_notas DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_notas = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_notas = $row['id_notas'];
            $this->id_estudiante = $row['id_estudiante'];
            $this->id_curso = $row['id_curso'];
            $this->tipo_not = $row['tipo_not'];
            $this->calif_not = $row['calif_not'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET id_estudiante=:id_estudiante, id_curso=:id_curso, tipo_not=:tipo_not, calif_not=:calif_not";
        
        $stmt = $this->conn->prepare($query);
        
        $this->id_estudiante = htmlspecialchars(strip_tags($this->id_estudiante));
        $this->id_curso = htmlspecialchars(strip_tags($this->id_curso));
        $this->tipo_not = htmlspecialchars(strip_tags($this->tipo_not));
        $this->calif_not = htmlspecialchars(strip_tags($this->calif_not));
        
        $stmt->bindParam(':id_estudiante', $this->id_estudiante);
        $stmt->bindParam(':id_curso', $this->id_curso);
        $stmt->bindParam(':tipo_not', $this->tipo_not);
        $stmt->bindParam(':calif_not', $this->calif_not);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET id_estudiante=:id_estudiante, id_curso=:id_curso, tipo_not=:tipo_not, calif_not=:calif_not 
                  WHERE id_notas=:id_notas";
        
        $stmt = $this->conn->prepare($query);
        
        $this->id_estudiante = htmlspecialchars(strip_tags($this->id_estudiante));
        $this->id_curso = htmlspecialchars(strip_tags($this->id_curso));
        $this->tipo_not = htmlspecialchars(strip_tags($this->tipo_not));
        $this->calif_not = htmlspecialchars(strip_tags($this->calif_not));
        $this->id_notas = htmlspecialchars(strip_tags($this->id_notas));
        
        $stmt->bindParam(':id_estudiante', $this->id_estudiante);
        $stmt->bindParam(':id_curso', $this->id_curso);
        $stmt->bindParam(':tipo_not', $this->tipo_not);
        $stmt->bindParam(':calif_not', $this->calif_not);
        $stmt->bindParam(':id_notas', $this->id_notas);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_notas = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_notas);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

