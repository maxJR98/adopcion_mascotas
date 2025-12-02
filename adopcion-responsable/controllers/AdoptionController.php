<?php
require_once __DIR__ . '/../models/AdoptionModel.php';
require_once __DIR__ . '/../models/PetModel.php';

class AdoptionController {
    private $adoptionModel;
    private $petModel;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->adoptionModel = new AdoptionModel($db);
        $this->petModel = new PetModel($db);
    }

    public function createAdoption($data, $userId) {
        try {
            // Verificar que la mascota esté disponible
            $mascota = $this->petModel->getPetById($data['pet_id']);
            if(!$mascota || $mascota['estado'] != 'disponible') {
                return ['success' => false, 'message' => 'La mascota no está disponible para adopción'];
            }

            // Crear la adopción
            $adoptionData = [
                'id_mascota' => $data['pet_id'],
                'id_adoptante' => $userId,
                'motivo_adopcion' => $data['motivo_adopcion'],
                'compromiso_esterilizacion' => isset($data['compromiso_esterilizacion']) ? 1 : 0,
                'compromiso_vacunacion' => isset($data['compromiso_vacunacion']) ? 1 : 0,
                'compromiso_cuidado' => isset($data['compromiso_cuidado']) ? 1 : 0
            ];

            $adoptionId = $this->adoptionModel->createAdoption($adoptionData);
            
            if($adoptionId) {
                // Actualizar estado de la mascota a EN PROCESO
                $this->petModel->updatePetStatus($data['pet_id'], 'en_proceso');
                
                return ['success' => true, 'adoption_id' => $adoptionId];
            } else {
                return ['success' => false, 'message' => 'Error al crear la adopción'];
            }

        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // --- NUEVA FUNCIÓN PARA CANCELAR ---
    public function cancelAdoption($adoptionId, $userId) {
        // 1. Obtener datos de la adopción
        $adopcion = $this->adoptionModel->getAdoptionById($adoptionId);
        
        // Verificar que exista y pertenezca al usuario
        if(!$adopcion || $adopcion['id_adoptante'] != $userId) {
            return false;
        }

        // 2. Cambiar estado de la adopción a CANCELADA
        if($this->adoptionModel->updateStatus($adoptionId, 'cancelada')) {
            // 3. LIBERAR A LA MASCOTA (Ponerla disponible otra vez)
            $this->petModel->updatePetStatus($adopcion['id_mascota'], 'disponible');
            return true;
        }
        
        return false;
    }

    public function generateContract($adoptionId) {
        $adopcion = $this->adoptionModel->getAdoptionById($adoptionId);
        if(!$adopcion) {
            return false;
        }
        // ... (resto del código del contrato igual que antes) ...
        return "Contrato HTML aquí..."; 
    }
}
?>