<?php
require_once "config.php";

if (!isset($pdo) || !($pdo instanceof PDO)) {
    $pdo = new PDO(
        "mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USERNAME,
        DB_PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
}

$mensagem_status = "";
$tipo_alerta = "info";

// 1. Encerrar sessão (Logout)
if (isset($_GET["sair"]) && $_GET["sair"] === "1") {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            "",
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();
    header("Location: index.php");
    exit();
}

// 2. Processa requisição POST vinda de CADASTRO ou LOGIN (entrando direto no painel)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $modo_requisicao = strtolower(trim($_POST["modo"] ?? ""));
    $email_post = trim($_POST["email"] ?? "");
    $senha_post = (string)($_POST["senha"] ?? "");
    $tem_campos_cadastro = isset($_POST["nome"]) || isset($_POST["cpf"]) || isset($_POST["telefone"]);

    if ($modo_requisicao === "cadastro" || ($modo_requisicao !== "login" && $tem_campos_cadastro)) {
        $nome_post = trim($_POST["nome"] ?? "");
        $cpf_post = trim($_POST["cpf"] ?? "");
        $telefone_post = trim($_POST["telefone"] ?? "");

        if ($nome_post !== "" && $email_post !== "" && $senha_post !== "") {
            $stmtCheck = $pdo->prepare("SELECT id, nome, email, cpf, telefone FROM cadastro WHERE email = :email LIMIT 1");
            $stmtCheck->execute([":email" => $email_post]);
            $existente = $stmtCheck->fetch();

            if ($existente) {
                $_SESSION["nome"] = $existente["nome"];
                $_SESSION["email"] = $existente["email"];
                $_SESSION["cpf"] = $existente["cpf"] ?? $cpf_post;
                $_SESSION["telefone"] = $existente["telefone"] ?? $telefone_post;
                header("Location: painel_usuario.php?boas_vindas=cadastro");
                exit();
            }

            $senha_hash = password_hash($senha_post, PASSWORD_DEFAULT);
            $insert = $pdo->prepare(
                "INSERT INTO cadastro (nome, cpf, telefone, email, senha)
                 VALUES (:nome, :cpf, :telefone, :email, :senha)"
            );
            $insert->execute([
                ":nome" => $nome_post,
                ":cpf" => $cpf_post,
                ":telefone" => $telefone_post,
                ":email" => $email_post,
                ":senha" => $senha_hash
            ]);

            $_SESSION["nome"] = $nome_post;
            $_SESSION["cpf"] = $cpf_post;
            $_SESSION["telefone"] = $telefone_post;
            $_SESSION["email"] = $email_post;

            header("Location: painel_usuario.php?boas_vindas=cadastro");
            exit();
        } else {
            $mensagem_status = "Preencha nome, e-mail e senha para concluir o cadastro.";
            $tipo_alerta = "erro";
        }
    } else {
        if ($email_post !== "" && $senha_post !== "") {
            $stmtLogin = $pdo->prepare("SELECT * FROM cadastro WHERE email = :email LIMIT 1");
            $stmtLogin->execute([":email" => $email_post]);
            $usuario_bd = $stmtLogin->fetch();

            $senha_valida = false;
            if ($usuario_bd) {
                $senha_armazenada = (string)$usuario_bd["senha"];
                if (password_verify($senha_post, $senha_armazenada) || hash_equals($senha_armazenada, $senha_post)) {
                    $senha_valida = true;
                }
            }

            if ($usuario_bd && $senha_valida) {
                $_SESSION["nome"] = $usuario_bd["nome"];
                $_SESSION["email"] = $usuario_bd["email"];
                $_SESSION["cpf"] = $usuario_bd["cpf"] ?? "";
                $_SESSION["telefone"] = $usuario_bd["telefone"] ?? "";

                header("Location: painel_usuario.php?boas_vindas=login");
                exit();
            } else {
                $mensagem_status = "E-mail ou senha inválidos.";
                $tipo_alerta = "erro";
            }
        } else {
            $mensagem_status = "Informe seu e-mail e senha para entrar.";
            $tipo_alerta = "erro";
        }
    }
}

// 3. Garante que o usuário esteja autenticado antes de exibir o painel
if (!isset($_SESSION["email"]) || empty($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}

// 4. Excluir planta diretamente pelo painel se solicitado
if (isset($_GET["excluir_planta"]) && is_numeric($_GET["excluir_planta"])) {
    $id_excluir = (int)$_GET["excluir_planta"];
    $del = $pdo->prepare("DELETE FROM plantas WHERE id = :id");
    $del->execute([":id" => $id_excluir]);
    header("Location: painel_usuario.php?removido=1");
    exit();
}

// 5. Busca os dados do usuário logado na tabela 'cadastro'
$email_sessao = $_SESSION["email"];
$stmtUser = $pdo->prepare("SELECT * FROM cadastro WHERE email = :email LIMIT 1");
$stmtUser->execute([":email" => $email_sessao]);
$dados_usuario = $stmtUser->fetch();

$nome_exibicao = $dados_usuario["nome"] ?? ($_SESSION["nome"] ?? "Usuário");

// 6. Busca todas as plantas cadastradas no banco 'farbeco'
$stmtPlantas = $pdo->query("SELECT * FROM plantas ORDER BY id DESC");
$lista_plantas = $stmtPlantas ? $stmtPlantas->fetchAll() : [];
$total_plantas = count($lista_plantas);

if (isset($_GET["removido"])) {
    $mensagem_status = "Registro de planta removido com sucesso do banco de dados.";
    $tipo_alerta = "sucesso";
} elseif (isset($_GET["boas_vindas"]) && $_GET["boas_vindas"] === "cadastro") {
    $mensagem_status = "Cadastro concluído com sucesso! Seu painel já está pronto.";
    $tipo_alerta = "sucesso";
} elseif (isset($_GET["boas_vindas"]) && $_GET["boas_vindas"] === "login") {
    $mensagem_status = "Login realizado com sucesso! Bem-vindo de volta.";
    $tipo_alerta = "sucesso";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FARB Eco — Painel do Usuário</title>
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
            gap: 16px;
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
        .nav-links { display: flex; list-style: none; gap: 24px; align-items: center; flex-wrap: wrap; justify-content: center; }
        .nav-links a {
            color: rgba(255, 255, 255, 0.94);
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            padding: 6px 2px;
            border-bottom: 2px solid transparent;
            transition: all 0.22s ease;
            white-space: nowrap;
        }
        .nav-links a:hover, .nav-links a.ativo { color: #ffffff; border-bottom-color: #e9f9cf; }
        .user-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; justify-content: center; }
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
            border: 1px solid rgba(255, 255, 255, 0.22);
        }
        .user-nav img.img { width: 30px; height: 30px; border-radius: 50%; object-fit: cover; border: 2px solid #ffffff; }
        .btn-sair {
            background-color: #c93b4b;
            color: #ffffff;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13.5px;
            font-weight: 700;
        }
        .btn-sair:hover { background-color: #a92d3b; }
        .content { flex: 1; max-width: 1280px; margin: 36px auto; padding: 0 24px; width: 100%; }
        .alerta { padding: 14px 18px; border-radius: 12px; margin-bottom: 22px; font-size: 14.5px; font-weight: 700; }
        .alerta-sucesso { background-color: #f4fbe8; color: #26421e; border: 1px solid #b8d988; }
        .alerta-erro { background-color: #fdecea; color: #842029; border: 1px solid #f5c2c7; }
        .alerta-info { background-color: #ffffff; color: #1f3818; border: 1px solid rgba(87, 151, 88, 0.25); }
        .welcome-banner {
            background-color: #ffffff;
            padding: 36px 38px;
            border-radius: 18px;
            box-shadow: 0 14px 32px rgba(31, 56, 24, 0.08);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-top: 6px solid #579758;
            margin-bottom: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        .welcome-banner h1 { font-size: 30px; color: #1f3818; margin-bottom: 6px; }
        .welcome-banner p { font-size: 15px; color: #556750; }
        .btn-principal {
            display: inline-block;
            background-color: #579758;
            color: #ffffff;
            text-decoration: none;
            font-weight: 700;
            font-size: 14.5px;
            padding: 12px 22px;
            border-radius: 10px;
            box-shadow: 0 6px 14px rgba(87, 151, 88, 0.25);
        }
        .btn-principal:hover { background-color: #437744; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 28px; }
        .stat-card {
            background-color: #ffffff;
            padding: 24px 26px;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(31, 56, 24, 0.06);
            border: 1px solid rgba(87, 151, 88, 0.16);
            border-left: 5px solid #579758;
        }
        .stat-card span.label { font-size: 12.5px; text-transform: uppercase; letter-spacing: 0.7px; color: #5b6d55; font-weight: 700; display: block; margin-bottom: 6px; }
        .stat-card strong.valor { font-size: 26px; color: #1f3818; display: block; margin-bottom: 4px; }
        .stat-card p { font-size: 13.5px; color: #556750; }
        .main-grid { display: grid; grid-template-columns: minmax(280px, 1fr) minmax(360px, 2fr); gap: 24px; align-items: start; margin-bottom: 28px; }
        .section-box {
            background-color: #ffffff;
            padding: 30px 32px;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(31, 56, 24, 0.08);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-left: 5px solid #579758;
            min-width: 0;
        }
        .section-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e6f0d8; padding-bottom: 14px; margin-bottom: 18px; flex-wrap: wrap; gap: 10px; }
        .section-header h2 { font-size: 21px; color: #1f3818; }
        .perfil-lista { list-style: none; }
        .perfil-lista li { padding: 13px 0; border-bottom: 1px solid #f0f5e8; font-size: 14.5px; color: #4f614a; word-break: break-word; }
        .perfil-lista li:last-child { border-bottom: none; }
        .perfil-lista strong { color: #1f3818; display: block; font-size: 12px; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 3px; }
        .tabela-wrapper { overflow-x: auto; width: 100%; }
        table.tabela-plantas { width: 100%; border-collapse: collapse; text-align: left; min-width: 540px; }
        table.tabela-plantas th { background-color: #f4fbe8; color: #1f3818; padding: 12px 14px; font-size: 13.5px; border-bottom: 2px solid #d7ebb9; }
        table.tabela-plantas td { padding: 13px 14px; font-size: 14px; color: #4f614a; border-bottom: 1px solid #edf3e4; }
        table.tabela-plantas tr:hover { background-color: #f9fdf2; }
        .badge-codigo { background-color: #f4fbe8; color: #26421e; border: 1px solid #b8d988; padding: 4px 10px; border-radius: 999px; font-weight: 700; font-size: 12.5px; }
        .btn-excluir { color: #b52b3b; text-decoration: none; font-weight: 700; font-size: 13px; padding: 5px 11px; border: 1px solid #e29da5; border-radius: 8px; display: inline-block; }
        .btn-excluir:hover { background-color: #c93b4b; border-color: #c93b4b; color: #ffffff; }
        .vazio-box { background-color: #f9fdf2; border: 1px dashed #b8d988; padding: 32px 20px; border-radius: 12px; text-align: center; }
        .vazio-box p { font-size: 15px; color: #556750; margin-bottom: 16px; }
        .acoes-finais-bloco {
            background-color: #ffffff;
            padding: 28px 32px;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(31, 56, 24, 0.08);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-top: 5px solid #579758;
        }
        .acoes-finais-titulo { font-size: 20px; color: #1f3818; margin-bottom: 6px; }
        .acoes-finais-sub { font-size: 14.5px; color: #556750; margin-bottom: 20px; }
        .acoes-finais-grid { display: grid; grid-template-columns: repeat(3, minmax(220px, 1fr)); gap: 20px; }
        .acao-final-card {
            background-color: #f9fdf2;
            border: 1px solid #d7ebb9;
            border-radius: 14px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
        }
        .acao-final-card h3 { font-size: 18px; color: #1f3818; margin-bottom: 6px; }
        .acao-final-card p { font-size: 14px; color: #5b6d55; }
        .btn-acao-final { display: block; width: 100%; text-align: center; text-decoration: none; font-weight: 700; font-size: 14.5px; padding: 11px 16px; border-radius: 10px; }

        .btn-cadastrar-planta { background-color: #579758; color: #ffffff; }
        .btn-cadastrar-planta:hover { background-color: #437744; }

        .btn-monitorar-rega { background-color: #ffffff; color: #26421e; border: 1.5px solid #9ec968; }
        .btn-monitorar-rega:hover { background-color: #e7f6d0; }

        .btn-regar-agora { background-color: #366637; color: #ffffff; }
        .btn-regar-agora:hover { background-color: #274d28; }

        .rodape { background-color: #579758; text-align: center; color: #ffffff; padding: 24px 20px; margin-top: auto; }
        .rodape h3 { font-size: 16px; margin-bottom: 6px; }
        .rodape h4 { font-size: 14px; font-weight: normal; margin: 3px 0; }

        .desenvolv { font-family: Georgia, 'Times New Roman', Times, serif; font-size: 13px; margin-top: 10px; opacity: 0.92; }
        @media (max-width: 960px) {
            .main-grid { grid-template-columns: 1fr; }
            .acoes-finais-grid { grid-template-columns: 1fr; }
            .navbar { flex-direction: column; gap: 12px; padding: 14px 20px; }
            .logo-farb-eco { height: 100px; }
            .nav-links { gap: 16px; }
        }
        @media (max-width: 600px) {
            .welcome-banner, .section-box, .acoes-finais-bloco { padding: 24px 20px; }
            .welcome-banner h1 { font-size: 24px; }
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
        <a href="painel_usuario.php" class="user-nav">
            <img src="user_login.png" alt="Usuário" class="img">
            <span><?php echo htmlspecialchars($nome_exibicao); ?></span>
        </a>
        <a href="painel_usuario.php?sair=1" class="btn-sair">Sair</a>
    </div>
</header>

<main class="content">
    <?php if ($mensagem_status !== ""): ?>
        <div class="alerta alerta-<?php echo htmlspecialchars($tipo_alerta); ?>">
            <?php echo htmlspecialchars($mensagem_status); ?>
        </div>
    <?php endif; ?>

    <section class="welcome-banner">
        <div>
            <h1>Bem-vindo ao seu Painel, <?php echo htmlspecialchars($nome_exibicao); ?>!</h1>
            <p>Gerencie suas plantas cadastradas, acompanhe os códigos vinculados aos sensores e controle o sistema FARB Eco.</p>
        </div>
        <a href="cadastrar_planta.php" class="btn-principal">+ Adicionar / Cadastrar Planta</a>
    </section>

    <section class="stats-grid">
        <div class="stat-card">
            <span class="label">Plantas Cadastradas</span>
            <strong class="valor"><?php echo $total_plantas; ?></strong>
            <p>Total de espécies vinculadas ao banco de dados.</p>
        </div>
        <div class="stat-card">
            <span class="label">Status do Sistema</span>
            <strong class="valor">Ativo</strong>
            <p>Monitoramento de umidade e acionamento via relé prontos.</p>
        </div>
        <div class="stat-card">
            <span class="label">Banco de Dados</span>
            <strong class="valor">farbeco</strong>
            <p>Conexão integrada com os registros de cadastro e plantas.</p>
        </div>
    </section>

    <div class="main-grid">
        <section class="section-box">
            <div class="section-header">
                <h2>Minha Conta</h2>
            </div>
            <ul class="perfil-lista">
                <li>
                    <strong>Nome Completo</strong>
                    <?php echo htmlspecialchars($dados_usuario["nome"] ?? $nome_exibicao); ?>
                </li>
                <li>
                    <strong>E-mail de Acesso</strong>
                    <?php echo htmlspecialchars($dados_usuario["email"] ?? $email_sessao); ?>
                </li>
                <li>
                    <strong>Telefone</strong>
                    <?php echo htmlspecialchars(!empty($dados_usuario["telefone"]) ? $dados_usuario["telefone"] : "Não informado"); ?>
                </li>
                <li>
                    <strong>CPF</strong>
                    <?php echo htmlspecialchars(!empty($dados_usuario["cpf"]) ? $dados_usuario["cpf"] : "Não informado"); ?>
                </li>
            </ul>
        </section>

        <section class="section-box">
            <div class="section-header">
                <h2>Plantas Registradas no Sistema</h2>
                <a href="cadastrar_planta.php" class="btn-principal" style="padding: 9px 18px; font-size: 13.5px;">+ Nova Planta</a>
            </div>

            <?php if ($total_plantas > 0): ?>
                <div class="tabela-wrapper">
                    <table class="tabela-plantas">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome da Planta</th>
                                <th>Tipo de Solo</th>
                                <th>Código do Produto</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lista_plantas as $planta): ?>
                                <tr>
                                    <td>#<?php echo (int)$planta["id"]; ?></td>
                                    <td><strong><?php echo htmlspecialchars($planta["nome_Planta"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($planta["solo"]); ?></td>
                                    <td><span class="badge-codigo"><?php echo htmlspecialchars($planta["codigo_Produto"]); ?></span></td>
                                    <td>
                                        <a href="painel_usuario.php?excluir_planta=<?php echo (int)$planta["id"]; ?>"
                                           class="btn-excluir"
                                           onclick="return confirm('Deseja realmente excluir esta planta?');">
                                           Excluir
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="vazio-box">
                    <p>Nenhuma planta foi cadastrada no banco de dados ainda.</p>
                    <a href="cadastrar_planta.php" class="btn-principal">Cadastrar Primeira Planta</a>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <!-- CENTRAL DE PLANTAS E REGA -->
    <section class="acoes-finais-bloco" aria-label="Central de Plantas e Rega">
        <h2 class="acoes-finais-titulo">Central de Plantas e Rega</h2>
        <p class="acoes-finais-sub">Acesse diretamente os módulos independentes para adicionar/cadastrar plantas, monitorar a rega ou regar.</p>

        <div class="acoes-finais-grid">
            <div class="acao-final-card">
                <div>
                    <h3>Adicionar / Cadastrar Planta</h3>
                    <p>Cadastre e adicione uma nova planta, informe o solo e associe o código do produto.</p>
                </div>
                <a href="adicionar_planta.php" class="btn-acao-final btn-cadastrar-planta">Adicionar / Cadastrar Planta</a>
            </div>

            <div class="acao-final-card">
                <div>
                    <h3>Monitorar a Rega</h3>
                    <p>Acompanhe a leitura de umidade do solo, o status da bomba e o histórico de regas.</p>
                </div>
                <a href=".php" class="btn-acao-final btn-monitorar-rega">Monitorar a Rega</a>
            </div>

            <div class="acao-final-card">
                <div>
                    <h3>Regar</h3>
                    <p>Acione a bomba d'água de forma temporizada, desligue ou retorne ao modo automático.</p>
                </div>
                <a href="regar_planta.php" class="btn-acao-final btn-regar-agora">Regar</a>
            </div>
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