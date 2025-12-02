<?php
class AdoptionModel {
    private $conn;
    private $table_name = "adopciones";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function createAdoption($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET id_mascota=:id_mascota, id_adoptante=:id_adoptante, 
                  motivo_adopcion=:motivo_adopcion,
                  compromiso_esterilizacion=:compromiso_esterilizacion,
                  compromiso_vacunacion=:compromiso_vacunacion,
                  compromiso_cuidado=:compromiso_cuidado";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id_mascota', $data['id_mascota']);
        $stmt->bindParam(':id_adoptante', $data['id_adoptante']);
        $stmt->bindParam(':motivo_adopcion', $data['motivo_adopcion']);
        $stmt->bindParam(':compromiso_esterilizacion', $data['compromiso_esterilizacion']);
        $stmt->bindParam(':compromiso_vacunacion', $data['compromiso_vacunacion']);
        $stmt->bindParam(':compromiso_cuidado', $data['compromiso_cuidado']);
        
        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getAdoptionById($id) {
        $query = "SELECT a.*, m.nombre as nombre_mascota, m.tipo, m.foto_principal,
                          u.nombre as nombre_adoptante, u.email, u.telefono
                  FROM " . $this->table_name . " a
                  JOIN mascotas m ON a.id_mascota = m.id_mascota
                  JOIN usuarios u ON a.id_adoptante = u.id_usuario
                  WHERE a.id_adopcion = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAdoptionsCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // --- AQUÍ ESTÁ EL CAMBIO PARA QUE DESAPAREZCAN LAS CANCELADAS ---
    public function getUserAdoptions($userId) {
        $query = "SELECT a.*, m.nombre as nombre_mascota, m.tipo, m.foto_principal
                  FROM " . $this->table_name . " a
                  JOIN mascotas m ON a.id_mascota = m.id_mascota
                  WHERE a.id_adoptante = :user_id 
                  AND a.estado != 'cancelada'  
                  ORDER BY a.fecha_adopcion DESC";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET estado = :status 
                  WHERE id_adopcion = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
}
?>