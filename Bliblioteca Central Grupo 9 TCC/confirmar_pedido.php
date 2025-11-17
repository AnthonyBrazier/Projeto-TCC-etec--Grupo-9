<?php
session_start();

// Se o usuário não estiver logado, volta para o login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// Conexão com banco
$pdo = new PDO("mysql:host=localhost;dbname=biblioteca;charset=utf8", "root", "");

// Recebendo dados do formulário
$id_usuario = $_SESSION['id_usuario'];
$id_livro = $_POST['id_livro'] ?? 0;
$data_retirada = $_POST['data_retirada'] ?? "";
$data_devolucao = $_POST['data_devolucao'] ?? "";

// Converter datas "dd/mm | hora" → YYYY-MM-DD
function converterData($dataTexto) {
    $partes = explode(" |", $dataTexto);
    $data = DateTime::createFromFormat("d/m", $partes[0]);
    $data->setDate(date("Y"), $data->format("m"), $data->format("d"));
    return $data->format("Y-m-d");
}

$data_retirada_sql  = converterData($data_retirada);
$data_devolucao_sql = converterData($data_devolucao);

// Inserir pedido no banco
$stmt = $pdo->prepare("
    INSERT INTO pedidos (id_usuario, id_livro, data_retirada, data_entrega)
    VALUES (?, ?, ?, ?)
");

$stmt->execute([$id_usuario, $id_livro, $data_retirada_sql, $data_devolucao_sql]);

// Buscar informações do livro para exibir no pop-up
$stmtLivro = $pdo->prepare("SELECT titulo, autor, imagem_capa FROM livros WHERE id_livro = ?");
$stmtLivro->execute([$id_livro]);
$livro = $stmtLivro->fetch(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Pedido Confirmado</title>

<style>
body {
    margin: 0;
    padding: 0;
    background: rgba(0,0,0,0.6);
    font-family: Arial;
}

.popup {
    width: 60%;
    background: white;
    color: black;
    padding: 40px;
    border-radius: 30px;
    margin: 80px auto;
    text-align: center;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.popup img {
    width: 120px;
    border-radius: 8px;
}

.texto {
    text-align: left;
    width: 60%;
}

.sucesso {
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 20px;
}

.ok {
    width: 70px;
}

/* BOTÃO VOLTAR */
.btn-voltar {
    display: inline-block;
    margin-top: 25px;
    background: #00a88f;
    padding: 12px 22px;
    border-radius: 10px;
    color: white;
    text-decoration: none;
    font-size: 18px;
    font-weight: bold;
    transition: 0.2s ease-in-out;
}

.btn-voltar:hover {
    background: #008f77;
}
</style>

</head>
<body>

<div class="popup">
    <div class="texto">
        <div class="sucesso">Pedido Confirmado com sucesso!</div>

        <img src="<?= $livro['imagem_capa'] ?>" alt="Capa">

        <h3><?= $livro['titulo'] ?></h3>
        <p><?= $livro['autor'] ?></p>

        <p><b>Data de retirada:</b> <?= $data_retirada ?></p>
        <p><b>Data de devolução:</b> <?= $data_devolucao ?></p>

        <!-- BOTÃO VOLTAR -->
        <a href="index.php" class="btn-voltar">Voltar à página inicial</a>
    </div>

    <img class="ok" src="https://cdn-icons-png.flaticon.com/512/845/845646.png">
</div>

</body>
</html>
