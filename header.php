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
    
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            background-color: #1e1e1e;
            color: #ffffff;
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 0;
        }

        .site-header {
            background-color: #0f0f10;
            border-bottom: 2px solid #d49a5b;
            padding: 15px 0;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .header-container {
            max-width: 1350px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand-logo {
            font-size: 1.4rem;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .brand-logo span {
            color: #d49a5b;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-links a {
            color: #b0b0b0;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color 0.3s ease;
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
        }

        .search-input {
            background: transparent;
            border: none;
            padding: 8px 12px;
            color: #ffffff;
            font-size: 0.85rem;
            outline: none;
            width: 180px;
        }

        .search-btn {
            background: transparent;
            border: none;
            color: #d49a5b;
            padding: 8px 12px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .search-btn:hover {
            color: #ffffff;
        }

        .user-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-link {
            color: #d49a5b;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .user-link:hover {
            color: #ffffff;
        }

        body {
            padding-top: 80px; 
        }

        
        @media (max-width: 768px) {
            .nav-links {
                display: none; 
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
                <li><a href="fones.php">Fones</a></li>
                <li><a href="sobre.php">Sobre</a></li>
            </ul>
        </nav>
      
        <form action="busca.php" method="GET" class="search-form">
            <input type="text" name="q" placeholder="Buscar produto..." class="search-input" required>
            <button type="submit" class="search-btn" aria-label="Buscar">
                <i class="bi bi-search"></i>
            </button>
        </form>

        <div class="user-actions">
            <a href="login.php" class="user-link">
                <i class="bi bi-person"></i> Login / Registro
            </a>
        </div>
    </div>
</header>