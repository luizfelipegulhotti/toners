    <?php
try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=avancada;charset=utf8",
        "root",
        "Prefeitura112"  // coloque sua senha aqui se tiver
    );
    echo "✅ Conexão OK!";
} catch(PDOException $e) {
    echo "❌ Erro: " . $e->getMessage();
}
?>