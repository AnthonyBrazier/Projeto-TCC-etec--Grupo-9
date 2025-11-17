<?php
session_start();

// SE NÃO ESTIVER LOGADO → VOLTA PARA LOGIN
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// LOGOUT PELO MESMO ARQUIVO
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

// CONEXÃO PDO
require "conexao.php";

// BUSCAR DADOS DO USUÁRIO
$stmt = $pdo->prepare("SELECT nome, email, telefone FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$_SESSION['id_usuario']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Perfil do Usuário</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #e3e3e3;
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
        font-weight: bold;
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
        color: white;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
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

    /* CONTEÚDO DO PERFIL */
    .perfil-container {
        width: 80%;
        margin: 40px auto;
        background: #e3e3e3;
        padding: 30px;
    }

    .perfil-header {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .perfil-header img {
        width: 110px;
        border-radius: 15px;
    }

    h1 {
        font-weight: normal;
        font-size: 30px;
    }

    hr {
        border: none;
        border-top: 3px solid #008b88;
        margin: 25px 0;
    }

    .form-linha {
        display: flex;
        align-items: center;
        margin: 18px 0;
    }

    .form-linha label {
        width: 220px;
        font-size: 20px;
    }

    .form-linha input {
        width: 400px;
        height: 35px;
        font-size: 17px;
        padding-left: 8px;
        border: 2px solid #555;
        border-radius: 4px;
    }

    .btn-salvar {
        background: #008b88;
        color: white;
        padding: 10px 40px;
        border-radius: 25px;
        font-size: 20px;
        border: none;
        cursor: pointer;
        float: right;
        margin-top: 15px;
    }
</style>

</head>
<body>

<header>

    <div>
        <img src="https://cdn.discordapp.com/attachments/1439611819558830274/1439635989768311061/bibliotecafoto.png?ex=691b3cff&is=6919eb7f&hm=c524900d62f56766a255e2d2c488a80ef198eee6889f0d0397f929156decb466&"
             alt="Logo" style="height: 40px;">
    </div>

    <nav>
        <a href="index.php">HOME</a>
        <a href="explorar.php">EXPLORAR</a>
        <a href="sobre.php">SOBRE</a>
        <a href="perfil.php">PERFIL</a>
        <a class="usuario-btn" id="openSidebar"><?= $_SESSION['nome'] ?></a>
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

<!-- CONTEÚDO DO PERFIL -->
<div class="perfil-container">

    <div class="perfil-header">
        <img src="https://cdn-icons-png.flaticon.com/512/706/706830.png">
        <h1>Minha Conta</h1>
    </div>

    <hr>

    <form method="POST" action="salvar_perfil.php">

        <div class="form-linha">
            <label>Nome Completo</label>
            <input type="text" name="nome" value="<?= $usuario['nome'] ?>">
        </div>

        <div class="form-linha">
            <label>E-mail</label>
            <input type="email" name="email" value="<?= $usuario['email'] ?>">
        </div>

        <div class="form-linha">
            <label>Telefone</label>
            <input type="text" name="telefone" value="<?= $usuario['telefone'] ?>">
        </div>

        <div class="form-linha">
            <label>Senha antiga</label>
            <input type="password" name="senha_antiga">
        </div>

        <div class="form-linha">
            <label>Senha nova</label>
            <input type="password" name="senha_nova">
        </div>

        <button class="btn-salvar">Salvar</button>
    </form>

</div>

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
