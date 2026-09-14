<?php
$host = 'localhost';
$db   = 'borgesville';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT * FROM vw_produtos_estoque ORDER BY categoria, nome");
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Borgesville - Controle de Estoque</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Painel de Controle - Estoque Borgesville</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Qtd Estoque</th>
                <th>Valor Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos as $produto): ?>
                <?php 
                    $classeStatus = 'status-disponivel';
                    if ($produto['status_estoque'] === 'Esgotado') {
                        $classeStatus = 'status-esgotado';
                    } elseif ($produto['status_estoque'] === 'Estoque Crítico') {
                        $classeStatus = 'status-critico';
                    }
                ?>
                <tr>
                    <td><?= $produto['id']; ?></td>
                    <td><?= htmlspecialchars($produto['nome']); ?></td>
                    <td><?= htmlspecialchars($produto['categoria']); ?></td>
                    <td>R$ <?= number_format($produto['preco'], 2, ',', '.'); ?></td>
                    <td><?= $produto['quantidade_vendida']; ?></td>
                    <td>R$ <?= number_format($produto['valor_total_estoque'], 2, ',', '.'); ?></td>
                    <td><span class="<?= $classeStatus; ?>"><?= $produto['status_estoque']; ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>