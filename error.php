<?php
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
    <title>FARB Eco — Requisição Inválida</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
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
        .nav-links a:hover, .nav-links a.ativo {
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
            border: 1px solid rgba(255, 255, 255, 0.18);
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
        .content { flex: 1; max-width: 820px; margin: 38px auto; padding: 0 24px; width: 100%; }
        .card-box { background-color: #ffffff; border-radius: 16px; padding: 36px; box-shadow: 0 12px 28px rgba(31, 56, 24, 0.08); border-top: 6px solid #c93b4b; }
        .card-box h1 { font-size: 25px; margin-bottom: 16px; }
        .alerta-erro { background-color: #fff1f2; border: 1px solid #fecdd3; border-left: 4px solid #c93b4b; color: #881337; padding: 18px; border-radius: 10px; font-weight: 700; }
        .alerta-erro a { color: #881337; display: inline-block; margin-top: 12px; margin-right: 14px; }
        .rodape { background-color: #579758; text-align: center; color: #ffffff; padding: 24px 20px; margin-top: auto; }
        .rodape h3 { font-size: 16px; margin-bottom: 6px; }
        .rodape h4 { font-size: 14px; font-weight: normal; margin: 3px 0; }
        .desenvolv { font-family: Georgia, 'Times New Roman', Times, serif; font-size: 13px; margin-top: 10px; opacity: 0.92; }

        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 12px; padding: 14px 20px; }
            .logo-farb-eco { height: 100px; }
            .nav-links { gap: 16px; flex-wrap: wrap; justify-content: center; }
        }
    </style>

    <link rel="icon" type="image/png" href="logo_farb_eco.png">
</head>
<body>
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
<main class="content">
    <div class="card-box">
        <h1>Requisição Inválida</h1>
        <div class="alerta-erro">
            A operação solicitada é inválida ou o registro não foi encontrado.
            <br>
            <a href="index.php">Voltar para a página inicial</a>
            <a href="<?php echo htmlspecialchars($destino_topo); ?>">Ir para o Painel de Acesso</a>
        </div>
    </div>
</main>
<footer id="contato" class="rodape">
    <h3>Contatos:</h3>
    <h4>Email: farbeco2026@gmail.com</h4>
    <h4 class="desenvolv">&copy; 2026 - FARB Eco | Desenvolvido por FARB Eco</h4>
</footer>
</body>
</html>