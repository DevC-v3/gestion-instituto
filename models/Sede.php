<?php
require_once __DIR__ . '/../config/database.php';

class Sede {
    private $conn;
    private $table = 'sede';

    public $id_sede;
    public $nom_sed;
    public $jef_sed;
    public $email_sed;
    public $telf_sed;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY nom_sed";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_sede = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->id_sede = $row['id_sede'];
            $this->nom_sed = $row['nom_sed'];
            $this->jef_sed = $row['jef_sed'];
            $this->email_sed = $row['email_sed'];
            $this->telf_sed = $row['telf_sed'];
            return true;
        }
        return false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  SET nom_sed=:nom_sed, jef_sed=:jef_sed, email_sed=:email_sed, telf_sed=:telf_sed";
        
        $stmt = $this->conn->prepare($query);
        
        $this->nom_sed = htmlspecialchars(strip_tags($this->nom_sed));
        $this->jef_sed = htmlspecialchars(strip_tags($this->jef_sed));
        $this->email_sed = htmlspecialchars(strip_tags($this->email_sed));
        $this->telf_sed = htmlspecialchars(strip_tags($this->telf_sed));
        
        $stmt->bindParam(':nom_sed', $this->nom_sed);
        $stmt->bindParam(':jef_sed', $this->jef_sed);
        $stmt->bindParam(':email_sed', $this->email_sed);
        $stmt->bindParam(':telf_sed', $this->telf_sed);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET nom_sed=:nom_sed, jef_sed=:jef_sed, email_sed=:email_sed, telf_sed=:telf_sed 
                  WHERE id_sede=:id_sede";
        
        $stmt = $this->conn->prepare($query);
        
        $this->nom_sed = htmlspecialchars(strip_tags($this->nom_sed));
        $this->jef_sed = htmlspecialchars(strip_tags($this->jef_sed));
        $this->email_sed = htmlspecialchars(strip_tags($this->email_sed));
        $this->telf_sed = htmlspecialchars(strip_tags($this->telf_sed));
        $this->id_sede = htmlspecialchars(strip_tags($this->id_sede));
        
        $stmt->bindParam(':nom_sed', $this->nom_sed);
        $stmt->bindParam(':jef_sed', $this->jef_sed);
        $stmt->bindParam(':email_sed', $this->email_sed);
        $stmt->bindParam(':telf_sed', $this->telf_sed);
        $stmt->bindParam(':id_sede', $this->id_sede);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id_sede = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_sede);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

