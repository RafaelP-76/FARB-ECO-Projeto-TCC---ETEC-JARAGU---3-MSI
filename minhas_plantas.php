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

$usuario_logado = isset($_SESSION["nome"]) && !empty($_SESSION["nome"]);
$nome_topo = $usuario_logado ? $_SESSION["nome"] : "Painel de Acesso";
$destino_topo = $usuario_logado ? "pos_acesso.php" : "painel_acesso.php";

$busca = trim($_GET["busca"] ?? "");

if ($busca !== "") {
    $stmt = $pdo->prepare(
        "SELECT id, nome_Planta, solo, codigo_Produto FROM plantas
         WHERE nome_Planta LIKE :busca OR solo LIKE :busca OR CAST(codigo_Produto AS CHAR) LIKE :busca
         ORDER BY id DESC"
    );
    $termo = "%" . $busca . "%";
    $stmt->bindParam(":busca", $termo);
    $stmt->execute();
    $plantas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->query("SELECT id, nome_Planta, solo, codigo_Produto FROM plantas ORDER BY id DESC");
    $plantas = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FARB Eco — Minhas Plantas</title>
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
        .nav-links a:hover, .nav-links a.ativo { color: #ffffff; border-bottom-color: #e9f9cf; }
        .user-actions { display: flex; align-items: center; gap: 10px; }
        .user-nav {
            display: inline-flex; align-items: center; gap: 10px; text-decoration: none;
            color: #ffffff; background-color: #437744; padding: 7px 16px; border-radius: 999px;
            font-size: 14px; font-weight: 700; border: 1px solid rgba(255, 255, 255, 0.18);
            transition: background-color 0.22s ease, transform 0.2s ease;
        }
        .user-nav:hover {
            background-color: #376338;
            transform: translateY(-1px);
        }
        .user-nav img.img { width: 30px; height: 30px; border-radius: 50%; object-fit: cover; border: 2px solid #ffffff; }
        .btn-sair {
            background-color: #c93b4b; color: #ffffff; text-decoration: none;
            padding: 8px 16px; border-radius: 999px; font-size: 13.5px; font-weight: 700;
        }
        .btn-sair:hover { background-color: #a92d3b; }

        .content { flex: 1; max-width: 1180px; margin: 38px auto; padding: 0 24px; width: 100%; }

        .banner-topo {
            background-color: #ffffff; border-radius: 16px; padding: 32px 38px;
            box-shadow: 0 12px 28px rgba(31, 56, 24, 0.08);
            border: 1px solid rgba(87, 151, 88, 0.18); border-top: 6px solid #579758;
            margin-bottom: 24px; display: flex; justify-content: space-between;
            align-items: center; flex-wrap: wrap; gap: 16px;
        }
        .banner-topo h1 { font-size: 28px; color: #1f3818; margin-bottom: 4px; }
        .banner-topo p { font-size: 15px; color: #5b6d55; }
        .banner-acoes { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn-primario {
            background-color: #579758; color: #ffffff; text-decoration: none;
            padding: 11px 20px; border-radius: 10px; font-size: 14.5px; font-weight: 700;
            box-shadow: 0 6px 14px rgba(87, 151, 88, 0.25);
        }
        .btn-primario:hover { background-color: #437744; }
        .btn-secundario {
            background-color: #f4fbe8; color: #26421e; text-decoration: none;
            border: 1.5px solid #b8d988; padding: 10px 18px; border-radius: 10px;
            font-size: 14.5px; font-weight: 700;
        }
        .btn-secundario:hover { background-color: #e6f5cf; }

        .card-painel {
            background-color: #ffffff; border-radius: 16px; padding: 30px 34px;
            box-shadow: 0 12px 28px rgba(31, 56, 24, 0.08);
            border: 1px solid rgba(87, 151, 88, 0.18); border-left: 5px solid #579758;
        }
        .barra-filtro {
            display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap;
        }
        .barra-filtro input {
            flex: 1; min-width: 220px; padding: 11px 14px; border: 1.5px solid #d4dfd0;
            border-radius: 10px; background-color: #fbfdf8; font-family: inherit; font-size: 14.5px;
            color: #1f3818; outline: none;
        }
        .barra-filtro input:focus { border-color: #579758; background-color: #ffffff; }
        .btn-buscar {
            background-color: #579758; color: #ffffff; border: none; border-radius: 10px;
            padding: 11px 20px; font-family: inherit; font-size: 14.5px; font-weight: 700; cursor: pointer;
        }
        .btn-buscar:hover { background-color: #437744; }

        .tabela-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th {
            background-color: #f4fbe8; color: #26421e; text-align: left;
            padding: 13px 16px; font-size: 13.5px; text-transform: uppercase;
            letter-spacing: 0.5px; border-bottom: 2px solid #d5ebb2;
        }
        td { padding: 15px 16px; border-bottom: 1px solid #eef3eb; font-size: 14.5px; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: #fbfdf7; }

        .acoes-linha { display: flex; gap: 8px; flex-wrap: wrap; }
        .tag-acao {
            text-decoration: none; font-size: 13px; font-weight: 700;
            padding: 6px 12px; border-radius: 8px;
        }
        .tag-regar { background-color: #579758; color: #ffffff; }
        .tag-regar:hover { background-color: #437744; }
        .tag-ver { background-color: #e9f6d4; color: #26421e; }
        .tag-editar { background-color: #f3f6f1; color: #26421e; border: 1px solid #cbd6c5; }
        .tag-excluir { background-color: #fff1f2; color: #b91c1c; border: 1px solid #fecdd3; }

        .vazio-box {
            text-align: center; padding: 36px 20px; background-color: #f9fdf2;
            border: 1px dashed #b8d988; border-radius: 14px;
        }
        .vazio-box p { color: #5b6d55; margin-bottom: 16px; font-size: 15px; }

        .rodape {
            background-color: #579758; text-align: center; color: #ffffff;
            padding: 24px 20px; margin-top: auto;
        }
        .rodape h3 { font-size: 16px; margin-bottom: 6px; }
        .rodape h4 { font-size: 14px; font-weight: normal; margin: 3px 0; }
        .desenvolv { font-family: Georgia, 'Times New Roman', Times, serif; font-size: 13px; margin-top: 10px; opacity: 0.92; }

        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 12px; padding: 14px 20px; }
            .logo-farb-eco { height: 100px; }
            .nav-links { gap: 16px; flex-wrap: wrap; justify-content: center; }
            .banner-topo, .card-painel { padding: 24px 18px; }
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
        <a href="<?php echo $destino_topo; ?>" class="user-nav">
            <img src="user_login.png" alt="Usuário" class="img">
            <span><?php echo htmlspecialchars($nome_topo); ?></span>
        </a>
        <?php if ($usuario_logado): ?>
            <a href="logout.php" class="btn-sair">Sair</a>
        <?php endif; ?>
    </div>
</header>

<main class="content">
    <section class="banner-topo">
        <div>
            <h1>Minhas Plantas</h1>
            <p>Visualize as plantas cadastradas, edite informações ou vá direto para a rega.</p>
        </div>
        <div class="banner-acoes">
            <a href="create.php" class="btn-primario">+ Adicionar Planta</a>
            <a href="irrigação.php" class="btn-secundario">Monitorar Rega</a>
            <a href="<?php echo $destino_topo; ?>" class="btn-secundario">Minha Conta</a>
        </div>
    </section>

    <section class="card-painel">
        <form method="get" action="minhas_plantas.php" class="barra-filtro">
            <input type="text" name="busca" placeholder="Buscar por nome da planta, solo ou código..." value="<?php echo htmlspecialchars($busca); ?>">
            <button type="submit" class="btn-buscar">Buscar</button>
            <?php if ($busca !== ""): ?>
                <a href="minhas_plantas.php" class="btn-secundario">Limpar</a>
            <?php endif; ?>
        </form>

        <?php if (count($plantas) > 0): ?>
            <div class="tabela-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Planta</th>
                            <th>Solo</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($plantas as $planta): ?>
                            <tr>
                                <td><strong>#<?php echo htmlspecialchars($planta["codigo_Produto"]); ?></strong></td>
                                <td><strong><?php echo htmlspecialchars($planta["nome_Planta"]); ?></strong></td>
                                <td><?php echo htmlspecialchars($planta["solo"]); ?></td>
                                <td>
                                    <div class="acoes-linha">
                                        <a href="irrigação.php?planta=<?php echo urlencode($planta["nome_Planta"]); ?>" class="tag-acao tag-regar">Regar</a>
                                        <a href="dados_planta.php?id=<?php echo (int)$planta["id"]; ?>" class="tag-acao tag-ver">Detalhes</a>
                                        <a href="update.php?id=<?php echo (int)$planta["id"]; ?>" class="tag-acao tag-editar">Editar</a>
                                        <a href="delete.php?id=<?php echo (int)$planta["id"]; ?>" class="tag-acao tag-excluir">Excluir</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="vazio-box">
                <p>Nenhuma planta encontrada<?php echo $busca !== "" ? " para \"" . htmlspecialchars($busca) . "\"" : " no sistema"; ?>.</p>
                <a href="create.php" class="btn-primario">Cadastrar Nova Planta</a>
            </div>
        <?php endif; ?>
    </section>
</main>

<footer id="contato" class="rodape">
    <h3>Contatos:</h3>
    <h4>Email: farbeco2026@gmail.com</h4>
    <h4 class="desenvolv">&copy; 2026 - FARB Eco | Desenvolvido por FARB Eco</h4>
</footer>

</body>
</html>