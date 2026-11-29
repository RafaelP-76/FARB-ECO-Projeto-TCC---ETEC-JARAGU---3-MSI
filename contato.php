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

$erro_contato = "";
$sucesso_contato = "";
$nome_contato = isset($_SESSION["nome"]) ? trim($_SESSION["nome"]) : "";
$email_contato = isset($_SESSION["email"]) ? trim($_SESSION["email"]) : "";
$assunto_contato = "";
$mensagem_contato = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_contato     = trim($_POST["nome"] ?? "");
    $email_contato    = trim($_POST["email"] ?? "");
    $assunto_contato  = trim($_POST["assunto"] ?? "");
    $mensagem_contato = trim($_POST["mensagem"] ?? "");

    if (empty($nome_contato) || empty($email_contato) || empty($assunto_contato) || empty($mensagem_contato)) {
        $erro_contato = "Preencha todos os campos para enviar sua mensagem.";
    } elseif (!filter_var($email_contato, FILTER_VALIDATE_EMAIL)) {
        $erro_contato = "Digite um e-mail válido.";
    } else {
        $sucesso_contato = "Mensagem enviada com sucesso! A equipe do FARB Eco responderá pelo e-mail farbeco2026@gmail.com ou pelo endereço informado.";
        $assunto_contato = "";
        $mensagem_contato = "";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FARB Eco — Contato</title>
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

        .contato-grid {
            display: grid;
            grid-template-columns: 1fr 1.35fr;
            gap: 24px;
            align-items: start;
        }

        .info-card, .form-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 32px 34px;
            box-shadow: 0 12px 28px rgba(31, 56, 24, 0.08);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-top: 4px solid #579758;
        }
        .info-card h2, .form-card h2 {
            font-size: 21px;
            color: #1f3818;
            margin-bottom: 14px;
        }
        .info-card p {
            font-size: 14.5px;
            color: #4f614a;
            margin-bottom: 18px;
        }
        .info-lista {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .info-item {
            background-color: #f9fdf2;
            border: 1px solid #d7ebb9;
            border-radius: 12px;
            padding: 14px 16px;
        }
        .info-item strong {
            display: block;
            font-size: 14px;
            color: #1f3818;
            margin-bottom: 2px;
        }
        .info-item span {
            font-size: 14px;
            color: #4f614a;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group.full {
            grid-column: 1 / -1;
        }
        label {
            font-size: 13.5px;
            font-weight: 700;
            color: #26421e;
            margin-bottom: 6px;
        }
        input, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #d4dfd0;
            border-radius: 10px;
            background-color: #fbfdf8;
            font-family: inherit;
            font-size: 14.5px;
            color: #1f3818;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }
        textarea {
            min-height: 130px;
            resize: vertical;
        }
        input:focus, textarea:focus {
            background-color: #ffffff;
            border-color: #579758;
            box-shadow: 0 0 0 4px rgba(87, 151, 88, 0.16);
        }

        .btn-submit {
            grid-column: 1 / -1;
            margin-top: 6px;
            background-color: #579758;
            color: #ffffff;
            font-family: inherit;
            font-size: 15.5px;
            font-weight: 700;
            padding: 13px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 6px 14px rgba(87, 151, 88, 0.28);
            transition: background-color 0.22s ease, transform 0.18s ease;
        }
        .btn-submit:hover {
            background-color: #437744;
            transform: translateY(-1px);
        }

        .alert-erro {
            background-color: #fff1f2;
            color: #9f1239;
            border: 1px solid #fecdd3;
            border-left: 4px solid #e11d48;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
            font-weight: 700;
        }
        .alert-sucesso {
            background-color: #f2fbf0;
            color: #1e5628;
            border: 1px solid #bce3b5;
            border-left: 4px solid #579758;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
            font-weight: 700;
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
            .contato-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 12px; padding: 14px 20px; }
            .logo-farb-eco { height: 100px; }
            .nav-links { gap: 16px; flex-wrap: wrap; justify-content: center; }
            .cabecalho-pagina, .info-card, .form-card { padding: 26px 22px; }
            .form-grid { grid-template-columns: 1fr; }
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
        <li><a href="contato.php" class="ativo">Contato</a></li>
    </ul>

    <a href="<?php echo $destino_topo; ?>" class="user-nav">
        <img src="user_login.png" alt="Usuário" class="img">
        <span><?php echo htmlspecialchars($nome_topo); ?></span>
    </a>
</header>

<main class="content">
    <section class="cabecalho-pagina">
        <span class="tag">Atendimento e Suporte</span>
        <h1>Contato — FARB Eco</h1>
        <p>Fale com a equipe do projeto FARB Eco para tirar dúvidas, enviar sugestões ou obter suporte sobre o sistema de irrigação.</p>
    </section>

    <section class="contato-grid">
        <div class="info-card">
            <h2>Canais de Contato</h2>
            <p>Entre em contato pelos canais oficiais do FARB Eco ou utilize o formulário ao lado.</p>

            <div class="info-lista">
                <div class="info-item">
                    <strong>E-mail</strong>
                    <span>farbeco2026@gmail.com</span>
                </div>
                <div class="info-item">
                    <strong>Telefone</strong>
                    <span>(11) xxxx-xxxxx</span>
                </div>
                <div class="info-item">
                    <strong>Projeto</strong>
                    <span>FARB Eco — Irrigação Inteligente e Sustentável</span>
                </div>
            </div>
        </div>

        <div class="form-card">
            <h2>Enviar Mensagem</h2>

            <?php if (!empty($erro_contato)): ?>
                <div class="alert-erro"><?php echo htmlspecialchars($erro_contato); ?></div>
            <?php endif; ?>

            <?php if (!empty($sucesso_contato)): ?>
                <div class="alert-sucesso"><?php echo htmlspecialchars($sucesso_contato); ?></div>
            <?php endif; ?>

            <form method="post" action="contato.php">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nome">Nome</label>
                        <input type="text" name="nome" id="nome" placeholder="Seu nome" value="<?php echo htmlspecialchars($nome_contato); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" name="email" id="email" placeholder="seuemail@exemplo.com" value="<?php echo htmlspecialchars($email_contato); ?>" required>
                    </div>

                    <div class="form-group full">
                        <label for="assunto">Assunto</label>
                        <input type="text" name="assunto" id="assunto" placeholder="Ex.: Dúvida sobre sensores, conta ou irrigação" value="<?php echo htmlspecialchars($assunto_contato); ?>" required>
                    </div>

                    <div class="form-group full">
                        <label for="mensagem">Mensagem</label>
                        <textarea name="mensagem" id="mensagem" placeholder="Escreva sua mensagem..." required><?php echo htmlspecialchars($mensagem_contato); ?></textarea>
                    </div>

                    <button type="submit" class="btn-submit">Enviar Mensagem</button>
                </div>
            </form>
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