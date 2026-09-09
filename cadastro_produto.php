<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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
    $quantidade = intval($_POST['quantidade_vendida']);

    if (!empty($nome) && !empty($categoria) && !empty($preco) && is_numeric($preco) && $preco >= 0) {
        try {
            if ($id_produto > 0) {
              
                $stmt = $pdo->prepare("UPDATE produtos SET nome = :nome, categoria = :categoria, preco = :preco, descricao = :descricao, quantidade_vendida = :quantidade WHERE id = :id");
                $stmt->execute([
                    'nome' => $nome,
                    'categoria' => $categoria,
                    'preco' => $preco,
                    'descricao' => $descricao,
                    'quantidade' => $quantidade,
                    'id' => $id_produto
                ]);
                $mensagem = "Produto atualizado com sucesso!";
            } else {
             
                $stmt = $pdo->prepare("INSERT INTO produtos (nome, categoria, preco, descricao, quantidade_vendida) VALUES (:nome, :categoria, :preco, :descricao, :quantidade)");
                $stmt->execute([
                    'nome' => $nome,
                    'categoria' => $categoria,
                    'preco' => $preco,
                    'descricao' => $descricao,
                    'quantidade' => $quantidade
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

$produtos = [];
try {
    $stmtProd = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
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
        <h2>Painel de Produtos</h2>
        <p>Cadastre, edite e acompanhe o acervo de bebidas da Borgesville</p>
    </div>

    <div class="secao-container" style="max-width: 620px; margin-left: auto; margin-right: auto;">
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
                    <option value="Whisky" <?php echo ($catAtual === 'Whisky') ? 'selected' : ''; ?>>Whisky</option>
                    <option value="Vodka" <?php echo ($catAtual === 'Vodka') ? 'selected' : ''; ?>>Vodka</option>
                    <option value="Licor" <?php echo ($catAtual === 'Licor') ? 'selected' : ''; ?>>Licor</option>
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

            <div class="input-group" style="margin-bottom: 26px;">
                <label>Quantidade Vendida</label>
                <input type="number" name="quantidade_vendida" value="<?php echo htmlspecialchars($produto_edicao['quantidade_vendida'] ?? '0'); ?>" min="0">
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
        <h3 style="color: #d49a5b; font-size: 1.3rem; margin-bottom: 22px; letter-spacing: 1px;">Produtos Cadastrados</h3>

        <?php if (count($produtos) === 0): ?>
            <p style="color: #ffffff; opacity: 0.6; text-align: center;">Nenhum produto cadastrado ainda.</p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; color: #fff;">
                    <thead>
                        <tr style="border-bottom: 2px solid rgba(212, 154, 91, 0.3); text-align: left;">
                            <th style="padding: 12px; color: #d49a5b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Nome</th>
                            <th style="padding: 12px; color: #d49a5b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Categoria</th>
                            <th style="padding: 12px; color: #d49a5b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Preço</th>
                            <th style="padding: 12px; color: #d49a5b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; text-align: center;">Qtd. Vendida</th>
                            <th style="padding: 12px; color: #d49a5b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; text-align: center;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $p): ?>
                            <tr style="border-bottom: 1px solid #222;">
                                <td style="padding: 12px; font-weight: 600;"><?php echo htmlspecialchars($p['nome'] ?? ''); ?></td>
                                <td style="padding: 12px;">
                                    <span style="background: rgba(212,154,91,0.12); color: #d49a5b; padding: 3px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <?php echo htmlspecialchars($p['categoria'] ?? ''); ?>
                                    </span>
                                </td>
                                <td style="padding: 12px; color: #d49a5b; font-weight: 700;">R$ <?php echo number_format((float) ($p['preco'] ?? 0), 2, ',', '.'); ?></td>
                                <td style="padding: 12px; text-align: center;"><?php echo (int) ($p['quantidade_vendida'] ?? 0); ?></td>
                                <td style="padding: 12px; text-align: center;">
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