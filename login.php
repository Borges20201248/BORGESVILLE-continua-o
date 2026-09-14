<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'conexao.php';

$mensagem_erro = "";
$mensagem_sucesso = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_register'])) {
    $nome = trim($_POST['nome_registro']);
    $email = trim($_POST['email_registro']);
    $senha = $_POST['senha_registro'];
    $cep = trim($_POST['cep_registro']);
    $estado = $_POST['estado_registro'];
    $endereco = trim($_POST['endereco_registro']);

    if (!empty($nome) && !empty($email) && !empty($senha)) {
        $stmt_check = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
        $stmt_check->execute([':email' => $email]);

        if ($stmt_check->rowCount() > 0) {
            $mensagem_erro = "Este e-mail já está cadastrado!";
        } else {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            $sql_ins = "INSERT INTO usuarios (nome, email, senha, cep, estado, endereco) 
                        VALUES (:nome, :email, :senha, :cep, :estado, :endereco)";
            $stmt_ins = $pdo->prepare($sql_ins);
            $executou = $stmt_ins->execute([
                ':nome' => $nome,
                ':email' => $email,
                ':senha' => $senha_hash,
                ':cep' => $cep,
                ':estado' => $estado,
                ':endereco' => $endereco
            ]);

            if ($executou) {
                $mensagem_sucesso = "Conta criada com sucesso! Faça login para acessar.";
            } else {
                $mensagem_erro = "Erro ao criar conta. Tente novamente.";
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_login'])) {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    if (!empty($email) && !empty($senha)) {
        $stmt_login = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
        $stmt_login->execute([':email' => $email]);
        $usuario = $stmt_login->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_logado'] = true;
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['nivel'] = $usuario['nivel'];

            header("Location: index.php");
            exit();
        } else {
            $mensagem_erro = "E-mail ou senha incorretos!";
        }
    }
}

include 'header.php';
?>

<div class="login-wrapper" style="margin-top: 40px; margin-bottom: 60px; position: relative; overflow: hidden;">

    <svg width="280" height="280" style="position:absolute; left:50%; top:50%; transform:translate(-50%,-50%); opacity:0.05; pointer-events:none;" aria-hidden="true">
        <circle cx="140" cy="140" r="60" fill="none" stroke="#d49a5b" stroke-width="1"/>
        <circle cx="140" cy="140" r="100" fill="none" stroke="#d49a5b" stroke-width="1"/>
        <circle cx="140" cy="140" r="138" fill="none" stroke="#d49a5b" stroke-width="0.6"/>
    </svg>

    <div class="auth-container" style="position: relative;">

        <div style="text-align: center; padding: 32px 30px 20px;">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#d49a5b" stroke-width="1.6" style="margin-bottom: 10px;">
                <path d="M9 3h6v4l3 3v9a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-9l3-3V3Z"/>
                <path d="M9 12h6"/>
            </svg>
            <h2 style="color: #fff; font-size: 1.3rem; font-weight: 700; letter-spacing: 1px; margin-bottom: 4px;">Bem-vindo à Borgesville</h2>
            <p style="color: #999; font-size: 0.8rem; margin: 0;">Acesse sua conta ou crie uma nova para continuar</p>
        </div>

        <?php if (!empty($mensagem_erro)): ?>
            <div style="margin: 0 30px 16px; padding: 12px 16px; border-radius: 4px; font-size: 0.85rem; font-weight: 600; text-align: center; background: rgba(220,53,69,0.12); color:#ff8a93; border:1px solid rgba(220,53,69,0.4);">
                <?php echo htmlspecialchars($mensagem_erro); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($mensagem_sucesso)): ?>
            <div style="margin: 0 30px 16px; padding: 12px 16px; border-radius: 4px; font-size: 0.85rem; font-weight: 600; text-align: center; background: rgba(40,167,69,0.12); color:#7dd996; border:1px solid rgba(40,167,69,0.35);">
                <?php echo htmlspecialchars($mensagem_sucesso); ?>
            </div>
        <?php endif; ?>

        <div class="auth-tabs">
            <button id="tab-login" type="button" class="tab-btn active" onclick="switchTab('login')">Entrar</button>
            <button id="tab-register" type="button" class="tab-btn" onclick="switchTab('register')">Registrar</button>
        </div>

        <form id="form-login" class="auth-form active" action="" method="POST">
            <div class="input-group">
                <label for="login-email">E-mail</label>
                <input type="email" id="login-email" name="email" placeholder="seu@email.com" required>
            </div>
            <div class="input-group">
                <label for="login-senha">Senha</label>
                <input type="password" id="login-senha" name="senha" placeholder="••••••••" required>
            </div>
            <button type="submit" name="btn_login" class="btn-auth">Entrar</button>
        </form>

        <form id="form-register" class="auth-form" action="" method="POST">
            <div class="input-group">
                <label for="reg-nome">Nome Completo</label>
                <input type="text" id="reg-nome" name="nome_registro" placeholder="Seu Nome Completo" required>
            </div>
            <div class="input-group">
                <label for="reg-email">E-mail</label>
                <input type="email" id="reg-email" name="email_registro" placeholder="seu@email.com" required>
            </div>
            <div class="input-group">
                <label for="reg-senha">Senha</label>
                <input type="password" id="reg-senha" name="senha_registro" placeholder="Crie uma nova senha" required>
            </div>

            <div class="input-group">
                <label for="reg-cep">CEP</label>
                <input type="text" id="reg-cep" name="cep_registro" placeholder="00000-000" maxlength="9" required>
            </div>

            <div class="input-group">
                <label for="reg-estado">Estado</label>
                <select id="reg-estado" name="estado_registro" required style="width: 100%; background-color: #1e1e1e; border: 1px solid rgba(212, 154, 91, 0.4); color: #FFF; padding: 12px 15px; border-radius: 4px; font-family: 'Montserrat', sans-serif; font-size: 0.9rem;">
                    <option value="PR" selected>Paraná (PR)</option>
                </select>
            </div>

            <div class="input-group">
                <label for="reg-endereco">Endereço</label>
                <input type="text" id="reg-endereco" name="endereco_registro" placeholder="Ex: Rua, Número, Bairro ou Ponto de Referência" required>
            </div>

            <button type="submit" name="btn_register" class="btn-auth">Criar Conta</button>
        </form>

        <p style="text-align: center; color: #666; font-size: 0.72rem; padding: 0 30px 26px; margin: 0;">
            Ao continuar, você concorda com nossos termos de atendimento exclusivo ao Paraná.
        </p>
    </div>
</div>

<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>