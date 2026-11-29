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

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuario_logado = (isset($_SESSION["nome"]) && !empty($_SESSION["nome"])) || (isset($_SESSION["email"]) && !empty($_SESSION["email"]));
$nome_topo = isset($_SESSION["nome"]) && !empty($_SESSION["nome"]) ? $_SESSION["nome"] : "Painel de Acesso";
$destino_topo = $usuario_logado ? "pos_acesso.php" : "painel_acesso.php";

$plantas = [];
try {
    $stmtPlantas = $pdo->query("SELECT * FROM plantas ORDER BY nome_Planta ASC");
    $plantas = $stmtPlantas ? $stmtPlantas->fetchAll() : [];
} catch (PDOException $e) {
    $plantas = [];
}

$id_selecionado = isset($_GET["id"]) && is_numeric($_GET["id"]) ? (int)$_GET["id"] : 0;
$modo_rega = $_SESSION["modo_rega"] ?? "manual";
$tempo_seg = 10;
$umidade_minima = (int)($_SESSION["umidade_minima_rega"] ?? 40);
$mensagem_rega = "";
$erro_rega = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_selecionado = (int)($_POST["planta_id"] ?? 0);
    $modo_rega = ($_POST["modo_rega"] ?? "manual") === "automatica" ? "automatica" : "manual";
    $tempo_seg = max(1, min(300, (int)($_POST["tempo_segundos"] ?? 10)));
    $umidade_minima = max(10, min(90, (int)($_POST["umidade_minima"] ?? $umidade_minima)));
    $acao = $_POST["acao"] ?? "regar";

    $_SESSION["modo_rega"] = $modo_rega;
    $_SESSION["umidade_minima_rega"] = $umidade_minima;

    $planta_encontrada = null;
    foreach ($plantas as $p) {
        if ((int)$p["id"] === $id_selecionado) {
            $planta_encontrada = $p;
            break;
        }
    }

    if (empty($plantas) || $planta_encontrada === null) {
        $erro_rega = "Nenhuma planta cadastrada ou selecionada. Cadastre uma planta antes de regar ou parar.";
    } else {
        $nome_planta_escolhida = $planta_encontrada["nome_Planta"] . " (" . $planta_encontrada["codigo_Produto"] . ")";

        if ($modo_rega === "automatica") {
            if ($acao === "parar") {
                $_SESSION["status_rega"] = "Modo automático desativado para " . $nome_planta_escolhida . " (rega manual em espera).";
            } else {
                $_SESSION["status_rega"] = "Modo automático ativado para " . $nome_planta_escolhida . " (rega quando umidade < " . $umidade_minima . "%).";
            }
        } else {
            if ($acao === "parar") {
                $_SESSION["status_rega"] = "Rega manual interrompida (" . $nome_planta_escolhida . ").";
            } else {
                $_SESSION["status_rega"] = "Rega manual acionada para " . $nome_planta_escolhida . " por " . $tempo_seg . "s.";
            }
        }

        $mensagem_rega = $_SESSION["status_rega"];
    }
}

$status_atual = $_SESSION["status_rega"] ?? "Sistema pronto para regar.";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FARB Eco — Regar Planta</title>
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
        .logo-link { display: inline-flex; align-items: center; text-decoration: none; }
        .logo-farb-eco { height: 70px; width: auto; display: block; object-fit: contain; }
        .nav-links { display: flex; list-style: none; gap: 24px; align-items: center; flex-wrap: wrap; }
        .nav-links a {
            color: rgba(255, 255, 255, 0.94);
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            padding: 6px 2px;
            border-bottom: 2px solid transparent;
        }
        .nav-links a:hover, .nav-links a.ativo { color: #ffffff; border-bottom-color: #e9f9cf; }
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

        .content { flex: 1; max-width: 1040px; margin: 36px auto; padding: 0 24px; width: 100%; }
        .card-box {
            background-color: #ffffff;
            border-radius: 18px;
            padding: 34px 38px;
            box-shadow: 0 14px 32px rgba(31, 56, 24, 0.09);
            border: 1px solid rgba(87, 151, 88, 0.2);
            border-top: 6px solid #579758;
            margin-bottom: 24px;
        }
        .tag {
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
            margin-bottom: 10px;
        }
        h1 { font-size: 28px; color: #1f3818; margin-bottom: 6px; }
        .subtitulo { font-size: 15px; color: #556750; margin-bottom: 24px; }

        .modo-box {
            background-color: #f9fdf2;
            border: 1px solid #d5ebb2;
            border-radius: 12px;
            padding: 16px 18px;
            margin-bottom: 20px;
        }
        .modo-titulo {
            display: block;
            font-size: 13.5px;
            font-weight: 700;
            color: #26421e;
            margin-bottom: 10px;
        }
        .modo-opcoes {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .modo-card {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background-color: #ffffff;
            border: 1.5px solid #d4dfd0;
            border-radius: 10px;
            padding: 12px 14px;
            cursor: pointer;
        }
        .modo-card input[type="radio"] {
            width: auto;
            margin-top: 3px;
            accent-color: #579758;
        }
        .modo-card strong { display: block; font-size: 14.5px; color: #1f3818; }
        .modo-card small { display: block; font-size: 13px; color: #556750; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 20px; }
        .form-group { display: flex; flex-direction: column; }
        label { font-size: 13.5px; font-weight: 700; color: #26421e; margin-bottom: 6px; }
        select, input[type="number"] {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #d4dfd0;
            border-radius: 10px;
            background-color: #fbfdf8;
            font-family: inherit;
            font-size: 14.5px;
            color: #1f3818;
            outline: none;
        }

        .status-box {
            background-color: #f9fdf2;
            border: 1px solid #d5ebb2;
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 20px;
        }
        .status-box strong { display: block; font-size: 12.5px; text-transform: uppercase; color: #556750; margin-bottom: 4px; }
        .status-box span { font-size: 16px; font-weight: 700; color: #1f3818; }

        .acoes-form { display: flex; gap: 14px; flex-wrap: wrap; }
        .btn-verde {
            background-color: #579758;
            color: #ffffff;
            border: none;
            padding: 13px 24px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-verde:hover { background-color: #437744; }
        .btn-vermelho {
            background-color: #c93b4b;
            color: #ffffff;
            border: none;
            padding: 13px 20px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-vermelho:hover { background-color: #a92d3b; }
        .btn-secundario {
            background-color: #f4fbe8;
            color: #26421e;
            border: 1.5px solid #9ec968;
            padding: 12px 20px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
        }
        .btn-secundario:hover { background-color: #e6f5cf; }

        .alerta-ok {
            background-color: #edf9e5;
            color: #1e4d1b;
            border: 1px solid #b9e29c;
            border-left: 4px solid #579758;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-weight: 700;
        }
        .alerta-erro {
            background-color: #fff1f2;
            color: #9f1239;
            border: 1px solid #fecdd3;
            border-left: 4px solid #c93b4b;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .alerta-erro a {
            color: #9f1239;
            text-decoration: underline;
            font-weight: 700;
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

        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 12px; padding: 14px 20px; }
            .logo-farb-eco { height: 100px; }
            .modo-opcoes, .form-grid { grid-template-columns: 1fr; }
            .card-box { padding: 24px 20px; }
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
    <a href="<?php echo htmlspecialchars($destino_topo); ?>" class="user-nav">
        <img src="user_login.png" alt="Usuário" class="img">
        <span><?php echo htmlspecialchars($nome_topo); ?></span>
    </a>
</header>

<main class="content">
    <section class="card-box">
        <span class="tag">Central de Plantas e Rega</span>
        <h1>Regar Planta</h1>
        <p class="subtitulo">Decida entre rega manual ou automática, escolha a planta e controle o acionamento.</p>

        <?php if ($erro_rega !== ""): ?>
            <div class="alerta-erro">
                <span><?php echo htmlspecialchars($erro_rega); ?></span>
                <a href="adicionar_planta.php">Cadastrar planta agora</a>
            </div>
        <?php endif; ?>

        <?php if ($mensagem_rega !== ""): ?>
            <div class="alerta-ok"><?php echo htmlspecialchars($mensagem_rega); ?></div>
        <?php endif; ?>

        <div class="status-box">
            <strong>Status Atual (Modo <?php echo $modo_rega === "automatica" ? "Automático" : "Manual"; ?>)</strong>
            <span><?php echo htmlspecialchars($status_atual); ?></span>
        </div>

        <form method="post" action="regar_planta.php">
            <div class="modo-box">
                <span class="modo-titulo">Como deseja operar a rega?</span>
                <div class="modo-opcoes">
                    <label class="modo-card">
                        <input type="radio" name="modo_rega" value="manual" <?php echo $modo_rega === "manual" ? "checked" : ""; ?> onchange="alternarModo()">
                        <span>
                            <strong>Rega Manual</strong>
                            <small>Você decide a hora e o tempo em segundos.</small>
                        </span>
                    </label>

                    <label class="modo-card">
                        <input type="radio" name="modo_rega" value="automatica" <?php echo $modo_rega === "automatica" ? "checked" : ""; ?> onchange="alternarModo()">
                        <span>
                            <strong>Rega Automática</strong>
                            <small>O sistema rega ao detectar umidade abaixo do limite.</small>
                        </span>
                    </label>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="planta_id">Planta</label>
                    <select name="planta_id" id="planta_id">
                        <?php if (count($plantas) > 0): ?>
                            <?php foreach ($plantas as $planta): ?>
                                <?php $marcada = ((int)$planta["id"] === $id_selecionado) ? "selected" : ""; ?>
                                <option value="<?php echo (int)$planta["id"]; ?>" <?php echo $marcada; ?>>
                                    <?php echo htmlspecialchars($planta["nome_Planta"] . " — " . $planta["codigo_Produto"]); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="0">Nenhuma planta cadastrada</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group" id="campo-tempo">
                    <label for="tempo_segundos">Tempo de Rega Manual (segundos)</label>
                    <input type="number" name="tempo_segundos" id="tempo_segundos" min="1" max="300" value="<?php echo (int)$tempo_seg; ?>" required>
                </div>

                <div class="form-group" id="campo-umidade" style="display: none;">
                    <label for="umidade_minima">Umidade Mínima para Rega Automática (%)</label>
                    <input type="number" name="umidade_minima" id="umidade_minima" min="10" max="90" value="<?php echo (int)$umidade_minima; ?>">
                </div>
            </div>

            <div class="acoes-form">
                <button type="submit" name="acao" value="regar" id="btn-acao-regar" class="btn-verde">Regar Agora</button>
                <button type="submit" name="acao" value="parar" id="btn-acao-parar" class="btn-vermelho">Parar Rega</button>
                <a href="adicionar_planta.php" class="btn-secundario">+ Adicionar Planta</a>
                <a href="pos_acesso.php" class="btn-secundario">Voltar para Minha Conta</a>
            </div>
        </form>
    </section>
</main>

<footer id="contato" class="rodape">
    <h3>Contatos:</h3>
    <h4>Email: farbeco2026@gmail.com</h4>
    <h4 class="desenvolv">&copy; 2026 - FARB Eco | Desenvolvido por FARB Eco</h4>
</footer>

<script>
function alternarModo() {
    const modoSelecionado = document.querySelector('input[name="modo_rega"]:checked')?.value || 'manual';
    const campoTempo = document.getElementById('campo-tempo');
    const inputTempo = document.getElementById('tempo_segundos');
    const campoUmidade = document.getElementById('campo-umidade');
    const btnRegar = document.getElementById('btn-acao-regar');
    const btnParar = document.getElementById('btn-acao-parar');

    if (modoSelecionado === 'automatica') {
        campoTempo.style.display = 'none';
        inputTempo.required = false;
        campoUmidade.style.display = 'flex';
        btnRegar.textContent = 'Ativar Rega Automática';
        btnParar.textContent = 'Desativar Automática';
    } else {
        campoTempo.style.display = 'flex';
        inputTempo.required = true;
        campoUmidade.style.display = 'none';
        btnRegar.textContent = 'Regar Agora';
        btnParar.textContent = 'Parar Rega';
    }
}

alternarModo();
</script>

</body>
</html>