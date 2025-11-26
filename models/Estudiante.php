<?php
require_once __DIR__ . '/../config/database.php';

class Estudiante {
    private $conn;
    private $table = 'estudiante';

    public $id_estudiante;
    public $dni_est;
    public $nom_est;
    public $ape_est;
    public $nac_est;
    public $direc_est;
    public $email_est;
    public $telf_est;
    public $fech_ingr_est;
    public $id_prog;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT e.*, p.nomb_prog 
                  FROM " . $this->table . " e 
                  LEFT JOIN programa p ON e.id_prog = p.id_prog 
                  ORDER BY e.ape_est, e.nom_est";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_estudiante = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_estudiante = $row['id_estudiante'];
            $this->dni_est = $row['dni_est'];
            $this->nom_est = $row['nom_est'];
            $this->ape_est = $row['ape_est'];
            $this->nac_est = $row['nac_est'];
            $this->direc_est = $row['direc_est'];
            $this->email_est = $row['email_est'];
            $this->telf_est = $row['telf_est'];
            $this->fech_ingr_est = $row['fech_ingr_est'];
            $this->id_prog = $row['id_prog'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET dni_est=:dni_est, nom_est=:nom_est, ape_est=:ape_est, nac_est=:nac_est, 
                      direc_est=:direc_est, email_est=:email_est, telf_est=:telf_est, 
                      fech_ingr_est=:fech_ingr_est, id_prog=:id_prog";
        
        $stmt = $this->conn->prepare($query);
        
        $this->dni_est = htmlspecialchars(strip_tags($this->dni_est));
        $this->nom_est = htmlspecialchars(strip_tags($this->nom_est));
        $this->ape_est = htmlspecialchars(strip_tags($this->ape_est));
        $this->direc_est = htmlspecialchars(strip_tags($this->direc_est));
        $this->email_est = htmlspecialchars(strip_tags($this->email_est));
        $this->telf_est = htmlspecialchars(strip_tags($this->telf_est));
        $this->id_prog = htmlspecialchars(strip_tags($this->id_prog));
        
        $stmt->bindParam(':dni_est', $this->dni_est);
        $stmt->bindParam(':nom_est', $this->nom_est);
        $stmt->bindParam(':ape_est', $this->ape_est);
        $stmt->bindParam(':nac_est', $this->nac_est);
        $stmt->bindParam(':direc_est', $this->direc_est);
        $stmt->bindParam(':email_est', $this->email_est);
        $stmt->bindParam(':telf_est', $this->telf_est);
        $stmt->bindParam(':fech_ingr_est', $this->fech_ingr_est);
        $stmt->bindParam(':id_prog', $this->id_prog);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET dni_est=:dni_est, nom_est=:nom_est, ape_est=:ape_est, nac_est=:nac_est, 
                      direc_est=:direc_est, email_est=:email_est, telf_est=:telf_est, 
                      fech_ingr_est=:fech_ingr_est, id_prog=:id_prog 
                  WHERE id_estudiante=:id_estudiante";
        
        $stmt = $this->conn->prepare($query);
        
        $this->dni_est = htmlspecialchars(strip_tags($this->dni_est));
        $this->nom_est = htmlspecialchars(strip_tags($this->nom_est));
        $this->ape_est = htmlspecialchars(strip_tags($this->ape_est));
        $this->direc_est = htmlspecialchars(strip_tags($this->direc_est));
        $this->email_est = htmlspecialchars(strip_tags($this->email_est));
        $this->telf_est = htmlspecialchars(strip_tags($this->telf_est));
        $this->id_prog = htmlspecialchars(strip_tags($this->id_prog));
        $this->id_estudiante = htmlspecialchars(strip_tags($this->id_estudiante));
        
        $stmt->bindParam(':dni_est', $this->dni_est);
        $stmt->bindParam(':nom_est', $this->nom_est);
        $stmt->bindParam(':ape_est', $this->ape_est);
        $stmt->bindParam(':nac_est', $this->nac_est);
        $stmt->bindParam(':direc_est', $this->direc_est);
        $stmt->bindParam(':email_est', $this->email_est);
        $stmt->bindParam(':telf_est', $this->telf_est);
        $stmt->bindParam(':fech_ingr_est', $this->fech_ingr_est);
        $stmt->bindParam(':id_prog', $this->id_prog);
        $stmt->bindParam(':id_estudiante', $this->id_estudiante);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_estudiante = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_estudiante);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

