<?php
class TrackingModel {
    private $conn;
    private $table_name = "seguimiento";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getTrackingByAdoption($adoptionId) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE id_adopcion = :adoption_id 
                  ORDER BY fecha_seguimiento DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':adoption_id', $adoptionId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createTracking($data) {
        // CORRECCIÓN AQUÍ: Agregué 'foto_actualizada' a la consulta
        $query = "INSERT INTO " . $this->table_name . " 
                  SET id_adopcion=:id_adopcion, 
                      observaciones=:observaciones,
                      estado_salud=:estado_salud, 
                      tipo_seguimiento=:tipo_seguimiento,
                      foto_actualizada=:foto_actualizada"; 
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id_adopcion', $data['id_adopcion']);
        $stmt->bindParam(':observaciones', $data['observaciones']);
        $stmt->bindParam(':estado_salud', $data['estado_salud']);
        $stmt->bindParam(':tipo_seguimiento', $data['tipo_seguimiento']);
        
        // CORRECCIÓN AQUÍ: Vincular el parámetro de la foto
        // Si no hay foto, guardamos NULL
        $foto = !empty($data['foto_actualizada']) ? $data['foto_actualizada'] : null;
        $stmt->bindParam(':foto_actualizada', $foto);
        
        return $stmt->execute();
    }
}
?>