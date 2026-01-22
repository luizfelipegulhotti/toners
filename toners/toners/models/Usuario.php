<?php
class Usuario {
    private $conn;
    private $table_name = "usuarios";

    public $id;
    public $nome;
    public $usuario;
    public $senha;
    public $tipo;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($usuario, $senha) {
        $query = "SELECT id, nome, usuario, senha, tipo FROM " . $this->table_name . " WHERE usuario = :usuario LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
        
        try {
            $stmt->execute();
            
            if($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Verificar senha
                if($senha === $row['senha']) {
                    $this->id = $row['id'];
                    $this->nome = $row['nome'];
                    $this->usuario = $row['usuario'];
                    $this->tipo = $row['tipo'];
                    
                    $this->registrarAuditoria('Login realizado');
                    return true;
                }
            }
            return false;
        } catch(PDOException $e) {
            error_log("Erro no login: " . $e->getMessage());
            return false;
        }
    }

    private function registrarAuditoria($acao) {
        $query = "INSERT INTO auditoria (usuario_id, acao, ip) VALUES (:usuario_id, :acao, :ip)";
        $stmt = $this->conn->prepare($query);
        
        $ip = $_SERVER['REMOTE_ADDR'];
        $stmt->bindParam(':usuario_id', $this->id);
        $stmt->bindParam(':acao', $acao);
        $stmt->bindParam(':ip', $ip);
        
        try {
            $stmt->execute();
        } catch(PDOException $e) {
            error_log("Erro ao registrar auditoria: " . $e->getMessage());
        }
    }
}
?>