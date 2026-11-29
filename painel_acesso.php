<?php
require_once "config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuario_logado = (isset($_SESSION["nome"]) && !empty($_SESSION["nome"])) || (isset($_SESSION["email"]) && !empty($_SESSION["email"]));
$nome_topo = isset($_SESSION["nome"]) && !empty($_SESSION["nome"]) ? $_SESSION["nome"] : "Painel de Acesso";
$destino_topo = $usuario_logado ? "pos_acesso.php" : "painel_acesso.php";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FARB Eco — Painel de Acesso</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #E3F5C4;
            font-family: 'Trebuchet MS', Arial, sans-serif;
            color: #1f3818;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            line-height: 1.55;
            scroll-behavior: smooth;
        }

        /* BARRA DE MENU HORIZONTAL */
        .navbar {
            background-color: #579758;
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 42px;
            box-shadow: 0 6px 18px rgba(24, 48, 22, 0.14);
        }

        .logo-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        .logo-link:hover {
            transform: scale(1.02);
            opacity: 0.96;
        }

        .logo-farb-eco {
            height: 70px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 24px;
            align-items: center;
        }

        .nav-links a {
            color: rgba(255, 255, 255, 0.94);
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            padding: 6px 2px;
            border-bottom: 2px solid transparent;
            transition: all 0.22s ease;
        }

        .nav-links a:hover,
        .nav-links a.ativo {
            color: #ffffff;
            border-bottom-color: #e9f9cf;
        }

        .user-nav {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #ffffff;
            background-color: #437744;
            padding: 7px 16px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.24);
            transition: background-color 0.22s ease, transform 0.2s ease;
        }

        .user-nav:hover {
            background-color: #376338;
            transform: translateY(-1px);
        }

        .user-nav img.img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ffffff;
        }

        /* CONTEÚDO PRINCIPAL */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 44px 24px;
            max-width: 960px;
            margin: 0 auto;
            width: 100%;
        }

        .cabecalho-acesso {
            text-align: center;
            max-width: 620px;
            margin-bottom: 34px;
        }

        .tag-acesso {
            display: inline-block;
            background-color: #f4fbe8;
            color: #366637;
            border: 1px solid #cce5a3;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .page-title {
            font-size: 30px;
            color: #1f3818;
            margin-bottom: 8px;
        }

        .page-sub {
            font-size: 15px;
            color: #4f614a;
        }

        .boxes-container {
            display: grid;
            grid-template-columns: repeat(2, minmax(280px, 1fr));
            gap: 28px;
            width: 100%;
            max-width: 820px;
        }

        /* CARTÕES DE OPÇÃO */
        .box_cad, .box_log {
            background-color: #ffffff;
            border-radius: 18px;
            padding: 36px 30px;
            box-shadow: 0 14px 32px rgba(31, 56, 24, 0.09);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-top: 6px solid #579758;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }

        .box_cad:hover, .box_log:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px rgba(31, 56, 24, 0.13);
        }

        .box-badge {
            display: inline-block;
            background-color: #f4fbe8;
            color: #366637;
            border: 1px solid #d7ebb9;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .box-titulo {
            font-size: 21px;
            font-weight: 700;
            color: #1f3818;
            margin-bottom: 8px;
        }

        .box-desc {
            font-size: 14.5px;
            color: #556750;
            line-height: 1.5;
        }

        .btn-acao {
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            padding: 13px 20px;
            border-radius: 10px;
            transition: background-color 0.22s ease, transform 0.18s ease;
        }

        .btn-cadastro {
            background-color: #579758;
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(87, 151, 88, 0.25);
        }

        .btn-cadastro:hover {
            background-color: #437744;
            transform: translateY(-1px);
        }

        .btn-login {
            background-color: #579758;
            color: #ffffff;
            border: 1.5px solid #b8d988;
            box-shadow: 0 6px 14px rgba(87, 151, 88, 0.25);
        }

        .btn-login:hover {
            background-color: #437744;
            transform: translateY(-1px);
        }

        /* RODAPÉ */
        .rodape {
            background-color: #579758;
            text-align: center;
            color: #ffffff;
            padding: 24px 20px;
            margin-top: auto;
        }

        .rodape h3 {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .rodape h4 {
            font-size: 14px;
            font-weight: normal;
            margin: 3px 0;
        }

        .desenvolv {
            font-family: Georgia, 'Times New Roman', Times, serif;
            font-size: 13px;
            margin-top: 10px;
            opacity: 0.92;
        }

        @media (max-width: 900px) {
            .navbar {
                flex-direction: column;
                gap: 12px;
                padding: 14px 20px;
            }

            .logo-farb-eco {
                height: 100px;
            }

            .nav-links {
                gap: 16px;
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .boxes-container {
                grid-template-columns: 1fr;
            }

            .page-title {
                font-size: 25px;
            }
        }
    </style>

    <link rel="icon" type="image/png" href="logo_farb_eco.png">
</head>
<body>

<!-- BARRA DE MENU HORIZONTAL -->
<header class="navbar">
    <a href="index.php" class="logo-link">
        <img src="logo_farb_eco.png" alt="Logo FARB ECO" class="logo-farb-eco">
    </a>

    <ul class="nav-links">
        <li><a href="index.php">Início</a></li>
        <li><a href="sobre_projeto.php">Sobre o Projeto</a></li>
        <li><a href="informacao_plantas.php">Informações das Plantas</a></li>
        <li><a href="como_utilizar.php">Como Utilizar</a></li>
        <li><a href="contato.php">Contato</a></li>
    </ul>

    <a href="<?php echo $destino_topo; ?>" class="user-nav">
        <img src="user_login.png" alt="Usuário" class="img">
        <span><?php echo htmlspecialchars($nome_topo); ?></span>
    </a>
</header>

<!-- CONTEÚDO PRINCIPAL -->
<main class="main-wrapper">
    <div class="cabecalho-acesso">
        <span class="tag-acesso">Área de Conta</span>
        <h1 class="page-title">Painel de Acesso</h1>
        <p class="page-sub">Entre com uma conta existente para gerenciar seu acesso ou cadastre-se para começar a utilizar o FARB Eco.</p>
    </div>

    <div class="boxes-container">
        <!-- CAIXA CADASTRO -->
        <div class="box_cad">
            <div>
                <span class="box-badge">Novo por aqui</span>
                <h2 class="box-titulo">Criar Conta</h2>
                <p class="box-desc">Cadastre seus dados para ter acesso ao sistema e acompanhar o projeto FARB Eco.</p>
            </div>
            <a href="cadastramento.php" class="btn-acao btn-cadastro">IR PARA CADASTRO</a>
        </div>

        <!-- CAIXA LOGIN -->
        <div class="box_log">
            <div>
                <span class="box-badge">Já possui conta</span>
                <h2 class="box-titulo">Fazer Login</h2>
                <p class="box-desc">Acesse sua conta já cadastrada para entrar no painel e continuar suas atividades.</p>
            </div>
            <a href="login.php" class="btn-acao btn-login">FAZER LOGIN</a>
        </div>
    </div>
</main>

<!-- RODAPÉ -->
<footer id="contato" class="rodape">
    <h3>Contatos:</h3>
    <h4>Email: farbeco2026@gmail.com</h4>
    <h4 class="desenvolv">&copy; 2026 - FARB Eco | Desenvolvido por FARB Eco</h4>
</footer>

</body>
</html>