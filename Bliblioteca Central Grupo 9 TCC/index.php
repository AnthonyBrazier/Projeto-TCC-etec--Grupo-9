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

// =============================
// BUSCA REAL NO BANCO
// =============================
$pesquisa = "";
$query = "SELECT id_livro, titulo, autor, imagem_capa FROM livros";

if (isset($_GET['q']) && $_GET['q'] != "") {
    $pesquisa = $_GET['q'];

    $query = "SELECT id_livro, titulo, autor, imagem_capa 
              FROM livros 
              WHERE titulo LIKE '%$pesquisa%' 
                 OR autor LIKE '%$pesquisa%' 
                 OR genero LIKE '%$pesquisa%' ";
}

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Biblioteca Central</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #003b57;
    }

    /* HEADER */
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

    /* BANNER */
    .banner {
        width: 100%;
        height: 260px;
        background: url('https://cdn.discordapp.com/attachments/1439611819558830274/1439634202478776330/photo-1521587760476-6c12a4b040da.png?ex=691b3b54&is=6919e9d4&hm=5109c4f2bc7ac049d44e82c53b0d676be30016b735da3a146d7df8c60546b584&');
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .search-box {
        background: rgba(255, 255, 255, 0.9);
        padding: 10px 20px;
        border-radius: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        width: 330px;
    }

    .search-box input {
        border: none;
        outline: none;
        width: 100%;
        font-size: 16px;
        background: transparent;
    }

    /* CARROSSEL */
    .carrossel-container {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-top: 40px;
    }

    .carrossel {
        display: flex;
        gap: 25px;
        overflow-x: auto;
        scroll-behavior: smooth;
        padding: 10px;
    }

    .item {
        width: 150px;
        height: 200px;
        border-radius: 5px;
        background-size: cover;
        background-position: center;
        flex-shrink: 0;
        cursor: pointer;
    }

    .mensagem {
        color: white;
        margin-top: 20px;
        text-align: center;
        font-size: 20px;
        opacity: 0.8;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
        width: 300px;
        height: 100vh;
        background-color: #008b88;
        position: fixed;
        top: 0;
        right: -300px;
        left: auto;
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

<header>

    <div>
    <img src="https://cdn.discordapp.com/attachments/1439611819558830274/1439635989768311061/bibliotecafoto.png?ex=691b3cff&is=6919eb7f&hm=c524900d62f56766a255e2d2c488a80ef198eee6889f0d0397f929156decb466&" 
         alt="Logo Biblioteca"
         style="height: 40px;">
</div>

    <nav
    <a href="index.php"></a>
    <a href="index.php">HOME</a>
    <a href="explorar.php">EXPLORAR</a>
    <a href="sobre.php">SOBRE</a>
    <a href="perfil.php">PERFIL</a>
    <a class="usuario-btn" href="#" id="openSidebar"><?= $_SESSION['nome'] ?></a>
</nav>

</header>

<!-- PESQUISA -->
<div class="banner">
    <form class="search-box" method="GET" action="index.php">
        <input type="text" name="q" placeholder="Pesquisar..." value="<?= $pesquisa ?>">
        🔍
    </form>
</div>

<h2 style="color: white; text-align: center; margin-top: 25px; font-weight: normal;">
    <?= $pesquisa ? "Resultados para: <b>$pesquisa</b>" : "Livros Populares" ?>
</h2>

<div class="carrossel-container">
    <div class="carrossel">

        <?php
if ($result->num_rows > 0) {
    while ($livro = $result->fetch_assoc()) {

        $capa = $livro['imagem_capa'] ? $livro['imagem_capa'] : 
        "https://via.placeholder.com/150x200/00ff00/000000?text=Sem+Capa";

        echo "
        <a href='livro.php?id={$livro['id_livro']}' style='text-decoration:none;'>
            <div class='item' style=\"background-image: url('$capa')\"></div>
        </a>";
    }
} else {
    echo "<div class='mensagem'>Nenhum livro encontrado.</div>";
}
?>


    </div>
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
