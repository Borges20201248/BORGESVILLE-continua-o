<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pagina_atual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BORGESVILLE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=26.0">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top"
        style="border-bottom: 2px solid #d49a5b; min-height: 70px;">
        <div class="container-fluid px-4">

            <a href="index.php" class="header-left d-flex align-items-center gap-2" style="text-decoration: none;">
                <img src="img/logo.jpg" alt="Logo Borgesville"
                    style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover; border: 1px solid #d49a5b;">
                <h1 class="brand-name m-0"
                    style="color: #d49a5b; font-weight: 700; font-size: 1.4rem; letter-spacing: 2px;">BORGESVILLE</h1>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation"
                style="border-color: rgba(212, 154, 91, 0.5);">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <div class="navbar-nav align-items-center text-center my-3 my-lg-0" style="gap: 34px;">
                    <a class="nav-link text-white fw-semibold text-uppercase <?php echo ($pagina_atual == 'index.php') ? 'active' : ''; ?>"
                        style="font-size: 0.8rem;" href="index.php">INÍCIO</a>
                    <a class="nav-link text-white fw-semibold text-uppercase <?php echo ($pagina_atual == 'bebidas.php') ? 'active' : ''; ?>"
                        style="font-size: 0.8rem;" href="bebidas.php">BEBIDAS</a>
                    <a class="nav-link text-white fw-semibold text-uppercase <?php echo ($pagina_atual == 'fones.php') ? 'active' : ''; ?>"
                        style="font-size: 0.8rem;" href="fones.php">FONES</a>
                    <a class="nav-link text-white fw-semibold text-uppercase <?php echo ($pagina_atual == 'sobre.php') ? 'active' : ''; ?>"
                        style="font-size: 0.8rem;" href="sobre.php">SOBRE</a>

                    <label class="search-wrap" for="buscaToggle" style="margin: 0;">
                        <input type="checkbox" id="buscaToggle" class="search-toggle">
                        <span class="search-icon-btn" title="Buscar produto">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </span>
                        <div class="search-panel">
                            <form action="busca.php" method="GET">
                                <input type="text" name="q" placeholder="Buscar produto..." autocomplete="off">
                                <button type="submit" aria-label="Pesquisar">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="7"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </label>
                </div>
            </div>

            <div class="text-center pb-3 pb-lg-0 d-flex align-items-center justify-content-center gap-3">
                <?php if (isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'] === true): ?>
                    <span style="color: #fff; font-size: 0.8rem; font-weight: 600;">Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</span>
                    <a href="logout.php" class="btn-logout" 
                       style="color: #ff4d4d; text-decoration: none; font-size: 0.8rem; font-weight: 600; text-transform: uppercase;">SAIR</a>
                <?php else: ?>
                    <a href="login.php" class="btn-login <?php echo ($pagina_atual == 'login.php') ? 'opacity-50' : ''; ?>"
                        style="color: #d49a5b; text-decoration: none; font-size: 0.8rem; font-weight: 600; text-transform: uppercase;">LOGIN / REGISTRO</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <a href="https://wa.me/5544999585273" target="_blank" style="
    position: fixed;
    width: 60px;
    height: 60px;
    bottom: 20px;
    right: 20px;
    background-color: #25d366;
    color: #FFF;
    border-radius: 50px;
    text-align: center;
    font-size: 30px;
    box-shadow: 2px 2px 10px rgba(0,0,0,0.3);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
" title="Fale Conosco no WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" viewBox="0 0 16 16">
            <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.907h.004c4.368 0 7.926-3.559 7.93-7.93a7.897 7.897 0 0 0-2.333-5.646zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.618-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z" />
        </svg>
    </a>