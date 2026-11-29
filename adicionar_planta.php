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

$erro = "";
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST["acao"] ?? "adicionar";

    if ($acao === "excluir") {
        $id_planta = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

        if (!$id_planta || $id_planta <= 0) {
            $erro = "ID de planta inválido para exclusão.";
        } else {
            $stmt = $pdo->prepare("DELETE FROM plantas WHERE id = :id");
            $stmt->execute([":id" => $id_planta]);

            if ($stmt->rowCount() > 0) {
                $sucesso = "Planta excluída com sucesso.";
            } else {
                $erro = "Planta não encontrada.";
            }
        }
    } else {
        $nome_planta = trim($_POST["nome_planta"] ?? "");
        $solo = trim($_POST["solo"] ?? "");
        $codigo_produto = trim($_POST["codigo_produto"] ?? "");

        if ($nome_planta === "" || $solo === "" || $codigo_produto === "") {
            $erro = "Preencha todos os campos.";
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO plantas (nome_Planta, solo, codigo_Produto) VALUES (:nome, :solo, :codigo)"
            );
            $stmt->execute([
                ":nome" => $nome_planta,
                ":solo" => $solo,
                ":codigo" => $codigo_produto
            ]);
            $sucesso = "Planta adicionada com sucesso.";
        }
    }
}

$plantas = $pdo->query("SELECT * FROM plantas ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FARB Eco — Adicionar Planta</title>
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

        /* --- CONTEÚDO --- */
        .content { flex: 1; max-width: 960px; margin: 38px auto; padding: 0 24px; width: 100%; }
        .card-box { background-color: #ffffff; border-radius: 16px; padding: 32px; border-top: 6px solid #579758; margin-bottom: 24px; box-shadow: 0 12px 28px rgba(31, 56, 24, 0.08); border: 1px solid rgba(87, 151, 88, 0.18); }
        h1 { font-size: 26px; margin-bottom: 18px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full { grid-column: 1 / -1; }
        label { font-size: 13.5px; font-weight: 700; margin-bottom: 6px; color: #26421e; }
        input, select { padding: 11px 14px; border: 1.5px solid #d4dfd0; border-radius: 10px; font-family: inherit; font-size: 14.5px; background-color: #fbfdf8; color: #1f3818; }
        .acoes { grid-column: 1 / -1; display: flex; gap: 12px; flex-wrap: wrap; margin-top: 6px; }
        .btn-verde { background-color: #579758; color: #ffffff; border: none; padding: 12px 22px; border-radius: 10px; font-family: inherit; font-size: 14.5px; font-weight: 700; cursor: pointer; }
        .btn-verde:hover { background-color: #437744; }
        .btn-link { background-color: #f4fbe8; color: #26421e; border: 1.5px solid #9ec968; padding: 9px 14px; border-radius: 10px; text-decoration: none; font-size: 13.5px; font-weight: 700; display: inline-block; }
        .btn-excluir { background-color: #fff1f2; color: #9f1239; border: 1.5px solid #fda4af; padding: 9px 14px; border-radius: 10px; font-family: inherit; font-size: 13.5px; font-weight: 700; cursor: pointer; }
        .btn-excluir:hover { background-color: #ffe4e6; }
        .acoes-linha { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .form-inline { display: inline; }
        .alerta-ok { background-color: #edf9e5; color: #1e4d1b; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 700; }
        .alerta-erro { background-color: #fff1f2; color: #9f1239; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 700; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 11px 14px; text-align: left; border-bottom: 1px solid #edf3e4; }
        th { background-color: #f4fbe8; }

        /* --- RODAPÉ --- */
        .rodape { background-color: #579758; text-align: center; color: #ffffff; padding: 24px 20px; margin-top: auto; }
        .rodape h3 { font-size: 16px; margin-bottom: 6px; }
        .rodape h4 { font-size: 14px; font-weight: normal; margin: 3px 0; }
        .desenvolv { font-family: Georgia, 'Times New Roman', Times, serif; font-size: 13px; margin-top: 10px; opacity: 0.92; }

        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 12px; padding: 14px 20px; }
            .logo-farb-eco { height: 100px; }
            .nav-links { gap: 16px; flex-wrap: wrap; justify-content: center; }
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
        <li><a href="contato.php">Contato</a></li>
    </ul>

    <a href="<?php echo htmlspecialchars($destino_topo); ?>" class="user-nav">
        <img src="user_login.png" alt="Usuário" class="img">
        <span><?php echo htmlspecialchars($nome_topo); ?></span>
    </a>
</header>

<main class="content">
    <section class="card-box">
        <h1>Adicionar Planta</h1>
        <?php if ($erro !== ""): ?><div class="alerta-erro"><?php echo htmlspecialchars($erro); ?></div><?php endif; ?>
        <?php if ($sucesso !== ""): ?><div class="alerta-ok"><?php echo htmlspecialchars($sucesso); ?></div><?php endif; ?>
        <form method="post" action="adicionar_planta.php" class="form-grid">
            <input type="hidden" name="acao" value="adicionar">
            <div class="form-group">
                <label for="nome_planta">Nome da Planta</label>
                <input type="text" name="nome_planta" id="nome_planta" required>
            </div>
            <div class="form-group">
                <label for="solo">Tipo de Solo</label>
                <select name="solo" id="solo" required>
                    <option value="">Selecione</option>
                    <option value="Arenoso">Arenoso</option>
                    <option value="Argiloso">Argiloso</option>
                    <option value="Humífero / Orgânico">Humífero / Orgânico</option>
                    <option value="Misto">Misto</option>
                </select>
            </div>
            <div class="form-group full">
                <label for="codigo_produto">Código do Produto</label>
                <input type="text" name="codigo_produto" id="codigo_produto" required>
            </div>
            <div class="acoes">
                <button type="submit" class="btn-verde">Adicionar Planta</button>
                <a href="regar_planta.php" class="btn-link">Regar Planta</a>
            </div>
        </form>
    </section>
    <section class="card-box">
        <h2>Plantas Cadastradas</h2>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Solo</th>
                    <th>Código</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($plantas)): ?>
                    <tr>
                        <td colspan="4">Nenhuma planta cadastrada.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($plantas as $p): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p["nome_Planta"]); ?></td>
                            <td><?php echo htmlspecialchars($p["solo"]); ?></td>
                            <td><?php echo htmlspecialchars($p["codigo_Produto"]); ?></td>
                            <td>
                                <div class="acoes-linha">
                                    <a href="regar_planta.php?id=<?php echo (int)$p["id"]; ?>" class="btn-link">Regar</a>
                                    <form method="post" action="adicionar_planta.php" class="form-inline" onsubmit="return confirm('Tem certeza que deseja excluir esta planta?');">
                                        <input type="hidden" name="acao" value="excluir">
                                        <input type="hidden" name="id" value="<?php echo (int)$p["id"]; ?>">
                                        <button type="submit" class="btn-excluir">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>
<footer id="contato" class="rodape">
    <h3>Contatos:</h3>
    <h4>Email: farbeco2026@gmail.com</h4>
    <h4 class="desenvolv">&copy; 2026 - FARB Eco | Desenvolvido por FARB Eco</h4>
</footer>
</body>
</html>