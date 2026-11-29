<?php
// CONECTAR COM BANCO DE DADOS - BD
$dsn = "mysql:host=localhost;dbname=farbeco;charset=utf8";
$usuario = "root";
$senha   = "Ra220906@";
$pdo = new PDO("mysql:host=localhost;dbname=farbeco;charset=utf8", "root", "Ra220906@");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET["sair"]) && $_GET["sair"] == "1") {
    header("location: logout.php");
    exit();
}

if (!isset($_SESSION["email"]) || empty($_SESSION["email"])) {
    header("location: painel_acesso.php");
    exit();
}

$aviso = "";
$erro_perfil = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["salvar_dados"])) {
    $novo_nome     = trim($_POST["nome"] ?? "");
    $novo_cpf      = trim($_POST["cpf"] ?? "");
    $novo_telefone = trim($_POST["telefone"] ?? "");
    $email_sessao  = $_SESSION["email"];

    if (empty($novo_nome) || empty($novo_cpf) || empty($novo_telefone)) {
        $erro_perfil = "Preencha nome, CPF e telefone para salvar as alterações.";
    } else {
        $upd = $pdo->prepare(
            "UPDATE cadastro SET nome = :nome, cpf = :cpf, telefone = :telefone WHERE email = :email"
        );
        $upd->bindParam(":nome", $novo_nome);
        $upd->bindParam(":cpf", $novo_cpf);
        $upd->bindParam(":telefone", $novo_telefone);
        $upd->bindParam(":email", $email_sessao);
        $upd->execute();

        $_SESSION["nome"]     = $novo_nome;
        $_SESSION["cpf"]      = $novo_cpf;
        $_SESSION["telefone"] = $novo_telefone;
        $aviso = "Dados da conta atualizados e salvos com sucesso.";
    }
}

$stmt = $pdo->prepare("SELECT id, nome, cpf, telefone, email, criado_em FROM cadastro WHERE email = :email LIMIT 1");
$stmt->bindParam(":email", $_SESSION["email"]);
$stmt->execute();
$dados = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dados) {
    session_unset();
    session_destroy();
    header("location: painel_acesso.php");
    exit();
}

$total_plantas = 0;
try {
    $stmtCount = $pdo->query("SELECT COUNT(*) AS total FROM plantas");
    $rowCount = $stmtCount->fetch(PDO::FETCH_ASSOC);
    $total_plantas = (int)($rowCount["total"] ?? 0);
} catch (PDOException $e) {
    $total_plantas = 0;
}

$data_formatada = !empty($dados["criado_em"])
    ? date("d/m/Y H:i", strtotime($dados["criado_em"]))
    : "Ativo";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FARB Eco — Minha Conta</title>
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

        .user-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-nav {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #ffffff;
            background-color: #437744;
            padding: 6px 15px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .user-nav img.img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ffffff;
        }
        .btn-sair {
            background-color: #c93b4b;
            color: #ffffff;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13.5px;
            font-weight: 700;
            transition: background-color 0.22s ease;
        }
        .btn-sair:hover {
            background-color: #a92d3b;
        }

        .content {
            flex: 1;
            max-width: 1180px;
            margin: 38px auto;
            padding: 0 24px;
            width: 100%;
        }

        .banner-topo {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 34px 38px;
            box-shadow: 0 12px 28px rgba(31, 56, 24, 0.08);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-top: 6px solid #579758;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }
        .banner-topo h1 {
            font-size: 28px;
            color: #1f3818;
            margin-bottom: 6px;
        }
        .banner-topo p {
            font-size: 15px;
            color: #5b6d55;
        }
        .pill-conta {
            background-color: #f4fbe8;
            color: #26421e;
            border: 1px solid #cce5a3;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
        }

        .resumo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }
        .resumo-card {
            background-color: #ffffff;
            border-radius: 14px;
            padding: 20px 22px;
            box-shadow: 0 8px 20px rgba(31, 56, 24, 0.06);
            border: 1px solid rgba(87, 151, 88, 0.16);
            border-top: 4px solid #579758;
        }
        .resumo-card span {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #6a7d64;
            margin-bottom: 5px;
        }
        .resumo-card strong {
            font-size: 17px;
            color: #1f3818;
        }

        .alert-ok {
            background-color: #edf9e5;
            color: #1e4d1b;
            border: 1px solid #b9e29c;
            border-left: 4px solid #579758;
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 14px;
            font-weight: 700;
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

        .grid-conta {
            display: grid;
            grid-template-columns: 1fr 1.25fr;
            gap: 26px;
            align-items: start;
            margin-bottom: 30px;
        }
        .panel-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 12px 28px rgba(31, 56, 24, 0.08);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-left: 5px solid #579758;
        }
        .panel-card h2 {
            font-size: 20px;
            color: #1f3818;
            padding-bottom: 12px;
            margin-bottom: 20px;
            border-bottom: 1px solid #edf2ea;
        }

        .info-lista {
            list-style: none;
        }
        .info-lista li {
            padding: 13px 0;
            border-bottom: 1px solid #f2f6ef;
        }
        .info-lista li:last-child {
            border-bottom: none;
        }
        .info-lista span {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #6a7d64;
            margin-bottom: 3px;
        }
        .info-lista strong {
            font-size: 15.5px;
            color: #1f3818;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 16px;
        }
        label {
            font-size: 13.5px;
            font-weight: 700;
            color: #26421e;
            margin-bottom: 6px;
        }
        input {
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
        input:focus {
            background-color: #ffffff;
            border-color: #579758;
            box-shadow: 0 0 0 4px rgba(87, 151, 88, 0.16);
        }

        .btn-salvar {
            background-color: #579758;
            color: #ffffff;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            padding: 13px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            box-shadow: 0 6px 14px rgba(87, 151, 88, 0.26);
            transition: background-color 0.22s ease, transform 0.18s ease;
        }
        .btn-salvar:hover {
            background-color: #437744;
            transform: translateY(-1px);
        }

        /* --- BLOCO GRANDE NA PARTE DE BAIXO: ADICIONAR PLANTA E MONITORAR --- */
        .central-hub {
            background-color: #ffffff;
            border-radius: 18px;
            padding: 36px 38px;
            box-shadow: 0 14px 32px rgba(31, 56, 24, 0.09);
            border: 1px solid rgba(87, 151, 88, 0.2);
            border-top: 6px solid #579758;
        }
        .hub-topo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 24px;
        }
        .hub-topo h2 {
            font-size: 24px;
            color: #1f3818;
            margin-bottom: 4px;
        }
        .hub-topo p {
            font-size: 14.5px;
            color: #5b6d55;
        }

        .hub-tabs-nav {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 26px;
        }
        .hub-tab-btn {
            background-color: #f4fbe8;
            color: #26421e;
            border: 2px solid #cbe4a4;
            border-radius: 14px;
            padding: 16px 20px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            transition: all 0.2s ease;
        }
        .hub-tab-btn:hover {
            background-color: #e6f5cf;
        }
        .hub-tab-btn.ativa {
            background-color: #579758;
            color: #ffffff;
            border-color: #579758;
            box-shadow: 0 8px 18px rgba(87, 151, 88, 0.26);
        }

        .hub-panel {
            display: none;
            background-color: #f9fdf2;
            border: 1px solid #d5ebb2;
            border-radius: 16px;
            padding: 30px;
        }
        .hub-panel.ativa {
            display: block;
        }
        .hub-acao-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 24px;
        }
        .hub-acao-texto {
            max-width: 680px;
        }
        .hub-acao-texto h3 {
            font-size: 21px;
            color: #1f3818;
            margin-bottom: 8px;
        }
        .hub-acao-texto p {
            font-size: 15px;
            color: #4f614a;
        }
        .btn-hub {
            display: inline-block;
            background-color: #579758;
            color: #ffffff;
            text-decoration: none;
            font-size: 15.5px;
            font-weight: 700;
            padding: 15px 28px;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(87, 151, 88, 0.28);
            transition: background-color 0.2s ease, transform 0.2s ease;
            white-space: nowrap;
        }
        .btn-hub:hover {
            background-color: #437744;
            transform: translateY(-2px);
        }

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

        @media (max-width: 860px) {
            .grid-conta { grid-template-columns: 1fr; }
            .hub-tabs-nav { grid-template-columns: 1fr; }
            .navbar { flex-direction: column; gap: 12px; padding: 14px 20px; }
            .logo-farb-eco { height: 100px; }
            .nav-links { gap: 16px; flex-wrap: wrap; justify-content: center; }
            .banner-topo, .panel-card, .central-hub, .hub-panel { padding: 24px 20px; }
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

    <div class="user-actions">
        <a href="pos_acesso.php" class="user-nav">
            <img src="user_login.png" alt="Usuário" class="img">
            <span><?php echo htmlspecialchars($dados["nome"]); ?></span>
        </a>
        <a href="logogout.php" class="btn-sair">Sair</a>
    </div>
</header>

<main class="content">

    <?php if (!empty($aviso)): ?>
        <div class="alert-ok"><?php echo htmlspecialchars($aviso); ?></div>
    <?php endif; ?>

    <section class="banner-topo">
        <div>
            <h1>Minha Conta — <?php echo htmlspecialchars($dados["nome"]); ?></h1>
            <p>Gerencie seus dados e use o painel abaixo para adicionar plantas ou monitorar a rega.</p>
        </div>
        <div class="pill-conta">
            <?php echo htmlspecialchars($dados["email"]); ?>
        </div>
    </section>

    <section class="resumo-grid">
        <div class="resumo-card">
            <span>Status da Conta</span>
            <strong>Conectado</strong>
        </div>
        <div class="resumo-card">
            <span>Plantas Cadastradas</span>
            <strong><?php echo $total_plantas; ?></strong>
        </div>
        <div class="resumo-card">
            <span>Membro Desde</span>
            <strong><?php echo htmlspecialchars($data_formatada); ?></strong>
        </div>
    </section>

    <div class="grid-conta">
        <section class="panel-card">
            <h2>Dados da Conta</h2>
            <ul class="info-lista">
                <li>
                    <span>Nome Completo</span>
                    <strong><?php echo htmlspecialchars($dados["nome"]); ?></strong>
                </li>
                <li>
                    <span>CPF</span>
                    <strong><?php echo htmlspecialchars($dados["cpf"]); ?></strong>
                </li>
                <li>
                    <span>Telefone</span>
                    <strong><?php echo htmlspecialchars($dados["telefone"]); ?></strong>
                </li>
                <li>
                    <span>E-mail</span>
                    <strong><?php echo htmlspecialchars($dados["email"]); ?></strong>
                </li>
            </ul>
        </section>

        <section class="panel-card">
            <h2>Editar Informações</h2>

            <?php if (!empty($erro_perfil)): ?>
                <div class="alert-erro"><?php echo htmlspecialchars($erro_perfil); ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="nome">Nome completo</label>
                    <input type="text" name="nome" id="nome" value="<?php echo htmlspecialchars($dados["nome"]); ?>" required>
                </div>

                <div class="form-group">
                    <label for="cpf">CPF</label>
                    <input type="text" name="cpf" id="cpf" value="<?php echo htmlspecialchars($dados["cpf"]); ?>" required>
                </div>

                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input type="text" name="telefone" id="telefone" value="<?php echo htmlspecialchars($dados["telefone"]); ?>" required>
                </div>

                <button type="submit" name="salvar_dados" class="btn-salvar">Salvar Alterações</button>
            </form>
        </section>
    </div>

    <section class="central-hub" aria-label="Ações principais da conta">
        <div class="hub-topo">
            <div>
                <h2>Central de Plantas e Rega</h2>
                <p>Escolha uma aba para cadastrar uma nova planta ou acessar o monitoramento de rega.</p>
            </div>
        </div>

        <div class="hub-tabs-nav" role="tablist">
            <button type="button" class="hub-tab-btn ativa" data-hub="hub-adicionar">Adicionar Planta</button>
            <button type="button" class="hub-tab-btn" data-hub="hub-monitorar">Monitorar</button>
        </div>

        <div id="hub-adicionar" class="hub-panel ativa">
            <div class="hub-acao-box">
                <div class="hub-acao-texto">
                    <h3>Cadastrar Nova Planta</h3>
                    <p>Abra a tela de cadastro para registrar o nome da planta, o tipo de solo e o código do produto no sistema FARB Eco.</p>
                </div>
                <a href="adicionar_planta.php" class="btn-hub">Abrir Adicionar Planta</a>
            </div>
        </div>

        <div id="hub-monitorar" class="hub-panel">
            <div class="hub-acao-box">
                <div class="hub-acao-texto">
                    <h3>Monitorar Sistema e Rega</h3>
                    <p>Acesse o painel de irrigação para ver a explicação do sistema, conferir as fotos e acionar a rega das plantas cadastradas.</p>
                </div>
                <a href="regar_planta.php" class="btn-hub">Abrir Monitorar</a>
            </div>
        </div>
    </section>

</main>

<footer id="contato" class="rodape">
    <h3>Contatos:</h3>
    <h4>Email: farbeco2026@gmail.com</h4>
    <h4 class="desenvolv">&copy; 2026 - FARB Eco | Desenvolvido por FARB Eco</h4>
</footer>

<script>
    const hubBotoes = document.querySelectorAll('.hub-tab-btn');
    const hubPaineis = document.querySelectorAll('.hub-panel');

    hubBotoes.forEach(btn => {
        btn.addEventListener('click', () => {
            const alvo = btn.getAttribute('data-hub');
            hubBotoes.forEach(b => b.classList.remove('ativa'));
            hubPaineis.forEach(p => p.classList.remove('ativa'));
            btn.classList.add('ativa');
            document.getElementById(alvo).classList.add('ativa');
        });
    });
</script>

</body>
</html>