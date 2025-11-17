<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// Conexão
$host = "localhost";
$user = "root";
$pass = "";
$db = "biblioteca";

$conn = new mysqli($host, $user, $pass, $db);

// Verifica ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Livro inválido!";
    exit;
}

$id_livro = $_GET['id'];

// Buscar livro no banco
$sql = "SELECT * FROM livros WHERE id_livro = $id_livro LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Livro não encontrado.";
    exit;
}

$livro = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title><?= $livro['titulo'] ?></title>

<style>
body {
    margin: 0;
    background-color: #043447;
    font-family: Arial, sans-serif;
    color: white;
}

.container {
    max-width: 1000px;
    margin: auto;
    padding: 40px;
    display: flex;
    gap: 40px;
}

.capa {
    width: 280px;
    height: 400px;
    border-radius: 10px;
    object-fit: cover;
}

.info {
    flex: 1;
}

.info h1 {
    font-size: 38px;
    margin-bottom: 10px;
}

.info h3 {
    font-size: 22px;
    margin-top: 5px;
    opacity: 0.8;
}

.info p {
    margin-top: 20px;
    font-size: 17px;
    line-height: 1.5;
}

.btn-reservar {
    margin-top: 30px;
    background: #00A86B;
    padding: 12px 22px;
    border-radius: 8px;
    border: none;
    color: white;
    font-size: 18px;
    cursor: pointer;
}

.btn-reservar:hover {
    background: #11BF7F;
}
</style>

</head>
<body>

<?php include "header.php"; ?>

<div class="container">

    <!-- CAPA -->
    <img src="<?= $livro['imagem_capa'] ?>" class="capa">

    <!-- INFORMAÇÕES -->
    <div class="info">
        <h1><?= $livro['titulo'] ?></h1>
        <h3><?= $livro['autor'] ?></h3>

        <p><b>Gênero:</b> <?= $livro['genero'] ?></p>
        <p><b>Ano:</b> <?= $livro['ano_publicacao'] ?></p>

        <p><?= nl2br($livro['descricao']) ?></p>

        <a href="pedido.php?id=<?= $livro['id_livro'] ?>" class="btn-reservar">Reservar Livro</a>
        
    </div>

</div>

<!-- IMPORTA A SIDEBAR -->
    <?php include "sidebar.php"; ?>
    
</body>
</html>
