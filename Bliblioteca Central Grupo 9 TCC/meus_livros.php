<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// =============================
// CONEXÃO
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
// BUSCAR PEDIDOS DO USUÁRIO
// =============================
$idUsuario = $_SESSION['id_usuario'];

$query = "
SELECT 
    p.data_retirada,
    p.data_entrega,
    p.status,
    l.titulo,
    l.autor,
    l.imagem_capa
FROM pedidos p
INNER JOIN livros l ON l.id_livro = p.id_livro
WHERE p.id_usuario = $idUsuario
ORDER BY p.data_pedido DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Meus Livros</title>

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
        font-size: 18px;
        box-sizing: border-box;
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

    /* TÍTULO */
    h2 {
        text-align: center;
        color: white;
        margin-top: 30px;
        font-weight: normal;
    }

    /* LISTA DE LIVROS */
    .livro-box {
        width: 85%;
        margin: 25px auto;
        background: #004c6d;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        border-radius: 10px;
        border-bottom: 2px solid #006b88;
        color: white;
    }

    .livro-info {
        display: flex;
        gap: 20px;
    }

    .livro-capa {
        width: 110px;
        height: 150px;
        border-radius: 5px;
        object-fit: cover;
    }

    .datas {
        text-align: right;
        font-size: 15px;
    }

    .status-tag {
        padding: 4px 12px;
        border-radius: 12px;
        font-weight: bold;
        display: inline-block;
        margin-top: 5px;
    }

    .pendente { background: #c7d53d; color: #2d3400; }
    .retirado { background: #33a9ff; color: #00263d; }
    .entregue { background: #2ecc71; color: #003d1d; }
    .atrasado { background: #ff4d4d; color: white; }

</style>
</head>

<body>

<!-- HEADER -->
<header>
    <div>
        <img src="https://cdn.discordapp.com/attachments/1439611819558830274/1439635989768311061/bibliotecafoto.png?ex=691b3cff&is=6919eb7f&hm=c524900d62f56766a255e2d2c488a80ef198eee6889f0d0397f929156decb466&"
             style="height:40px;">
    </div>

    <nav>
        <a href="index.php">HOME</a>
        <a href="explorar.php">EXPLORAR</a>
        <a href="sobre.php">SOBRE</a>
        <a href="perfil.php">PERFIL</a>
        <a class="usuario-btn" href="#" id="openSidebar"><?= $_SESSION['nome'] ?></a>
    </nav>
</header>

<h2>Meus Livros</h2>

<?php
if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        $titulo = $row["titulo"];
        $capa = $row["imagem_capa"] ?: "https://via.placeholder.com/120x160?text=Sem+Capa";
        $retirada = $row["data_retirada"];
        $devolucao = $row["data_entrega"];
        $status = $row["status"];

        // =============================
        // CÁLCULO DE ATRASO AUTOMÁTICO
        // =============================
        $hoje = date("Y-m-d");

        if ($status != "entregue" && $devolucao < $hoje) {
            $status = "atrasado";
        }

        // SELECIONAR COR DA TAG
        $cor = [
            "pendente" => "pendente",
            "retirado" => "retirado",
            "entregue" => "entregue",
            "atrasado" => "atrasado"
        ][$status];
?>

<div class="livro-box">
    <div class="livro-info">
        <img src="<?= $capa ?>" class="livro-capa">

        <div>
            <h3><?= $titulo ?></h3>
        </div>
    </div>

    <div class="datas">
        <p>Data de retirada: <br><b><?= $retirada ?></b></p>
        <p>Data de devolução: <br><b><?= $devolucao ?></b></p>

        <span class="status-tag <?= $cor ?>">
            <?= ucfirst($status) ?>
        </span>
    </div>
</div>

<?php
    }
} else {
    echo "<p style='text-align:center;color:white;margin-top:30px;'>Você não possui livros registrados.</p>";
}
?>

<!-- SIDEBAR -->

<?php include "sidebar.php"; ?>

</body>
</html>
