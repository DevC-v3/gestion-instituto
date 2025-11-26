<?php
require_once __DIR__ . '/../config/database.php';

class Matricula {
    private $conn;
    private $table = 'matricula';

    public $id_matricula;
    public $id_curso;
    public $id_estudiante;
    public $fech_matr;
    public $obser_matr;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT m.*, e.nom_est, e.ape_est, c.nom_curs 
                  FROM " . $this->table . " m 
                  LEFT JOIN estudiante e ON m.id_estudiante = e.id_estudiante 
                  LEFT JOIN curso c ON m.id_curso = c.id_curso 
                  ORDER BY m.fech_matr DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_matricula = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_matricula = $row['id_matricula'];
            $this->id_curso = $row['id_curso'];
            $this->id_estudiante = $row['id_estudiante'];
            $this->fech_matr = $row['fech_matr'];
            $this->obser_matr = $row['obser_matr'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET id_curso=:id_curso, id_estudiante=:id_estudiante, fech_matr=:fech_matr, obser_matr=:obser_matr";
        
        $stmt = $this->conn->prepare($query);
        
        $this->id_curso = htmlspecialchars(strip_tags($this->id_curso));
        $this->id_estudiante = htmlspecialchars(strip_tags($this->id_estudiante));
        $this->obser_matr = htmlspecialchars(strip_tags($this->obser_matr));
        
        $stmt->bindParam(':id_curso', $this->id_curso);
        $stmt->bindParam(':id_estudiante', $this->id_estudiante);
        $stmt->bindParam(':fech_matr', $this->fech_matr);
        $stmt->bindParam(':obser_matr', $this->obser_matr);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET id_curso=:id_curso, id_estudiante=:id_estudiante, fech_matr=:fech_matr, obser_matr=:obser_matr 
                  WHERE id_matricula=:id_matricula";
        
        $stmt = $this->conn->prepare($query);
        
        $this->id_curso = htmlspecialchars(strip_tags($this->id_curso));
        $this->id_estudiante = htmlspecialchars(strip_tags($this->id_estudiante));
        $this->obser_matr = htmlspecialchars(strip_tags($this->obser_matr));
        $this->id_matricula = htmlspecialchars(strip_tags($this->id_matricula));
        
        $stmt->bindParam(':id_curso', $this->id_curso);
        $stmt->bindParam(':id_estudiante', $this->id_estudiante);
        $stmt->bindParam(':fech_matr', $this->fech_matr);
        $stmt->bindParam(':obser_matr', $this->obser_matr);
        $stmt->bindParam(':id_matricula', $this->id_matricula);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_matricula = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_matricula);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

