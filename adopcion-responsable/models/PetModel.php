<?php
class PetModel {
    private $conn;
    private $table_name = "mascotas";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAvailablePets() {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE estado = 'disponible' 
                  ORDER BY fecha_publicacion DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPetById($id) {
        $query = "SELECT m.*, u.nombre as publicador 
                  FROM " . $this->table_name . " m 
                  LEFT JOIN usuarios u ON m.id_usuario_publicador = u.id_usuario 
                  WHERE m.id_mascota = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createPet($data) {
        // CORRECCIÓN AQUÍ: Agregué 'foto_principal' a la consulta
        $query = "INSERT INTO " . $this->table_name . " 
                  SET nombre=:nombre, tipo=:tipo, sexo=:sexo, edad=:edad, 
                  esterilizado=:esterilizado, vacunado=:vacunado, 
                  descripcion=:descripcion, id_usuario_publicador=:user_id,
                  foto_principal=:foto_principal"; // <--- Nuevo campo
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->bindParam(':tipo', $data['tipo']);
        $stmt->bindParam(':sexo', $data['sexo']);
        $stmt->bindParam(':edad', $data['edad']);
        $stmt->bindParam(':esterilizado', $data['esterilizado']);
        $stmt->bindParam(':vacunado', $data['vacunado']);
        $stmt->bindParam(':descripcion', $data['descripcion']);
        $stmt->bindParam(':user_id', $data['user_id']);
        
        // CORRECCIÓN AQUÍ: Vincular la foto. Si no hay, usa 'default-pet.jpg'
        $foto = !empty($data['foto_principal']) ? $data['foto_principal'] : 'default-pet.jpg';
        $stmt->bindParam(':foto_principal', $foto);
        
        return $stmt->execute();
    }

    public function updatePetStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET estado = :estado 
                  WHERE id_mascota = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':estado', $status);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    public function getPetsCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
}
?>