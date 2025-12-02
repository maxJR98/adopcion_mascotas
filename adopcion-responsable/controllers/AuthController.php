<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->userModel = new UserModel($db);
    }

    public function login() {
        if($_POST) {
            $email = $_POST['email'];
            $password = $_POST['password'];
            
            $user = $this->userModel->login($email, $password);
            
            if($user) {
                $_SESSION['user_id'] = $user['id_usuario'];
                $_SESSION['user_name'] = $user['nombre'];
                $_SESSION['user_type'] = $user['tipo'];
                $_SESSION['user_email'] = $user['email'];
                
                header("Location: ../pets/list.php");
                exit;
            } else {
                return "Credenciales incorrectas";
            }
        }
        return null;
    }

    public function register() {
        if($_POST) {
            $nombre = trim($_POST['nombre']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $telefono = trim($_POST['telefono'] ?? '');
            $direccion = trim($_POST['direccion'] ?? '');
            
            // Validaciones básicas
            if(empty($nombre) || empty($email) || empty($password)) {
                return "Todos los campos obligatorios deben ser llenados";
            }
            
            if(strlen($password) < 6) {
                return "La contraseña debe tener al menos 6 caracteres";
            }
            
            if($this->userModel->register($nombre, $email, $password, $telefono, $direccion)) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                return "Error al registrar usuario. El email ya existe.";
            }
        }
        return null;
    }

    public function logout() {
        session_destroy();
        header("Location: ../../index.php");
        exit;
    }
}
?>