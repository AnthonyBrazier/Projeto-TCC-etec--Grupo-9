<?php
// =============================
// INICIAR SESSÃO
// =============================
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// =============================
// LOGOUT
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
$pdo = new PDO("mysql:host=localhost;dbname=biblioteca;charset=utf8", "root", "");

// ID do livro atual
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Se nenhum ID for informado, pega o primeiro livro
if ($id == 0) {
    $query = $pdo->query("SELECT id_livro FROM livros ORDER BY id_livro LIMIT 1");
    $row = $query->fetch(PDO::FETCH_ASSOC);
    $id = $row['id_livro'];
}

// Livro atual
$stmt = $pdo->prepare("SELECT * FROM livros WHERE id_livro = ?");
$stmt->execute([$id]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

// Se não existir, volta para o início
if (!$livro) {
    header("Location: explorar.php");
    exit;
}

// Livro anterior
$stmtPrev = $pdo->prepare("SELECT id_livro FROM livros WHERE id_livro < ? ORDER BY id_livro DESC LIMIT 1");
$stmtPrev->execute([$id]);
$prev = $stmtPrev->fetch(PDO::FETCH_ASSOC);

// Livro posterior
$stmtNext = $pdo->prepare("SELECT id_livro FROM livros WHERE id_livro > ? ORDER BY id_livro ASC LIMIT 1");
$stmtNext->execute([$id]);
$next = $stmtNext->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Explorar</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #003b57;
        color: white;
    }

    /* HEADER / HUD */
    header {
        width: 100%;
        background-color: #008b88;
        padding: 20px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        box-sizing: border-box;
        font-size: 18px;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 100;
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

    /* CONTEÚDO */
    .conteudo {
        margin-top: 140px;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px;
        gap: 30px;
    }

    img {
        width: 270px;
        border-radius: 8px;
    }

    .livro {
        max-width: 650px;
    }
    .livro h1 {
        font-size: 32px;
        margin: 0;
    }
    .livro h3 {
        margin-top: 8px;
        font-weight: normal;
        font-size: 20px;
    }
    .livro p {
        margin-top: 20px;
        font-size: 18px;
        line-height: 1.6;
    }

    .btn {
        display: inline-block;
        margin-top: 30px;
        background: #00c4a7;
        color: white;
        padding: 12px 40px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 22px;
    }

    /* SETAS */
    .seta {
        background: white;
        color: black;
        border-radius: 50%;
        width: 55px;
        height: 55px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 30px;
        text-decoration: none;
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
</style>

</head>
<body>

<!-- HUD -->
<header>

    <div>
        <img_logo src="https://cdn.discordapp.com/attachments/1439611819558830274/1439635989768311061/bibliotecafoto.png?ex=691b3cff&is=6919eb7f&hm=c524900d62f56766a255e2d2c488a80ef198eee6889f0d0397f929156decb466&" 
             alt="Logo Biblioteca"
             style="height: 50px;">

             <style>
                img_logo {
                max-width: 100%;
                height: auto;
                }

             </style>
    </div>

    <nav>
        <a href="index.php">HOME</a>
        <a href="explorar.php">EXPLORAR</a>
        <a href="sobre.php">SOBRE</a>
        <a href="perfil.php">PERFIL</a>
        <a class="usuario-btn" href="#" id="openSidebar"><?= $_SESSION['nome'] ?></a>
    </nav>

</header>

<!-- CONTEÚDO PRINCIPAL -->
<div class="conteudo">

    <?php if ($prev): ?>
        <a class="seta" href="explorar.php?id=<?= $prev['id_livro'] ?>">&#8592;</a>
    <?php endif; ?>

    <img src="<?= $livro['imagem_capa'] ?>" alt="Capa do Livro">

    <div class="livro">
        <h1><?= $livro['titulo'] ?></h1>
        <h3><?= $livro['autor'] ?></h3>
        <p><?= $livro['descricao'] ?></p>

        <a class="btn" href="pedido.php?id=<?= $livro['id_livro'] ?>">EU QUERO</a>
    </div>

    <?php if ($next): ?>
        <a class="seta" href="explorar.php?id=<?= $next['id_livro'] ?>">&#8594;</a>
    <?php endif; ?>

</div>


<!-- ================= SIDEBAR ================= -->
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
