<?php
require_once __DIR__ . '/../config/database.php';

class Profesor {
    private $conn;
    private $table = 'profesor';

    public $id_prof;
    public $dni_prof;
    public $nom_prof;
    public $apel_prof;
    public $nac_prof;
    public $telef_prof;
    public $direc_prof;
    public $email_prof;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY apel_prof, nom_prof";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_prof = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_prof = $row['id_prof'];
            $this->dni_prof = $row['dni_prof'];
            $this->nom_prof = $row['nom_prof'];
            $this->apel_prof = $row['apel_prof'];
            $this->nac_prof = $row['nac_prof'];
            $this->telef_prof = $row['telef_prof'];
            $this->direc_prof = $row['direc_prof'];
            $this->email_prof = $row['email_prof'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET dni_prof=:dni_prof, nom_prof=:nom_prof, apel_prof=:apel_prof, nac_prof=:nac_prof, 
                      telef_prof=:telef_prof, direc_prof=:direc_prof, email_prof=:email_prof";
        
        $stmt = $this->conn->prepare($query);
        
        $this->dni_prof = htmlspecialchars(strip_tags($this->dni_prof));
        $this->nom_prof = htmlspecialchars(strip_tags($this->nom_prof));
        $this->apel_prof = htmlspecialchars(strip_tags($this->apel_prof));
        $this->telef_prof = htmlspecialchars(strip_tags($this->telef_prof));
        $this->direc_prof = htmlspecialchars(strip_tags($this->direc_prof));
        $this->email_prof = htmlspecialchars(strip_tags($this->email_prof));
        
        $stmt->bindParam(':dni_prof', $this->dni_prof);
        $stmt->bindParam(':nom_prof', $this->nom_prof);
        $stmt->bindParam(':apel_prof', $this->apel_prof);
        $stmt->bindParam(':nac_prof', $this->nac_prof);
        $stmt->bindParam(':telef_prof', $this->telef_prof);
        $stmt->bindParam(':direc_prof', $this->direc_prof);
        $stmt->bindParam(':email_prof', $this->email_prof);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET dni_prof=:dni_prof, nom_prof=:nom_prof, apel_prof=:apel_prof, nac_prof=:nac_prof, 
                      telef_prof=:telef_prof, direc_prof=:direc_prof, email_prof=:email_prof 
                  WHERE id_prof=:id_prof";
        
        $stmt = $this->conn->prepare($query);
        
        $this->dni_prof = htmlspecialchars(strip_tags($this->dni_prof));
        $this->nom_prof = htmlspecialchars(strip_tags($this->nom_prof));
        $this->apel_prof = htmlspecialchars(strip_tags($this->apel_prof));
        $this->telef_prof = htmlspecialchars(strip_tags($this->telef_prof));
        $this->direc_prof = htmlspecialchars(strip_tags($this->direc_prof));
        $this->email_prof = htmlspecialchars(strip_tags($this->email_prof));
        $this->id_prof = htmlspecialchars(strip_tags($this->id_prof));
        
        $stmt->bindParam(':dni_prof', $this->dni_prof);
        $stmt->bindParam(':nom_prof', $this->nom_prof);
        $stmt->bindParam(':apel_prof', $this->apel_prof);
        $stmt->bindParam(':nac_prof', $this->nac_prof);
        $stmt->bindParam(':telef_prof', $this->telef_prof);
        $stmt->bindParam(':direc_prof', $this->direc_prof);
        $stmt->bindParam(':email_prof', $this->email_prof);
        $stmt->bindParam(':id_prof', $this->id_prof);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_prof = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_prof);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

