<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'conexao.php';

$mensagem = "";
$tipo_mensagem = "sucesso";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $categoria = trim($_POST['categoria']);
    $preco = str_replace(',', '.', trim($_POST['preco']));
    $descricao = trim($_POST['descricao']);
    $quantidade = intval($_POST['quantidade_vendida']);

    if (!empty($nome) && !empty($categoria) && !empty($preco) && is_numeric($preco) && $preco >= 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO produtos (nome, categoria, preco, descricao, quantidade_vendida) VALUES (:nome, :categoria, :preco, :descricao, :quantidade)");
            $stmt->execute([
                'nome' => $nome,
                'categoria' => $categoria,
                'preco' => $preco,
                'descricao' => $descricao,
                'quantidade' => $quantidade
            ]);
            $mensagem = "Produto cadastrado com sucesso!";
            $tipo_mensagem = "sucesso";
        } catch (PDOException $e) {
            $mensagem = "Erro ao cadastrar: " . $e->getMessage();
            $tipo_mensagem = "erro";
        }
    } else {
        $mensagem = "Preencha todos os campos obrigatórios com valores válidos!";
        $tipo_mensagem = "erro";
    }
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
        <p>Cadastre e acompanhe o acervo de bebidas da Borgesville</p>
    </div>

    <div class="secao-container" style="max-width: 620px; margin-left: auto; margin-right: auto;">
        <h3 style="color: #d49a5b; font-size: 1.3rem; margin-bottom: 22px; letter-spacing: 1px;">Cadastrar Novo Produto</h3>

        <?php if (!empty($mensagem)): ?>
            <div style="padding: 12px 16px; border-radius: 4px; margin-bottom: 22px; font-size: 0.9rem; font-weight: 600; <?php echo $alerta_style; ?>">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>
        <?php endif; ?>

        <form action="cadastro_produto.php" method="POST">
            <div class="input-group" style="margin-bottom: 18px;">
                <label>Nome do Produto</label>
                <input type="text" name="nome" placeholder="Ex: Ballantine's Finest" required>
            </div>

            <div class="input-group" style="margin-bottom: 18px;">
                <label>Categoria</label>
                <select name="categoria" required style="width: 100%; background-color: #1e1e1e; border: 1px solid rgba(212, 154, 91, 0.4); color: #fff; padding: 12px 15px; border-radius: 4px; font-family: 'Montserrat', sans-serif; font-size: 0.9rem;">
                    <option value="Whisky">Whisky</option>
                    <option value="Vodka">Vodka</option>
                    <option value="Licor">Licor</option>
                </select>
            </div>

            <div class="input-group" style="margin-bottom: 18px;">
                <label>Preço (R$)</label>
                <input type="text" name="preco" placeholder="Ex: 249,90" required>
            </div>

            <div class="input-group" style="margin-bottom: 18px;">
                <label>Descrição</label>
                <textarea name="descricao" rows="3" placeholder="Detalhes sobre o produto..." style="width: 100%; padding: 12px 15px; background-color: #1e1e1e; border: 1px solid rgba(212, 154, 91, 0.4); color: #fff; border-radius: 4px; font-family: 'Montserrat', sans-serif; font-size: 0.9rem; resize: vertical;"></textarea>
            </div>

            <div class="input-group" style="margin-bottom: 26px;">
                <label>Quantidade Vendida Inicial</label>
                <input type="number" name="quantidade_vendida" value="0" min="0">
            </div>

            <button type="submit" class="btn-auth">Cadastrar Produto</button>
        </form>
    </div>

    <div class="secao-container">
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