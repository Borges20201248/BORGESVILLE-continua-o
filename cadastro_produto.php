<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['nivel']) || $_SESSION['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once 'conexao.php';

$mensagem = "";
$tipo_mensagem = "sucesso";

$produto_edicao = null;
$id_edicao = isset($_GET['editar']) ? intval($_GET['editar']) : 0;

if (isset($_GET['excluir'])) {
    $id_excluir = intval($_GET['excluir']);
    try {
        $stmtDel = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
        $stmtDel->execute([$id_excluir]);
        header("Location: cadastro_produto.php?msg=removido");
        exit;
    } catch (PDOException $e) {
        $mensagem = "Erro ao excluir: " . $e->getMessage();
        $tipo_mensagem = "erro";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_produto = isset($_POST['id_produto']) ? intval($_POST['id_produto']) : 0;
    $nome = trim($_POST['nome']);
    $categoria = trim($_POST['categoria']);
    $preco = str_replace(',', '.', trim($_POST['preco']));
    $descricao = trim($_POST['descricao']);
    $quantidade_vendida = intval($_POST['quantidade_vendida']);
    $imagem_nome = isset($_POST['imagem']) ? trim($_POST['imagem']) : null;
    if ($imagem_nome === '') {
        $imagem_nome = null;
    }

    if (!empty($nome) && !empty($categoria) && !empty($preco) && is_numeric($preco) && $preco >= 0) {
        try {
            if ($id_produto > 0) {
                $stmt = $pdo->prepare("UPDATE produtos SET nome = :nome, categoria = :categoria, preco = :preco, descricao = :descricao, quantidade_vendida = :quantidade_vendida, imagem = :imagem WHERE id = :id");
                $stmt->execute([
                    'nome' => $nome,
                    'categoria' => $categoria,
                    'preco' => $preco,
                    'descricao' => $descricao,
                    'quantidade_vendida' => $quantidade_vendida,
                    'imagem' => $imagem_nome,
                    'id' => $id_produto
                ]);
                $mensagem = "Produto atualizado com sucesso!";
            } else {
                $stmt = $pdo->prepare("INSERT INTO produtos (nome, categoria, preco, descricao, quantidade_vendida, imagem) VALUES (:nome, :categoria, :preco, :descricao, :quantidade_vendida, :imagem)");
                $stmt->execute([
                    'nome' => $nome,
                    'categoria' => $categoria,
                    'preco' => $preco,
                    'descricao' => $descricao,
                    'quantidade_vendida' => $quantidade_vendida,
                    'imagem' => $imagem_nome
                ]);
                $mensagem = "Produto cadastrado com sucesso!";
            }
            $tipo_mensagem = "sucesso";
            $id_edicao = 0; 
        } catch (PDOException $e) {
            $mensagem = "Erro ao salvar: " . $e->getMessage();
            $tipo_mensagem = "erro";
        }
    } else {
        $mensagem = "Preencha todos os campos obrigatórios com valores válidos!";
        $tipo_mensagem = "erro";
    }
}

if ($id_edicao > 0) {
    try {
        $stmtEdit = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
        $stmtEdit->execute([$id_edicao]);
        $produto_edicao = $stmtEdit->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $produto_edicao = null;
    }
}

if (isset($_GET['msg']) && $_GET['msg'] === 'removido') {
    $mensagem = "Produto removido com sucesso!";
    $tipo_mensagem = "sucesso";
}

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$filtro_cat = isset($_GET['filtro_categoria']) ? trim($_GET['filtro_categoria']) : '';

$sql_estoque = "SELECT * FROM vw_produtos_estoque WHERE 1=1";
$params_estoque = [];

if (!empty($busca)) {
    $sql_estoque .= " AND nome LIKE ?";
    $params_estoque[] = "%$busca%";
}
if (!empty($filtro_cat)) {
    $sql_estoque .= " AND categoria = ?";
    $params_estoque[] = $filtro_cat;
}
$sql_estoque .= " ORDER BY categoria, nome";

$produtos_estoque = [];
try {
    $stmtView = $pdo->prepare($sql_estoque);
    $stmtView->execute($params_estoque);
    $produtos_estoque = $stmtView->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $produtos_estoque = [];
}

$faturamentos = [];
try {
    foreach (['Whisky', 'Licor', 'Vodka'] as $cat) {
        $stmtProc = $pdo->prepare("CALL sp_calcular_faturamento_categoria(:cat, @total)");
        $stmtProc->execute(['cat' => $cat]);
        
        $stmtTotal = $pdo->query("SELECT @total AS total");
        $faturamentos[$cat] = $stmtTotal->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }
} catch (PDOException $e) {}

$sql_produtos = "SELECT * FROM produtos WHERE 1=1";
$params_prod = [];
if (!empty($busca)) {
    $sql_produtos .= " AND nome LIKE ?";
    $params_prod[] = "%$busca%";
}
if (!empty($filtro_cat)) {
    $sql_produtos .= " AND categoria = ?";
    $params_prod[] = $filtro_cat;
}
$sql_produtos .= " ORDER BY id DESC";

$produtos = [];
try {
    $stmtProd = $pdo->prepare($sql_produtos);
    $stmtProd->execute($params_prod);
    $produtos = $stmtProd->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $produtos = [];
}

include 'header.php';

$alerta_style = 'background: rgba(40,167,69,0.12); color:#7dd996; border:1px solid rgba(40,167,69,0.35);';
if ($tipo_mensagem === 'erro') {
    $alerta_style = 'background: rgba(220,53,69,0.12); color:#ff8a93; border:1px solid rgba(220,53,69,0.4);';
}
?>

<div class="content">

    <div class="titulo-pagina">
        <h2>Painel Administrativo - Borgesville</h2>
        <p>Gerencie produtos, acompanhe o faturamento e monitore o estoque em tempo real</p>
    </div>

    <?php if (!empty($faturamentos)): ?>
    <div class="secao-container" style="margin-bottom: 40px;">
        <h3 style="color: #d49a5b; font-size: 1.3rem; margin-bottom: 22px; letter-spacing: 1px;">Faturamento por Categoria</h3>
        <div class="produtos-wrapper">
            <?php foreach ($faturamentos as $cat => $total): ?>
                <div class="product-card card-corners">
                    <div class="product-info">
                        <h4 class="product-title"><?= htmlspecialchars($cat); ?></h4>
                        <p class="product-details">Faturamento Acumulado</p>
                        <div class="product-price">R$ <?= number_format($total, 2, ',', '.'); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="secao-container" style="margin-bottom: 30px;">
        <form method="GET" action="cadastro_produto.php" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 1; min-width: 220px;">
                <input type="text" name="busca" placeholder="Pesquisar produto por nome..." value="<?= htmlspecialchars($busca); ?>" style="width: 100%; padding: 11px 15px; background: #1e1e1e; border: 1px solid rgba(212, 154, 91, 0.4); color: #fff; border-radius: 4px; font-size: 0.9rem;">
            </div>
            <div style="min-width: 180px;">
                <select name="filtro_categoria" style="width: 100%; padding: 11px 15px; background: #1e1e1e; border: 1px solid rgba(212, 154, 91, 0.4); color: #fff; border-radius: 4px; font-size: 0.9rem;">
                    <option value="">Todas as Categorias</option>
                    <option value="whiskys" <?= ($filtro_cat === 'whiskys') ? 'selected' : ''; ?>>Whiskys</option>
                    <option value="vodkas" <?= ($filtro_cat === 'vodkas') ? 'selected' : ''; ?>>Vodkas</option>
                    <option value="licores" <?= ($filtro_cat === 'licores') ? 'selected' : ''; ?>>Licores</option>
                </select>
            </div>
            <div>
                <button type="submit" style="padding: 11px 20px; background: #d49a5b; color: #121212; border: none; border-radius: 4px; font-weight: 700; cursor: pointer;">Filtrar</button>
                <?php if (!empty($busca) || !empty($filtro_cat)): ?>
                    <a href="cadastro_produto.php" style="margin-left: 8px; color: #ff8a93; text-decoration: none; font-size: 0.9rem; font-weight: 600;">Limpar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="secao-container" style="max-width: 620px; margin-left: auto; margin-right: auto; margin-bottom: 40px;">
        <h3 style="color: #d49a5b; font-size: 1.3rem; margin-bottom: 22px; letter-spacing: 1px;">
            <?php echo $produto_edicao ? "Editar Produto (#{$produto_edicao['id']})" : "Cadastrar Novo Produto"; ?>
        </h3>

        <?php if (!empty($mensagem)): ?>
            <div style="padding: 12px 16px; border-radius: 4px; margin-bottom: 22px; font-size: 0.9rem; font-weight: 600; <?php echo $alerta_style; ?>">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>
        <?php endif; ?>

        <form action="cadastro_produto.php" method="POST">
            <input type="hidden" name="id_produto" value="<?php echo $produto_edicao ? $produto_edicao['id'] : 0; ?>">

            <div class="input-group" style="margin-bottom: 18px;">
                <label>Nome do Produto</label>
                <input type="text" name="nome" placeholder="Ex: Ballantine's Finest" value="<?php echo htmlspecialchars($produto_edicao['nome'] ?? ''); ?>" required>
            </div>

            <div class="input-group" style="margin-bottom: 18px;">
                <label>Categoria</label>
                <select name="categoria" required style="width: 100%; background-color: #1e1e1e; border: 1px solid rgba(212, 154, 91, 0.4); color: #fff; padding: 12px 15px; border-radius: 4px; font-family: 'Montserrat', sans-serif; font-size: 0.9rem;">
                    <?php $catAtual = $produto_edicao['categoria'] ?? ''; ?>
                    <option value="whiskys" <?php echo ($catAtual === 'whiskys') ? 'selected' : ''; ?>>Whiskys</option>
                    <option value="vodkas" <?php echo ($catAtual === 'vodkas') ? 'selected' : ''; ?>>Vodkas</option>
                    <option value="licores" <?php echo ($catAtual === 'licores') ? 'selected' : ''; ?>>Licores</option>
                </select>
            </div>

            <div class="input-group" style="margin-bottom: 18px;">
                <label>Preço (R$)</label>
                <input type="text" name="preco" placeholder="Ex: 249,90" value="<?php echo htmlspecialchars($produto_edicao['preco'] ?? ''); ?>" required>
            </div>

            <div class="input-group" style="margin-bottom: 18px;">
                <label>Descrição</label>
                <textarea name="descricao" rows="3" placeholder="Detalhes sobre o produto..." style="width: 100%; padding: 12px 15px; background-color: #1e1e1e; border: 1px solid rgba(212, 154, 91, 0.4); color: #fff; border-radius: 4px; font-family: 'Montserrat', sans-serif; font-size: 0.9rem; resize: vertical;"><?php echo htmlspecialchars($produto_edicao['descricao'] ?? ''); ?></textarea>
            </div>

            <div class="input-group" style="margin-bottom: 18px;">
                <label>Quantidade em Estoque</label>
                <input type="number" name="quantidade_vendida" value="<?php echo htmlspecialchars($produto_edicao['quantidade_vendida'] ?? '10'); ?>" min="0" required>
            </div>

            <div class="input-group" style="margin-bottom: 26px;">
                <label>Selecionar Imagem da Pasta (uploads/)</label>
                <select name="imagem" style="width: 100%; background-color: #1e1e1e; border: 1px solid rgba(212, 154, 91, 0.4); color: #fff; padding: 12px 15px; border-radius: 4px; font-family: 'Montserrat', sans-serif; font-size: 0.9rem;">
                    <option value="">Nenhuma imagem</option>
                    <?php
                    $pasta = "uploads/";
                    if (is_dir($pasta)) {
                        $arquivos = scandir($pasta);
                        $imagem_atual = $produto_edicao['imagem'] ?? '';
                        foreach ($arquivos as $arquivo) {
                            if ($arquivo !== '.' && $arquivo !== '..') {
                                $ext = strtolower(pathinfo($arquivo, PATHINFO_EXTENSION));
                                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                                    $selecionado = ($imagem_atual === $arquivo) ? 'selected' : '';
                                    echo "<option value=\"$arquivo\" $selecionado>$arquivo</option>";
                                }
                            }
                        }
                    }
                    ?>
                </select>
                <?php if (!empty($produto_edicao['imagem'])): ?>
                    <small style="color: #d49a5b; display: block; margin-top: 5px;">Imagem atual salva: <?= htmlspecialchars($produto_edicao['imagem']); ?></small>
                <?php endif; ?>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-auth" style="flex: 1;"><?php echo $produto_edicao ? "Salvar Alterações" : "Cadastrar Produto"; ?></button>
                <?php if ($produto_edicao): ?>
                    <a href="cadastro_produto.php" style="padding: 12px 20px; background: #333; color: #fff; text-decoration: none; border-radius: 4px; font-weight: 600; text-align: center; display: flex; align-items: center; justify-content: center;">Cancelar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="secao-container" style="margin-top: 40px;">
        <h3 style="color: #d49a5b; font-size: 1.3rem; margin-bottom: 22px; letter-spacing: 1px;">Status de Estoque (View do Banco)</h3>

        <?php if (count($produtos_estoque) === 0): ?>
            <p style="color: #ffffff; opacity: 0.6; text-align: center;">Nenhum dado encontrado.</p>
        <?php else: ?>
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
                    <?php foreach ($produtos_estoque as $item): ?>
                        <?php 
                            $classeStatus = 'status-disponivel';
                            if ($item['status_estoque'] === 'Esgotado') {
                                $classeStatus = 'status-esgotado';
                            } elseif ($item['status_estoque'] === 'Estoque Crítico') {
                                $classeStatus = 'status-critico';
                            }
                        ?>
                        <tr>
                            <td><?= $item['id']; ?></td>
                            <td><?= htmlspecialchars($item['nome']); ?></td>
                            <td><?= htmlspecialchars($item['categoria']); ?></td>
                            <td>R$ <?= number_format($item['preco'], 2, ',', '.'); ?></td>
                            <td><?= $item['quantidade_vendida']; ?></td>
                            <td>R$ <?= number_format($item['valor_total_estoque'], 2, ',', '.'); ?></td>
                            <td><span class="<?= $classeStatus; ?>"><?= $item['status_estoque']; ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="secao-container" style="margin-top: 40px;">
        <h3 style="color: #d49a5b; font-size: 1.3rem; margin-bottom: 22px; letter-spacing: 1px;">Gerenciar Produtos Cadastrados</h3>

        <?php if (count($produtos) === 0): ?>
            <p style="color: #ffffff; opacity: 0.6; text-align: center;">Nenhum produto encontrado.</p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Imagem</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Preço</th>
                            <th style="text-align: center;">Estoque</th>
                            <th style="text-align: center;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $p): ?>
                            <tr>
                                <td style="padding: 12px; text-align: center;">
                                    <?php if (!empty($p['imagem']) && file_exists("uploads/" . $p['imagem'])): ?>
                                        <img src="uploads/<?= htmlspecialchars($p['imagem']); ?>" alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                    <?php else: ?>
                                        <span style="color: #777; font-size: 0.75rem;">Sem foto</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-weight: 600;"><?php echo htmlspecialchars($p['nome'] ?? ''); ?></td>
                                <td>
                                    <span style="background: rgba(212,154,91,0.12); color: #d49a5b; padding: 3px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <?php echo htmlspecialchars($p['categoria'] ?? ''); ?>
                                    </span>
                                </td>
                                <td style="color: #d49a5b; font-weight: 700;">R$ <?php echo number_format((float) ($p['preco'] ?? 0), 2, ',', '.'); ?></td>
                                <td style="text-align: center;"><?php echo (int) ($p['quantidade_vendida'] ?? 0); ?></td>
                                <td style="text-align: center;">
                                    <a href="cadastro_produto.php?editar=<?php echo $p['id']; ?>" style="color: #d49a5b; text-decoration: none; font-weight: 600; margin-right: 15px; font-size: 0.85rem;">Editar</a>
                                    <a href="cadastro_produto.php?excluir=<?php echo $p['id']; ?>" onclick="return confirm('Tem certeza que deseja excluir este produto?');" style="color: #ff8a93; text-decoration: none; font-weight: 600; font-size: 0.85rem;">Excluir</a>
                        </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>