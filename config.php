<?php
// Configuração do banco de dados do projeto FARB Eco
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', 'Ra220906@');
define('DB_NAME', 'farbeco');

// Configuração padrão da ESP32 do FARB Eco
define('ESP_IP_PADRAO', 'http://192.168.4.1');

mysqli_report(MYSQLI_REPORT_OFF);

$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($link === false) {
    die("Erro ao conectar ao banco FARB Eco: " . mysqli_connect_error());
}

mysqli_set_charset($link, "utf8mb4");

try {
    $pdo = new PDO(
        "mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USERNAME,
        DB_PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Erro ao conectar ao banco FARB Eco (PDO): " . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Encerramento de sessão do painel FARB Eco
if (isset($_GET["sair"]) && $_GET["sair"] === "1") {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();
    header("Location: painel_acesso.php");
    exit();
}

// Tabela de cadastro de usuários
$sqlCadastro = "CREATE TABLE IF NOT EXISTS cadastro (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    cpf VARCHAR(20) NOT NULL DEFAULT '',
    telefone VARCHAR(30) NOT NULL DEFAULT '',
    email VARCHAR(160) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!mysqli_query($link, $sqlCadastro)) {
    die("Erro ao preparar tabela cadastro: " . mysqli_error($link));
}

// Tabela principal de plantas do FARB Eco
$sqlPlantas = "CREATE TABLE IF NOT EXISTS plantas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_Planta VARCHAR(120) NOT NULL,
    solo VARCHAR(255) NOT NULL,
    codigo_Produto INT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!mysqli_query($link, $sqlPlantas)) {
    die("Erro ao preparar tabela plantas: " . mysqli_error($link));
}

// Tabela de histórico de rega e leituras da ESP32 no FARB Eco
$sqlRegas = "CREATE TABLE IF NOT EXISTS registros_rega (
    id INT AUTO_INCREMENT PRIMARY KEY,
    planta_id INT NULL,
    nome_planta VARCHAR(120) NOT NULL DEFAULT 'Sistema Geral',
    umidade_raw INT NULL,
    umidade_pct INT NULL,
    acao VARCHAR(40) NOT NULL,
    origem VARCHAR(30) NOT NULL DEFAULT 'web',
    registrado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_planta_id (planta_id),
    CONSTRAINT fk_rega_planta FOREIGN KEY (planta_id) REFERENCES plantas(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!mysqli_query($link, $sqlRegas)) {
    die("Erro ao preparar tabela registros_rega: " . mysqli_error($link));
}

function esta_logado(): bool {
    return isset($_SESSION["email"]) && !empty($_SESSION["email"]);
}

function exigir_login(): void {
    if (!esta_logado()) {
        header("Location: painel_acesso.php");
        exit();
    }
}

function registrar_evento_rega(
    mysqli $link,
    string $acao,
    string $nomePlanta = 'Sistema Geral',
    ?int $plantaId = null,
    ?int $umidadeRaw = null,
    ?int $umidadePct = null,
    string $origem = 'web'
): bool {
    $stmt = mysqli_prepare(
        $link,
        "INSERT INTO registros_rega (planta_id, nome_planta, umidade_raw, umidade_pct, acao, origem)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "isiiss",
        $plantaId,
        $nomePlanta,
        $umidadeRaw,
        $umidadePct,
        $acao,
        $origem
    );

    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function consultar_esp_farbeco(string $rota, string $baseUrl = ESP_IP_PADRAO): array {
    $base = rtrim(trim($baseUrl), '/');
    if (!preg_match('#^https?://#i', $base)) {
        $base = 'http://' . $base;
    }
    $caminho = '/' . ltrim($rota, '/');
    $url = $base . $caminho;

    $contexto = stream_context_create([
        'http' => [
            'method'  => 'GET',
            'timeout' => 3.0,
            'ignore_errors' => true
        ]
    ]);

    $resposta = @file_get_contents($url, false, $contexto);
    if ($resposta === false) {
        return [
            'ok'   => false,
            'url'  => $url,
            'erro' => 'Sem resposta da ESP32 na rede'
        ];
    }

    $json = json_decode($resposta, true);
    return [
        'ok'       => true,
        'url'      => $url,
        'raw_body' => $resposta,
        'dados'    => is_array($json) ? $json : null
    ];
}