<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexao.php';

try {
    $stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($produtos, JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    echo json_encode(['erro' => $e->getMessage()]);
}
?>