<?php
// CONECTAR COM BANCO DE DADOS - BD
$dsn = "mysql:host=localhost;dbname=farbeco;charset=utf8";
$usuario = "root";
$senha   = "Ra220906@";
$pdo = new PDO($dsn, $usuario, $senha);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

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
    <title>FARB Eco — Início</title>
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

        /* --- TOPO --- */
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

        /* --- CONTEÚDO PRINCIPAL --- */
        .content {
            flex: 1;
            max-width: 1180px;
            margin: 38px auto;
            padding: 0 24px;
            width: 100%;
        }

        .hero-section {
            background-color: #ffffff;
            border-radius: 18px;
            padding: 48px 42px;
            box-shadow: 0 14px 34px rgba(31, 56, 24, 0.09);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-top: 6px solid #579758;
            margin-bottom: 30px;
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 32px;
            align-items: center;
        }
        .hero-tag {
            display: inline-block;
            background-color: #f4fbe8;
            color: #366637;
            border: 1px solid #cce5a3;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 14px;
        }
        .hero-section h1 {
            font-size: 34px;
            line-height: 1.2;
            color: #1f3818;
            margin-bottom: 14px;
        }
        .hero-section p {
            font-size: 15.5px;
            color: #556750;
            margin-bottom: 24px;
        }
        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .btn-primario {
            display: inline-block;
            background-color: #579758;
            color: #ffffff;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            padding: 13px 24px;
            border-radius: 10px;
            box-shadow: 0 6px 14px rgba(87, 151, 88, 0.28);
            transition: background-color 0.22s ease, transform 0.18s ease;
        }
        .btn-primario:hover {
            background-color: #437744;
            transform: translateY(-1px);
        }
        .btn-secundario {
            display: inline-block;
            background-color: #f4fbe8;
            color: #26421e;
            border: 1.5px solid #b8d988;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            padding: 12px 22px;
            border-radius: 10px;
            transition: background-color 0.22s ease;
        }
        .btn-secundario:hover {
            background-color: #e7f6d0;
        }

        .hero-resumo {
            background-color: #f9fdf2;
            border: 1px solid #d7ebb9;
            border-radius: 14px;
            padding: 26px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .resumo-item {
            padding-bottom: 14px;
            border-bottom: 1px solid #e3f0cf;
        }
        .resumo-item:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }
        .resumo-item strong {
            display: block;
            font-size: 15px;
            color: #1f3818;
            margin-bottom: 3px;
        }
        .resumo-item span {
            font-size: 13.5px;
            color: #5b6d55;
        }

        .sobre-bloco {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 36px 40px;
            box-shadow: 0 12px 28px rgba(31, 56, 24, 0.08);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-left: 5px solid #579758;
            margin-bottom: 30px;
        }
        .sobre-bloco h2 {
            font-size: 24px;
            color: #1f3818;
            margin-bottom: 14px;
        }
        .sobre-bloco p {
            font-size: 15px;
            color: #4f614a;
            margin-bottom: 14px;
            text-align: justify;
        }
        .sobre-bloco p:last-child {
            margin-bottom: 0;
        }
        .sobre-links {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            margin-top: 10px;
        }
        .sobre-link {
            color: #366637;
            font-weight: 700;
            text-decoration: none;
        }
        .sobre-link:hover {
            text-decoration: underline;
        }

        .pilares-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 22px;
        }
        .pilar-card {
            background-color: #ffffff;
            border-radius: 14px;
            padding: 26px 28px;
            box-shadow: 0 8px 20px rgba(31, 56, 24, 0.06);
            border: 1px solid rgba(87, 151, 88, 0.16);
            border-top: 4px solid #579758;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .pilar-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(31, 56, 24, 0.11);
        }
        .pilar-card h3 {
            font-size: 18px;
            color: #1f3818;
        }
        .pilar-card p {
            font-size: 14px;
            color: #5b6d55;
        }
        .pilar-link {
            margin-top: auto;
            padding-top: 6px;
            color: #366637;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }
        .pilar-link:hover {
            text-decoration: underline;
        }

        /* --- RODAPÉ --- */
        .rodape {
            background-color: #579758;
            text-align: center;
            color: #ffffff;
            padding: 24px 20px;
            margin-top: auto;
        }
        .rodape h3 { font-size: 16px; margin-bottom: 6px; }
        .rodape h4 { font-size: 14px; font-weight: normal; margin: 3px 0; }
        .desenvolv { font-family: Georgia, 'Times New Roman', Times, serif; font-size: 13px; margin-top: 10px; opacity: 0.92; }

        @media (max-width: 900px) {
            .hero-section { grid-template-columns: 1fr; padding: 34px 24px; }
        }
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 12px; padding: 14px 20px; }
            .logo-farb-eco { height: 100px; }
            .nav-links { gap: 16px; flex-wrap: wrap; justify-content: center; }
            .sobre-bloco { padding: 26px 22px; }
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
        <li><a href="index.php" class="ativo">Início</a></li>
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
    <section class="hero-section">
        <div>
            <span class="hero-tag">Projeto de Conclusão de Curso</span>
            <h1>Irrigação inteligente e sustentável com o FARB Eco</h1>
            <p>Plataforma integrada de monitoramento e automação de rega pensada para manter suas plantas saudáveis com precisão hídrica e zero desperdício de água.</p>
        </div>
        <div class="hero-resumo">
            <div class="resumo-item">
                <strong>Controle de Umidade</strong>
                <span>Leitura contínua do solo para evitar rega em excesso ou falta d'água.</span>
            </div>
            <div class="resumo-item">
                <strong>Acionamento Automatizado</strong>
                <span>Resposta inteligente via módulo relé e bomba d'água no momento certo.</span>
            </div>
            <div class="resumo-item">
                <strong>Acesso Persistente</strong>
                <span>Conta vinculada ao banco de dados para gerenciar seu acesso com segurança.</span>
            </div>
        </div>
    </section>

    <section id="sobre" class="sobre-bloco">
        <h2>Sobre o FARB Eco</h2>
        <p>O <strong>FARB Eco</strong> une automação de baixo custo e consciência ambiental para facilitar o cuidado com plantas domésticas, hortas e jardins. Em vez de depender de horários fixos ou palpites manuais, o sistema avalia a condição real do solo antes de irrigar.</p>
        <p>A arquitetura combina sensores de umidade, microcontrolador, atuadores de irrigação e uma aplicação web em PHP e MySQL com navegação direta e identidade visual unificada.</p>
        <div class="sobre-links">
            <a href="sobre_projeto.php" class="sobre-link">Ler detalhes completos sobre o projeto →</a>
            <a href="informacao_plantas.php" class="sobre-link">Ver informações das plantas →</a>
            <a href="como_utilizar.php" class="sobre-link">Ver passo a passo de como utilizar →</a>
        </div>
    </section>

    <section class="pilares-grid">
        <div class="pilar-card">
            <h3>Informações das Plantas</h3>
            <p>Veja como solo, umidade ideal e leitura do sensor orientam a rega de cada cultivo.</p>
            <a href="informacao_plantas.php" class="pilar-link">Acessar informações das plantas →</a>
        </div>
        <div class="pilar-card">
            <h3>Como Utilizar</h3>
            <p>Confira o passo a passo de posicionamento, conexão, monitoramento e uso no dia a dia.</p>
            <a href="como_utilizar.php" class="pilar-link">Acessar guia de utilização →</a>
        </div>
        <div class="pilar-card">
            <h3>Sistema de Irrigação</h3>
            <p>Acompanhe a operação do sistema e gerencie o controle de irrigação e acesso.</p>
            <a href="irrigação.php" class="pilar-link">Ir para o sistema de irrigação →</a>
        </div>
    </section>
</main>

<footer id="contato" class="rodape">
    <h3>Contatos:</h3>
    <h4>Email: farbeco2026@gmail.com</h4>
    <h4 class="desenvolv">&copy; 2026 - FARB Eco | Desenvolvido por FARB Eco</h4>
</footer>

</body>
</html>