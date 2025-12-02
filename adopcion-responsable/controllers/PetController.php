<?php
class PetController {
    
    // Función para subir la foto de la mascota
    public function uploadPetPhoto($file) {
        // 1. Verificar si hay archivo y no hay errores
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return null; // Si falla, devolvemos null
        }

        // 2. Definir carpeta de destino
        // Sube dos niveles hasta llegar a la raíz y entra a uploads/pets
        $targetDir = __DIR__ . "/../uploads/pets/";
        
        // Crear carpeta si no existe
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // 3. Validar extensión
        $fileExtension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (!in_array($fileExtension, $allowedExtensions)) {
            return false; // Archivo no válido
        }

        // 4. Generar nombre único (ej: pet_65a4b3c2.jpg)
        $fileName = uniqid("pet_") . "." . $fileExtension;
        $targetFilePath = $targetDir . $fileName;

        // 5. Mover el archivo
        if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
            return $fileName; // Éxito: devolvemos el nombre
        }

        return null;
    }
}
?>