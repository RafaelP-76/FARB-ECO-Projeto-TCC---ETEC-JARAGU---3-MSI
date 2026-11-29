<?php
require_once "config.php";

$usuario_logado = (isset($_SESSION["nome"]) && !empty($_SESSION["nome"])) || (isset($_SESSION["email"]) && !empty($_SESSION["email"]));
$nome_topo = isset($_SESSION["nome"]) && !empty($_SESSION["nome"]) ? $_SESSION["nome"] : "Painel de Acesso";
$destino_topo = $usuario_logado ? "pos_acesso.php" : "painel_acesso.php";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FARB Eco — Sobre o Projeto</title>
    <link rel="icon" type="image/png" href="logo_farb_eco.png">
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
            padding: 15px 42px;
            box-shadow: 0 6px 18px rgba(24, 48, 22, 0.14);
        }
        .navbar .logo {
            font-size: 25px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.6px;
            text-decoration: none;
        }
        .nav-links {
            display: flex;
            list-style: none;
            gap: 28px;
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
        .logo-farb-eco {
            height: 70px;
            width: auto;
            display: block;
            object-fit: contain;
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

        .cabecalho-pagina {
            background-color: #ffffff;
            border-radius: 18px;
            padding: 38px 40px;
            box-shadow: 0 14px 34px rgba(31, 56, 24, 0.09);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-top: 6px solid #579758;
            margin-bottom: 28px;
        }
        .tag {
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
            margin-bottom: 12px;
        }
        .cabecalho-pagina h1 {
            font-size: 32px;
            color: #1f3818;
            margin-bottom: 12px;
        }
        .cabecalho-pagina p.resumo {
            font-size: 15.5px;
            color: #4f614a;
            text-align: justify;
        }

        .secao-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 32px 38px;
            box-shadow: 0 12px 28px rgba(31, 56, 24, 0.08);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-left: 5px solid #579758;
            margin-bottom: 26px;
        }
        .secao-card h2 {
            font-size: 22px;
            color: #1f3818;
            margin-bottom: 14px;
        }
        .secao-card p {
            font-size: 15px;
            color: #4f614a;
            margin-bottom: 12px;
            text-align: justify;
        }
        .secao-card p:last-child {
            margin-bottom: 0;
        }

        .etapas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-top: 16px;
        }
        .etapa-box {
            background-color: #f9fdf2;
            border: 1px solid #d7ebb9;
            border-radius: 14px;
            padding: 22px;
        }
        .etapa-box h3 {
            font-size: 17px;
            color: #26421e;
            margin-bottom: 8px;
        }
        .etapa-box p {
            font-size: 14px;
            color: #5b6d55;
            text-align: left;
            margin-bottom: 0;
        }

        .acoes-rodape-card {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }
        .btn-primario {
            display: inline-block;
            background-color: #579758;
            color: #ffffff;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            padding: 12px 22px;
            border-radius: 10px;
            transition: background-color 0.22s ease;
        }
        .btn-primario:hover {
            background-color: #437744;
        }
        .btn-secundario {
            display: inline-block;
            background-color: #f4fbe8;
            color: #26421e;
            border: 1.5px solid #b8d988;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            padding: 11px 20px;
            border-radius: 10px;
            transition: background-color 0.22s ease;
        }
        .btn-secundario:hover {
            background-color: #e7f6d0;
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

        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 12px; padding: 16px 20px; }
            .logo-farb-eco { height: 70px; }
            .nav-links { gap: 16px; flex-wrap: wrap; justify-content: center; }
            .cabecalho-pagina, .secao-card { padding: 26px 22px; }
        }
    </style>
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo-link">
        <img src="logo_farb_eco.png" alt="Logo FARB ECO" class="logo-farb-eco">
    </a>

    <ul class="nav-links">
        <li><a href="index.php">Início</a></li>
        <li><a href="sobre_projeto.php" class="ativo">Sobre o Projeto</a></li>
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
    <section class="cabecalho-pagina">
        <span class="tag">Entenda o FARB Eco</span>
        <h1>O que é o Projeto FARB Eco?</h1>
        <p class="resumo">O <strong>FARB Eco</strong> é um projeto de irrigação inteligente e sustentável que monitora a umidade do solo, aciona a bomba d'água de forma controlada por meio de um relé e centraliza o acompanhamento do sistema em uma aplicação web.</p>
    </section>

    <section class="secao-card">
        <h2>Por que o projeto foi criado?</h2>
        <p>O cuidado diário com plantas costuma falhar tanto pela falta de tempo quanto pelo uso de regas em horários fixos, sem considerar se a terra está seca ou já possui umidade suficiente. Regar demais pode prejudicar as raízes e desperdiçar água, enquanto regar de menos compromete o desenvolvimento da planta.</p>
        <p>O <strong>FARB Eco</strong> nasce com a proposta de tornar a irrigação mais precisa, econômica e acessível, aliando eletrônica embarcada, automação e interface web em uma solução prática.</p>
    </section>

    <section class="secao-card">
        <h2>Como o sistema funciona na prática</h2>
        <p>O funcionamento do sistema é dividido em etapas claras que conectam o ambiente físico ao painel web:</p>

        <div class="etapas-grid">
            <div class="etapa-box">
                <h3>1. Sensoriamento do Solo</h3>
                <p>O sensor de umidade lê a condição da terra e envia o sinal para o microcontrolador avaliar se há necessidade de água.</p>
            </div>
            <div class="etapa-box">
                <h3>2. Acionamento via Relé</h3>
                <p>Quando o solo está seco ou o comando manual é acionado, o módulo relé ativa a bomba d'água e indica o estado pelos LEDs.</p>
            </div>
            <div class="etapa-box">
                <h3>3. Painel Web e Dados</h3>
                <p>A aplicação em PHP e banco de dados gerencia o acesso, exibe informações do sistema e registra os eventos da operação.</p>
            </div>
        </div>
    </section>

    <section class="secao-card">
        <h2>Benefícios e aplicação</h2>
        <p>O projeto contribui para o uso consciente da água, facilita a rotina de manutenção de plantas em vasos, hortas ou espaços de cultivo e demonstra de forma concreta a integração entre hardware, rede e software.</p>


    </section>
</main>

<footer id="contato" class="rodape">
    <h3>Contatos:</h3>
   
    <h4>Email: farbeco2026@gmail.com</h4>
    <h4 class="desenvolv">&copy; 2026 - FARB Eco | Desenvolvido por FARB Eco</h4>
</footer>

</body>
</html>