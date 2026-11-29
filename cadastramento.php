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

$usuario_logado = (isset($_SESSION["nome"]) && !empty($_SESSION["nome"])) || (isset($_SESSION["email"]) && !empty($_SESSION["email"]));
$nome_topo = isset($_SESSION["nome"]) && !empty($_SESSION["nome"]) ? $_SESSION["nome"] : "Painel de Acesso";
$destino_topo = $usuario_logado ? "pos_acesso.php" : "painel_acesso.php";

$erro_cadastro = "";
$nome = $cpf = $telefone = $email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome        = trim($_POST["nome"] ?? "");
    $cpf         = trim($_POST["cpf"] ?? "");
    $telefone    = trim($_POST["telefone"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $senha_plana = $_POST["senha"] ?? "";

    if (empty($nome) || empty($cpf) || empty($telefone) || empty($email) || empty($senha_plana)) {
        $erro_cadastro = "Preencha todos os campos para criar sua conta.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro_cadastro = "Digite um e-mail válido.";
    } else {
        $verifica = $pdo->prepare("SELECT id FROM cadastro WHERE email = :email LIMIT 1");
        $verifica->bindParam(":email", $email);
        $verifica->execute();

        if ($verifica->fetch()) {
            $erro_cadastro = "Este e-mail já está cadastrado. Vá para a tela de Login.";
        } else {
            $senha_hash = password_hash($senha_plana, PASSWORD_DEFAULT);

            $insert = $pdo->prepare(
                "INSERT INTO cadastro (nome, cpf, telefone, email, senha) VALUES (:nome, :cpf, :telefone, :email, :senha)"
            );
            $insert->bindParam(":nome", $nome);
            $insert->bindParam(":cpf", $cpf);
            $insert->bindParam(":telefone", $telefone);
            $insert->bindParam(":email", $email);
            $insert->bindParam(":senha", $senha_hash);
            $insert->execute();

            session_regenerate_id(true);
            $_SESSION["id"]       = $pdo->lastInsertId();
            $_SESSION["nome"]     = $nome;
            $_SESSION["cpf"]      = $cpf;
            $_SESSION["telefone"] = $telefone;
            $_SESSION["email"]    = $email;

            header("location: pos_acesso.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FARB Eco — Criar Conta</title>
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

        /* --- ÁREA PRINCIPAL --- */
        .main-wrapper {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 48px 20px;
        }
        .auth-card {
            background-color: #ffffff;
            width: 100%;
            max-width: 500px;
            border-radius: 16px;
            padding: 42px 38px;
            box-shadow: 0 14px 34px rgba(31, 56, 24, 0.10);
            border: 1px solid rgba(87, 151, 88, 0.18);
            border-top: 6px solid #579758;
        }
        .auth-header {
            text-align: center;
            margin-bottom: 28px;
        }
        .auth-avatar {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #579758;
            padding: 2px;
            background-color: #f4fbe8;
            margin-bottom: 14px;
        }
        .auth-header h1 {
            font-size: 25px;
            color: #1f3818;
            margin-bottom: 6px;
        }
        .auth-header p {
            font-size: 14.5px;
            color: #5b6d55;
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

        .btn-submit {
            grid-column: 1 / -1;
            margin-top: 8px;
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
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 700;
            text-align: left;
        }

        .auth-footer-link {
            text-align: center;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #eef3ea;
            font-size: 14px;
            color: #5b6d55;
        }
        .auth-footer-link a {
            color: #437744;
            font-weight: 700;
            text-decoration: none;
        }
        .auth-footer-link a:hover {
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

        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 12px; padding: 14px 20px; }
            .logo-farb-eco { height: 100px; }
            .nav-links { gap: 16px; flex-wrap: wrap; justify-content: center; }
            .auth-card { padding: 30px 22px; }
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

    <a href="<?php echo $destino_topo; ?>" class="user-nav">
        <img src="user_login.png" alt="Usuário" class="img">
        <span><?php echo htmlspecialchars($nome_topo); ?></span>
    </a>
</header>

<main class="main-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <img src="user_login.png" alt="Perfil FARB Eco" class="auth-avatar">
            <h1>Criar Conta</h1>
            <p>Cadastre-se para acessar e gerenciar seu perfil no FARB Eco.</p>
        </div>

        <?php if (!empty($erro_cadastro)): ?>
            <div class="alert-erro"><?php echo htmlspecialchars($erro_cadastro); ?></div>
        <?php endif; ?>

        <form method="post" action="cadastramento.php">
            <div class="form-grid">
                <div class="form-group full">
                    <label for="nome">Nome completo</label>
                    <input type="text" name="nome" id="nome" placeholder="Digite seu nome" value="<?php echo htmlspecialchars($nome); ?>" required>
                </div>

                <div class="form-group">
                    <label for="cpf">CPF</label>
                    <input type="text" name="cpf" id="cpf" placeholder="000.000.000-00" value="<?php echo htmlspecialchars($cpf); ?>" required>
                </div>

                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input type="tel" name="telefone" id="telefone" placeholder="(11) 99999-9999" value="<?php echo htmlspecialchars($telefone); ?>" required>
                </div>

                <div class="form-group full">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" placeholder="seuemail@exemplo.com" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>

                <div class="form-group full">
                    <label for="senha">Senha</label>
                    <input type="password" name="senha" id="senha" placeholder="Crie uma senha" required>
                </div>

                <button type="submit" class="btn-submit">Cadastrar e Continuar</button>
            </div>
        </form>

        <div class="auth-footer-link">
            Já possui uma conta? <a href="login.php">Fazer login</a> | <a href="painel_acesso.php">Painel de Acesso</a>
        </div>
    </div>
</main>

<footer id="contato" class="rodape">
    <h3>Contatos:</h3>
    <h4>Email: farbeco2026@gmail.com</h4>
    <h4 class="desenvolv">&copy; 2026 - FARB Eco | Desenvolvido por FARB Eco</h4>
</footer>

</body>
</html>