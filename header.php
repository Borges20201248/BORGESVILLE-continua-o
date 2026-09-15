<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borgesville | Destilados Nobres & Áudio de Alta Fidelidade</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            margin: 0 !important;
            padding-top: 70px !important;
        }

        .site-header {
            background-color: #0f0f10;
            border-bottom: 1px solid #2a2a2e;
            padding: 12px 0;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            z-index: 1000;
            margin: 0 !important;
        }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: nowrap;
        }

        .brand-logo {
            font-size: 1.3rem;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: 2px;
            text-transform: uppercase;
            white-space: nowrap;
            flex-shrink: 0;
            display: flex;
            align-items: center;
        }

        .brand-logo span {
            color: #d49a5b;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
            list-style: none;
            margin: 0;
            padding: 0;
            flex-shrink: 0;
        }

        .nav-links a {
            color: #b0b0b0;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color 0.3s ease;
            white-space: nowrap;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #d49a5b;
        }

        .search-form {
            display: flex;
            align-items: center;
            background-color: #151517;
            border: 1px solid #2a2a2e;
            border-radius: 4px;
            overflow: hidden;
            flex: 1;
            max-width: 320px;
            min-width: 140px;
        }

        .search-input {
            background: transparent;
            border: none;
            padding: 7px 10px;
            color: #ffffff;
            font-size: 0.82rem;
            outline: none;
            width: 100%;
            min-width: 60px;
        }

        .search-btn {
            background: transparent;
            border: none;
            color: #d49a5b;
            padding: 7px 12px;
            cursor: pointer;
            transition: color 0.3s ease;
            flex-shrink: 0;
        }

        .search-btn:hover {
            color: #ffffff;
        }

        .user-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-shrink: 0;
        }

        .user-link {
            color: #d49a5b;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .user-link:hover {
            color: #ffffff;
        }

        .admin-btn {
            background-color: #d49a5b;
            color: #0f0f10;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: background-color 0.3s ease, color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .admin-btn:hover {
            background-color: #ffffff;
            color: #0f0f10;
        }

        .logout-link {
            color: #ff8a93;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .logout-link:hover {
            color: #ff5c6c;
        }

        @media (max-width: 1100px) {
            .header-container {
                gap: 10px;
                padding: 0 15px;
            }
            .nav-links {
                gap: 15px;
            }
            .search-form {
                max-width: 220px;
            }
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="header-container">
        <a href="index.php" class="brand-logo">
            Borges<span>ville</span>
        </a>

        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Início</a></li>
                <li><a href="bebidas.php">Bebidas</a></li>
                <li><a href="sobre.php">Sobre</a></li>
            </ul>
        </nav>

        <form action="busca.php" method="GET" class="search-form">
            <input type="text" name="q" placeholder="Buscar produto..." class="search-input" value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" required>
            <button type="submit" class="search-btn" aria-label="Buscar">
                <i class="bi bi-search"></i>
            </button>
        </form>

        <div class="user-actions" id="user-actions-container">
            <?php if (isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'] === true): ?>
                <span class="user-link">
                    <i class="bi bi-person-check"></i> Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>
                </span>

                <?php if (isset($_SESSION['nivel']) && $_SESSION['nivel'] === 'admin'): ?>
                    <a href="cadastro_produto.php" class="admin-btn">
                        <i class="bi bi-plus-circle"></i> Cadastrar Produto
                    </a>
                <?php endif; ?>

                <a href="logout.php" class="logout-link">Sair</a>
            <?php else: ?>
                <a href="login.php" class="user-link">
                    <i class="bi bi-person"></i> Login / Registro
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>