<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'conexao.php';

$termo = isset($_GET['q']) ? trim($_GET['q']) : '';
$produtos = [];

if (!empty($termo)) {
    $sql = "SELECT * FROM produtos WHERE nome LIKE :termo OR categoria LIKE :termo";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['termo' => '%' . $termo . '%']);
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<?php include 'header.php'; ?>

<main class="container my-5" style="padding-top: 40px;">
    <h2 class="text-white mb-4">Resultados da busca para: "<span style="color: #d49a5b;"><?php echo htmlspecialchars($termo); ?></span>"</h2>

    <?php if (empty($produtos)): ?>
        <div class="alert alert-dark text-center py-5" style="background-color: #151517; border: 1px solid #2a2a2e; color: #b0b0b0;">
            <i class="bi bi-search display-4 mb-3" style="color: #d49a5b;"></i>
            <p class="mb-0">Nenhum produto encontrado com esse termo.</p>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($produtos as $p): ?>
                <?php 
                  
                    $estoque = isset($p['quantidade_estoque']) ? $p['quantidade_estoque'] : (isset($p['quantidade_vendida']) ? $p['quantidade_vendida'] : 10);
                ?>
                <div class="col">
                    <div class="card h-100" style="background-color: #151517; border: 1px solid #2a2a2e; color: #fff;">
                        <?php if (!empty($p['imagem'])): ?>
                            <img src="uploads/<?php echo htmlspecialchars($p['imagem']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['nome']); ?>" style="height: 200px; object-fit: cover;">
                        <?php endif; ?>
                        <div class="card-body">
                            <span class="badge mb-2" style="background-color: #d49a5b; color: #0f0f10;"><?php echo htmlspecialchars($p['categoria']); ?></span>
                            <h5 class="card-title"><?php echo htmlspecialchars($p['nome']); ?></h5>
                            <p class="card-text text-muted" style="font-size: 0.9rem;"><?php echo htmlspecialchars($p['descricao'] ?? ''); ?></p>
                            <p class="card-text font-weight-bold" style="color: #d49a5b; font-size: 1.1rem;">
                                R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-top-0 d-flex justify-content-between align-items: center;">
                            <span class="text-muted" style="font-size: 0.8rem;">Estoque: <?php echo $estoque; ?> unidades</span>
                            <span class="badge <?php echo $estoque > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                <?php echo $estoque > 0 ? 'Disponível' : 'Esgotado'; ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>