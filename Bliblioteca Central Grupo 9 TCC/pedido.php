<?php
// =============================
// CONEXÃO
// =============================
$pdo = new PDO("mysql:host=localhost;dbname=biblioteca;charset=utf8", "root", "");


// =============================
// INICIAR SESSÃO
// =============================
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// =============================
// LOGOUT NO MESMO ARQUIVO
// =============================
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

// =============================
// CONEXÃO COM BANCO
// =============================
$host = "localhost";
$user = "root";
$pass = "";
$db = "biblioteca";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro ao conectar ao banco: " . $conn->connect_error);
}
?>

<style>

    /* HEADER */
    header {
        width: 100%;
        background-color: #009688;
        padding: 20px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        box-sizing: border-box;
        font-size: 18px;
    }

    nav a {
        margin-left: 25px;
        color: white;
        text-decoration: none;
    }

    nav a:hover {
        text-decoration: underline;
    }

    .usuario-btn {
        background: white;
        padding: 6px 15px;
        border-radius: 20px;
        color: #008b88;
        font-weight: bold;
    }

    /* SIDEBAR */
    .sidebar {
        width: 300px;
        height: 100vh;
        background-color: #008b88;
        position: fixed;
        top: 0;
        right: -300px;
        transition: 0.3s ease;
        padding: 20px;
        box-sizing: border-box;
        color: white;
        z-index: 1000;
        display: flex;
        flex-direction: column;
    }

    .sidebar-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .sidebar-foto {
        width: 60px;
        height: 60px;
        border-radius: 15px;
    }

    .sidebar-nome {
        font-size: 20px;
        font-weight: bold;
    }

    .sidebar-item {
        padding: 14px 0;
        font-size: 18px;
        color: white;
        text-decoration: none;
        border-bottom: 1px solid rgba(255,255,255,0.3);
    }

    .sidebar-footer {
        margin-top: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .config {
        display: flex;
        align-items: center;
        gap: 8px;
        opacity: 0.8;
    }

    .logout-btn {
        background: white;
        padding: 6px 15px;
        border-radius: 15px;
        color: #008b88;
        text-decoration: none;
        font-weight: bold;
    }

    .overlay {
        position: fixed;
        top: 0;
        right: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: none;
        z-index: 900;
    }

    .conteudo {
        margin-top: 40px;
        color: white;
        text-align: center;
        font-size: 22px;
    }
</style>

</head>
<body>

<header>

<div>
    <img src="https://cdn.discordapp.com/attachments/1439611819558830274/1439635989768311061/bibliotecafoto.png?ex=691b3cff&is=6919eb7f&hm=c524900d62f56766a255e2d2c488a80ef198eee6889f0d0397f929156decb466&" 
         alt="Logo Biblioteca"
         style="height: 40px;">
</div>

<nav>
    <a href="index.php">HOME</a>
    <a href="explorar.php">EXPLORAR</a>
    <a href="sobre.php">SOBRE</a>
    <a href="perfil.php">PERFIL</a>
    <a class="usuario-btn" href="#" id="openSidebar"><?= $_SESSION['nome'] ?></a>
</nav>

</header>

<!-- SIDEBAR -->
<div id="sidebar" class="sidebar">

    <div class="sidebar-header">
        <img src="https://cdn-icons-png.flaticon.com/512/706/706830.png" class="sidebar-foto">
        <span class="sidebar-nome"><?= $_SESSION['nome'] ?></span>
    </div>

    <a href="perfil.php" class="sidebar-item">Informações Pessoais</a>
    <a href="meus_livros.php" class="sidebar-item">Meus Livros</a>
    <a href="avaliar_livros.php" class="sidebar-item">Feedback dos Livros Lidos</a>

    <div class="sidebar-footer">
        <span class="config"><img src="https://cdn-icons-png.flaticon.com/512/2099/2099058.png" style="width:20px;"> Configurações</span>
        <a href="?logout=1" class="logout-btn">LOGOUT</a>
    </div>
</div>

<div id="overlay" class="overlay"></div>

<script>
const sidebar = document.getElementById("sidebar");
const overlay  = document.getElementById("overlay");
const userBtn = document.getElementById("openSidebar");

userBtn.onclick = () => {
    sidebar.style.right = "0";
    overlay.style.display = "block";
};

overlay.onclick = () => {
    sidebar.style.right = "-300px";
    overlay.style.display = "none";
};
</script>

</body>
</html>

<?php 
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $pdo->prepare("SELECT * FROM livros WHERE id_livro = ?");
$stmt->execute([$id]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    echo "Livro não encontrado.";
    exit;
}

// =============================
// FUNÇÃO PARA GERAR DATAS ÚTEIS
// =============================
function gerarDatasUteis($inicio, $diasMax = 30) {
    $datas = [];
    $data = new DateTime($inicio);

    for ($i = 0; $i <= $diasMax; $i++) {
        $diaSemana = $data->format('N');

        if ($diaSemana >= 1 && $diaSemana <= 5) {
            $datas[] = $data->format('d/m') . " | 7:00 às 17:00";
        }

        $data->modify('+1 day');
    }
    return $datas;
}

$amanha = new DateTime("+1 day");
$datasRetirada = gerarDatasUteis($amanha->format("Y-m-d"), 7);
$datasDevolucao = gerarDatasUteis($amanha->format("Y-m-d"), 30);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">

<style>
    body {
        margin: 0;
        font-family: Arial;
        background: #063b52;
        color: white;
    }

    .container {
        display: flex;
        padding: 40px;
        justify-content: center;
        gap: 50px;
    }

    /* ESQUERDA */
    .esquerda {
        width: 55%;
        display: flex;
        gap: 30px;
    }

    .esquerda img {
        width: 250px;
        border-radius: 6px;
    }

    .infoLivro h1 {
        margin: 0;
        font-size: 32px;
    }

    .infoLivro h3 {
        margin: 5px 0 15px;
        font-weight: normal;
        font-size: 20px;
    }

    .infoLivro p {
        line-height: 1.6;
        margin-top: 10px;
    }

    /* DIREITA */
    .direita {
        width: 30%;
        background: #00384d;
        padding: 30px;
        border-radius: 10px;
        height: fit-content;
    }

    .direita h2 {
        margin-top: 0;
    }

    select, input[type="date"] {
        width: 100%;
        padding: 10px;
        font-size: 16px;
        margin-top: 5px;
        margin-bottom: 20px;
        border-radius: 6px;
        border: none;
    }

    .btn {
        width: 100%;
        display: block;
        text-align: center;
        background: #00a88f;
        padding: 12px;
        border-radius: 8px;
        font-size: 20px;
        color: white;
        text-decoration: none;
        margin-top: 10px;
    }
</style>
</head>

<body>

<div class="container">

    <!-- ESQUERDA: capa + infos -->
    <div class="esquerda">
        <img src="<?= $livro['imagem_capa'] ?>" alt="Capa">

        <div class="infoLivro">
            <h1><?= $livro['titulo'] ?></h1>
            <h3><?= $livro['autor'] ?></h3>
            <p><?= $livro['descricao'] ?></p>
        </div>
    </div>

    <!-- DIREITA: datas -->
    <div class="direita">
        <h2>Local da biblioteca</h2>
        <p>Av. Francisco Glicério – Vila Lídia,<br>Campinas – SP, 13023-101</p>

        <form action="confirmar_pedido.php" method="POST">

            <input type="hidden" name="id_livro" value="<?= $livro['id_livro'] ?>">

            <label>Data de retirada:</label>
            <select name="data_retirada" required>
                <?php foreach ($datasRetirada as $d): ?>
                    <option value="<?= $d ?>"><?= $d ?></option>
                <?php endforeach; ?>
            </select>

            <label>Data de devolução:</label>
            <select name="data_devolucao" required>
                <?php foreach ($datasDevolucao as $d): ?>
                    <option value="<?= $d ?>"><?= $d ?></option>
                <?php endforeach; ?>
            </select>

            <button class="btn">MARCAR</button>
        </form>
    </div>

</div>

</body>
</html>
