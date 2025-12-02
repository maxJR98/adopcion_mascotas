<?php
class TrackingController {
    
    // Función para procesar la subida de la imagen
    public function uploadTrackingPhoto($file) {
        // 1. Verificar si hay archivo y no hay errores
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        // 2. Definir carpeta de destino (crearla si no existe)
        // La ruta sube dos niveles (../../) hasta llegar a la raíz y entra a uploads/tracking
        $targetDir = __DIR__ . "/../uploads/tracking/";
        
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // 3. Validar extensión
        $fileExtension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (!in_array($fileExtension, $allowedExtensions)) {
            return false; // Archivo no válido
        }

        // 4. Generar nombre único para evitar duplicados
        $fileName = uniqid("track_") . "." . $fileExtension;
        $targetFilePath = $targetDir . $fileName;

        // 5. Mover el archivo de temporal a la carpeta final
        if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
            return $fileName; // Retorna el nombre para guardarlo en la BD
        }

        return null;
    }
}
?>