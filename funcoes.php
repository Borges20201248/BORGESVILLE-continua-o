<?php
function processarEFiltrarProdutos($pdo, $categoria) {
    if (empty($categoria)) {
        return [];
    }

    $sql = "SELECT * FROM produtos WHERE categoria = :categoria ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':categoria' => $categoria]);
    
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$produtos) {
        return [];
    }

    return $produtos;
}
?>