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

<style>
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