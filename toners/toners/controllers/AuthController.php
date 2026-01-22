<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    private $db;
    private $usuario;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->usuario = new Usuario($this->db);
    }

    public function login() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Proteção CSRF
            if(!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $_SESSION['error'] = 'Token de segurança inválido';
                return false;
            }

            // Sanitização de inputs
            $usuario = filter_var(trim($_POST['usuario']), FILTER_SANITIZE_STRING);
            $senha = $_POST['senha'];

            // Validação
            if(empty($usuario) || empty($senha)) {
                $_SESSION['error'] = 'Preencha todos os campos';
                return false;
            }

            // Tentativa de login
            if($this->usuario->login($usuario, $senha)) {
                // Regenerar ID da sessão para prevenir fixação
                session_regenerate_id(true);
                
                $_SESSION['user_id'] = $this->usuario->id;
                $_SESSION['user_nome'] = $this->usuario->nome;
                $_SESSION['user_tipo'] = $this->usuario->tipo;
                $_SESSION['logged_in'] = true;

                return true;
            } else {
                $_SESSION['error'] = 'Usuário ou senha incorretos';
                return false;
            }
        }
        return false;
    }

    public function logout() {
        session_unset();
        session_destroy();
    }

    public static function verificarAutenticacao() {
        if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header('Location: index.php');
            exit();
        }
    }

    public static function verificarAdmin() {
        self::verificarAutenticacao();
        if($_SESSION['user_tipo'] !== 'admin') {
            header('Location: views/usuario_dashboard.php');
            exit();
        }
    }
}
?>