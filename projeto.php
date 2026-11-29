<?php
//CONECTAR COM BANCO DE DADOS - BD
$dsn = "mysql:host=localhost;dbname=farbeco;charset=utf8";
$usuario = "root";   // ajuste conforme xampp
$senha   = "Ra220906@";       // ajuste conforme xampp
$pdo = new PDO("mysql:host=localhost;dbname=farbeco;charset=utf8", "root", "Ra220906@");

session_start(); // Inicia a sessão
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FARB Eco - Sistema de Irrigação</title>
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #E3F5C4;
            font-family: 'Trebuchet MS', Arial, sans-serif;
            color: #2e4d25;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- BARRA DE NAVEGAÇÃO HORIZONTAL (MENU SUPERIOR) --- */
        .navbar {
            background-color: #579758;
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .navbar .logo {
            font-size: 24px;
            font-weight: bold;
            color: white;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 25px;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            transition: color 0.3s, border-bottom 0.3s;
            padding: 5px 0;
        }

        .nav-links a:hover {
            color: #d8f5b4;
            border-bottom: 2px solid #d8f5b4;
        }

        /* Usuário / Login no Menu */
        .user-nav {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: white;
            background-color: #437744;
            padding: 6px 14px;
            border-radius: 20px;
            transition: background 0.3s;
        }

        .user-nav:hover {
            background-color: #3b6b3c;
        }

        .user-nav img.img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }

        .user-nav span {
            font-size: 14px;
            font-weight: bold;
        }

        /* --- CONTEÚDO DA PÁGINA --- */
        .content {
            flex: 1;
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
            width: 100%;
        }

        .hero-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            text-align: center;
            border-top: 5px solid #579758;
        }

        .hero-box h1 {
            font-size: 26px;
            color: #2e4d25;
            margin-bottom: 10px;
        }

        .hero-box p {
            font-size: 15px;
            color: #555;
            line-height: 1.5;
            max-width: 750px;
            margin: 0 auto;
        }

        .section-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            border-left: 5px solid #579758;
        }

        .section-box h2 {
            font-size: 20px;
            color: #2e4d25;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-box p {
            font-size: 14.5px;
            color: #444;
            line-height: 1.6;
            margin-bottom: 12px;
        }

        /* --- GRIDS DE INFORMAÇÃO --- */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .info-card {
            background-color: #f9fdf2;
            border: 1px solid #d5ebb2;
            border-radius: 8px;
            padding: 18px;
        }

        .info-card h3 {
            font-size: 16px;
            color: #2e4d25;
            margin-bottom: 6px;
        }

        .info-card p {
            font-size: 13.5px;
            color: #555;
            line-height: 1.4;
            margin-bottom: 0;
        }

        /* --- LISTAS --- */
        .compact-list {
            list-style: none;
            padding: 0;
        }

        .compact-list li {
            position: relative;
            padding-left: 25px;
            margin-bottom: 10px;
            font-size: 14.5px;
            color: #444;
            line-height: 1.5;
        }

        .compact-list li::before {
            content: "🔹";
            position: absolute;
            left: 0;
            top: 0;
            font-size: 12px;
        }

        .cta-container {
            text-align: center;
            margin-top: 20px;
        }

        .btn-sistema {
            display: inline-block;
            background-color: #579758;
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 14.5px;
            padding: 10px 24px;
            border-radius: 6px;
            transition: background-color 0.3s;
        }

        .btn-sistema:hover {
            background-color: #437744;
        }

        /* --- RODAPÉ --- */
        .rodape {
            background-color: #579758;
            text-align: center;
            color: white;
            padding: 20px;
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
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 12px;
                padding: 15px;
            }

            .nav-links {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>



</head>
<body>

<!-- BARRA DE MENU HORIZONTAL -->
<header class="navbar">
    <div class="logo">
        🌿 FARB Eco
    </div>

    <ul class="nav-links">
        <li><a href="index.php">Início</a></li>
        <li><a href="projeto.php">Sobre o Projeto</a></li>
        <li><a href="irrigação.php">Sistema de Irrigação</a></li>
        <li><a href="contato.php">Contato</a></li>
    </ul>

    <a href="painel_acesso.php" class="user-nav">
        <img src="user_login.png" alt="Usuário" class="img">
        <span><?php echo isset($_SESSION["nome"]) ? htmlspecialchars($_SESSION["nome"]) : "Cadastro / Login"; ?></span>
    </a>
</header>

<!-- CONTEÚDO PRINCIPAL -->
<main class="content">

    <!-- BANNER -->
    <section class="hero-box">
        <h1>💧 Sistema de Irrigação Automatizada</h1>
        <p>Visão técnica e orientativa sobre o funcionamento do hardware e a gestão de dados no ecossistema FARB Eco.</p>
    </section>

    <!-- ESPECIFICAÇÕES TÉCNICAS -->
    <section class="section-box">
        <h2>⚡ Especificações Técnicas e Funcionamento</h2>
        <p>
            O sistema opera por meio de uma malha fechada de feedback entre sensores físicos e atuadores. A eletrônica de baixo custo permite monitorar e regular a umidade do solo com alta precisão, evitando o desperdício de água.
        </p>

        <div class="info-grid">
            <div class="info-card">
                <h3>🔍 Sensoriamento</h3>
                <p>Sensores capacitivos ou resistivos fixados na terra medem a condutividade elétrica influenciada pelo teor de água.</p>
            </div>

            <div class="info-card">
                <h3>🧠 Processamento</h3>
                <p>O microcontrolador interpreta os sinais analógicos e executa a rotina lógica programada para o tipo de solo cadastrado.</p>
            </div>

            <div class="info-card">
                <h3>⚡ Acionamento (Relé)</h3>
                <p>O módulo relé isola eletricamente o circuito de controle da bomba, garantindo segurança na ativação do fluxo de água.</p>
            </div>

            <div class="info-card">
                <h3>📊 Gestão Web (CRUD)</h3>
                <p>O painel em PHP/MySQL armazena e exibe o mapeamento das plantas e seus respectivos códigos de produto vinculados.</p>
            </div>
        </div>
    </section>

    <!-- DIRETRIZES DE USO -->
    <section class="section-box">
        <h2>📋 Diretrizes de Operação no Sistema</h2>
        <p>Para garantir a harmonia entre o hardware físico e o painel de gerenciamento, observe as recomendações abaixo:</p>

        <ul class="compact-list">
            <li><strong>Calibração do Sensor:</strong> Posicione o sensor na zona radicular (raízes) da planta para obter leituras hídricas reais.</li>
            <li><strong>Mapeamento por Código:</strong> Certifique-se de que o <em>Código do Produto</em> cadastrado no sistema web corresponda exatamente ao dispositivo físico instalado.</li>
            <li><strong>Registro de Solos:</strong> Detalhe as propriedades do solo no painel para facilitar o controle agronômico e histórico das espécies.</li>
            <li><strong>Manutenção Preventiva:</strong> Limpe periodicamente os terminais do sensor de umidade para evitar oxidação e garantir leituras precisas.</li>
        </ul>

        <div class="cta-container">
            <a href="index.php" class="btn-sistema">Gerenciar Minhas Plantas</a>
        </div>
    </section>

</main>

<!-- RODAPÉ -->
<footer id="contato" class="rodape">
    <h3>Contatos:</h3>
    <h4>Telefone: (11) xxxx-xxxxx</h4>
    <h4>Email: farbeco2026@gmail.com</h4>

    <h4 class="desenvolv">&copy; 2026 - FARB ECO | Desenvolvido por FARB Eco</h4>
</footer>

</body>
</html>