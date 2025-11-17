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

<style>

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

</style>