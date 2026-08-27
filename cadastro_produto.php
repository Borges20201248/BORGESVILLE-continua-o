<?php
session_start();
require_once 'conexao.php';

$mensagem = "";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $categoria = trim($_POST['categoria']);
    $preco = str_replace(',', '.', trim($_POST['preco']));
    $descricao = trim($_POST['descricao']);
    $quantidade = intval($_POST['quantidade_vendida']);

    if (!empty($nome) && !empty($categoria) && !empty($preco)) {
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
        } catch (PDOException $e) {
            $mensagem = "Erro ao cadastrar: " . $e->getMessage();
        }
    } else {
        $mensagem = "Preencha todos os campos obrigatórios!";
    }
}


try {
    $stmtProd = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
    $produtos = $stmtProd->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $produtos = [];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciamento de Produtos - Borgesville</title>
    <style>
       
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #121214;
            color: #e1e1e6;
            margin: 0;
            padding: 20px;
        }

        h1, h2, h3 {
            color: #00b37e;
        }

        header {
            background-color: #202024;
            padding: 20px 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: #00b37e;
            text-decoration: none;
            font-weight: bold;
            margin-left: 15px;
        }

        header a:hover {
            text-decoration: underline;
        }

        .login-container {
            background: #202024;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            max-width: 500px;
            margin: 0 auto 40px auto;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #c4c4cc;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            background: #121214;
            border: 1px solid #29292e;
            border-radius: 6px;
            color: #e1e1e6;
            box-sizing: border-box;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #00b37e;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #00b37e;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #00875f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #202024;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #29292e;
        }

        th {
            background-color: #00b37e;
            color: white;
        }

        tr:hover {
            background-color: #29292e;
        }
    </style>
</head>
<body>
    <header>
        <h1>Painel de Produtos</h1>
        <p><a href="usuarios.php">Gerenciar Usuários</a> | <a href="login.php">Sair</a></p>
    </header>

    <div class="login-container">
        <h2>Cadastrar Novo Produto</h2>
        
        <?php if(!empty($mensagem)): ?>
            <p style="color: #00b37e; font-weight: bold; margin-bottom: 15px;"><?php echo $mensagem; ?></p>
        <?php endif; ?>

        <form action="cadastro_produto.php" method="POST">
            <label>Nome do Produto:</label>
            <input type="text" name="nome" required>

            <label>Categoria:</label>
            <select name="categoria" required>
                <option value="bebida">Bebida</option>
                <option value="fone">Fone</option>
            </select>

            <label>Preço (R$):</label>
            <input type="text" name="preco" placeholder="Ex: 10.50" required>

            <label>Descrição:</label>
            <textarea name="descricao" style="height: 70px;"></textarea>

            <label>Quantidade Vendida Inicial:</label>
            <input type="number" name="quantidade_vendida" value="0">

            <button type="submit">Cadastrar Produto</button>
        </form>
    </div>

    <div style="max-width: 900px; margin: 0 auto;">
        <h2>Produtos Cadastrados no Sistema</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Qtd. Vendida</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($produtos) > 0): ?>
                    <?php foreach ($produtos as $p): ?>
                        <tr>
                            <td><?php echo $p['id']; ?></td>
                            <td><?php echo htmlspecialchars($p['nome']); ?></td>
                            <td><?php echo htmlspecialchars($p['categoria']); ?></td>
                            <td>R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></td>
                            <td><?php echo $p['quantidade_vendida']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Nenhum produto cadastrado ainda.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>