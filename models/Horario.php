<?php
require_once __DIR__ . '/../config/database.php';

class Horario {
    private $conn;
    private $table = 'horario';

    public $id_horario;
    public $dia_sem_hor;
    public $hra_ini_hor;
    public $hra_fin_hor;
    public $id_aula;
    public $profesor_curso_id_prof_curso;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT h.*, a.nomb_aul, 
                         CONCAT(p.nom_prof, ' ', p.apel_prof) as profesor,
                         c.nom_curs as curso
                  FROM " . $this->table . " h 
                  LEFT JOIN aula a ON h.id_aula = a.id_aula
                  LEFT JOIN profesor_curso pc ON h.profesor_curso_id_prof_curso = pc.id_prof_curso
                  LEFT JOIN profesor p ON pc.id_prof = p.id_prof
                  LEFT JOIN curso c ON pc.id_curso = c.id_curso
                  ORDER BY h.dia_sem_hor, h.hra_ini_hor";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_horario = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_horario = $row['id_horario'];
            $this->dia_sem_hor = $row['dia_sem_hor'];
            $this->hra_ini_hor = $row['hra_ini_hor'];
            $this->hra_fin_hor = $row['hra_fin_hor'];
            $this->id_aula = $row['id_aula'];
            $this->profesor_curso_id_prof_curso = $row['profesor_curso_id_prof_curso'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET dia_sem_hor=:dia_sem_hor, hra_ini_hor=:hra_ini_hor, hra_fin_hor=:hra_fin_hor, 
                      id_aula=:id_aula, profesor_curso_id_prof_curso=:profesor_curso_id_prof_curso";
        
        $stmt = $this->conn->prepare($query);
        
        $this->dia_sem_hor = htmlspecialchars(strip_tags($this->dia_sem_hor));
        $this->hra_ini_hor = htmlspecialchars(strip_tags($this->hra_ini_hor));
        $this->hra_fin_hor = htmlspecialchars(strip_tags($this->hra_fin_hor));
        $this->id_aula = htmlspecialchars(strip_tags($this->id_aula));
        $this->profesor_curso_id_prof_curso = htmlspecialchars(strip_tags($this->profesor_curso_id_prof_curso));
        
        $stmt->bindParam(':dia_sem_hor', $this->dia_sem_hor);
        $stmt->bindParam(':hra_ini_hor', $this->hra_ini_hor);
        $stmt->bindParam(':hra_fin_hor', $this->hra_fin_hor);
        $stmt->bindParam(':id_aula', $this->id_aula);
        $stmt->bindParam(':profesor_curso_id_prof_curso', $this->profesor_curso_id_prof_curso);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET dia_sem_hor=:dia_sem_hor, hra_ini_hor=:hra_ini_hor, hra_fin_hor=:hra_fin_hor, 
                      id_aula=:id_aula, profesor_curso_id_prof_curso=:profesor_curso_id_prof_curso 
                  WHERE id_horario=:id_horario";
        
        $stmt = $this->conn->prepare($query);
        
        $this->dia_sem_hor = htmlspecialchars(strip_tags($this->dia_sem_hor));
        $this->hra_ini_hor = htmlspecialchars(strip_tags($this->hra_ini_hor));
        $this->hra_fin_hor = htmlspecialchars(strip_tags($this->hra_fin_hor));
        $this->id_aula = htmlspecialchars(strip_tags($this->id_aula));
        $this->profesor_curso_id_prof_curso = htmlspecialchars(strip_tags($this->profesor_curso_id_prof_curso));
        $this->id_horario = htmlspecialchars(strip_tags($this->id_horario));
        
        $stmt->bindParam(':dia_sem_hor', $this->dia_sem_hor);
        $stmt->bindParam(':hra_ini_hor', $this->hra_ini_hor);
        $stmt->bindParam(':hra_fin_hor', $this->hra_fin_hor);
        $stmt->bindParam(':id_aula', $this->id_aula);
        $stmt->bindParam(':profesor_curso_id_prof_curso', $this->profesor_curso_id_prof_curso);
        $stmt->bindParam(':id_horario', $this->id_horario);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_horario = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_horario);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

