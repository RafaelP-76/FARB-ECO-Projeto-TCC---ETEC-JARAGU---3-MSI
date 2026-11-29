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
    <title>FARB Eco — Como Utilizar</title>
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

        .cabecalho-pagina {
            background-color: #ffffff;
            border-radius: 18px;
            padding: 36px 40px;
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
            margin-bottom: 10px;
        }
        .cabecalho-pagina p {
            font-size: 15.5px;
            color: #4f614a;
        }

        .passos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 22px;
            margin-bottom: 28px;
        }
        .passo-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 26px 28px;
            box-shadow: 0 10px 24px rgba(31, 56, 24, 0.07);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-top: 4px solid #579758;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .passo-numero {
            display: inline-block;
            width: fit-content;
            background-color: #f4fbe8;
            color: #366637;
            border: 1px solid #cce5a3;
            font-size: 12.5px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
        }
        .passo-card h2 {
            font-size: 19px;
            color: #1f3818;
        }
        .passo-card p {
            font-size: 14.5px;
            color: #4f614a;
        }

        .uso-bloco {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 32px 36px;
            box-shadow: 0 12px 28px rgba(31, 56, 24, 0.08);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-left: 5px solid #579758;
        }
        .uso-bloco h2 {
            font-size: 22px;
            color: #1f3818;
            margin-bottom: 14px;
        }
        .uso-lista {
            margin-left: 20px;
            margin-bottom: 18px;
            color: #4f614a;
            font-size: 15px;
        }
        .uso-lista li {
            margin-bottom: 8px;
        }
        .uso-lista strong {
            color: #26421e;
        }
        .acoes-links {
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
            .navbar { flex-direction: column; gap: 12px; padding: 14px 20px; }
            .logo-farb-eco { height: 100px; }
            .nav-links { gap: 16px; flex-wrap: wrap; justify-content: center; }
            .cabecalho-pagina, .uso-bloco { padding: 26px 22px; }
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
        <li><a href="como_utilizar.php" class="ativo">Como Utilizar</a></li>
        <li><a href="contato.php">Contato</a></li>
    </ul>

    <a href="<?php echo $destino_topo; ?>" class="user-nav">
        <img src="user_login.png" alt="Usuário" class="img">
        <span><?php echo htmlspecialchars($nome_topo); ?></span>
    </a>
</header>

<main class="content">
    <section class="cabecalho-pagina">
        <span class="tag">Guia Prático</span>
        <h1>Como o Projeto FARB Eco Vai Ser Utilizado</h1>
        <p>Veja o passo a passo de uso para posicionar os componentes, conectar à rede do sistema, acompanhar a umidade e operar a irrigação de forma simples.</p>
    </section>

    <section class="passos-grid">
        <article class="passo-card">
            <span class="passo-numero">Passo 1</span>
            <h2>Posicionamento no Solo</h2>
            <p>Insira o sensor de umidade na terra próxima à raiz da planta e posicione a bomba d'água com reservatório e mangueira direcionada ao vaso ou canteiro.</p>
        </article>

        <article class="passo-card">
            <span class="passo-numero">Passo 2</span>
            <h2>Energia e Rede Local</h2>
            <p>Ligue o módulo de controle, conecte o dispositivo de acesso à rede Wi-Fi gerada pelo sistema e abra o endereço local (ex.: <code>http://192.168.4.1</code>) ou o painel web.</p>
        </article>

        <article class="passo-card">
            <span class="passo-numero">Passo 3</span>
            <h2>Monitoramento e Rega</h2>
            <p>Acompanhe a leitura de umidade em tempo real e utilize os modos automático, manual ou temporizado para acionar ou desligar a bomba conforme a necessidade.</p>
        </article>

        <article class="passo-card">
            <span class="passo-numero">Passo 4</span>
            <h2>Gestão no Sistema Web</h2>
            <p>Acesse o painel com sua conta para organizar as informações do projeto, consultar o histórico de uso e gerenciar as plantas cadastradas no banco de dados.</p>
        </article>
    </section>

    <section class="uso-bloco">
        <h2>Cenários de uso e boas práticas</h2>
        <ul class="uso-lista">
            <li><strong>Modo automático:</strong> Ideal para rotina contínua, deixando o sensor avaliar a umidade da terra e acionar a bomba quando o solo atingir o nível seco configurado.</li>
            <li><strong>Modo manual ou temporizado:</strong> Indicado para testes de bancada, demonstrações ou regas pontuais por tempo determinado, evitando manter a bomba ligada sem necessidade.</li>
            <li><strong>Cuidados com os componentes:</strong> Mantenha conexões elétricas, relé e fonte protegidos contra respingos de água durante o abastecimento do reservatório e a rega.</li>
        </ul>
    </section>
</main>

<footer id="contato" class="rodape">
    <h3>Contatos:</h3>
    <h4>Email: farbeco2026@gmail.com</h4>
    <h4 class="desenvolv">&copy; 2026 - FARB Eco | Desenvolvido por FARB Eco</h4>
</footer>

</body>
</html>