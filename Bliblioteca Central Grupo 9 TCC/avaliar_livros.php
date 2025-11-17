<?php
session_start();
include "conexao2.php";

// Verifica login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$mensagem = "";

// -----------------------------
// 1) Enviar avaliação (SEM NOTA)
// -----------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_livro = $_POST['id_livro'];
    $comentario = $_POST['comentario'];

    $sql_insert = "INSERT INTO avaliacoes (id_usuario, id_livro, comentario)
                   VALUES ('$id_usuario', '$id_livro', '$comentario')";

    if ($conn->query($sql_insert)) {
        $mensagem = "Avaliação enviada com sucesso!";
    } else {
        $mensagem = "Erro ao enviar avaliação: " . $conn->error;
    }
}

// -----------------------------
// 2) Buscar livros do usuário
// -----------------------------
$sql_livros = "
SELECT DISTINCT l.id_livro, l.titulo, l.autor, l.imagem_capa
FROM pedidos p
INNER JOIN livros l ON p.id_livro = l.id_livro
WHERE p.id_usuario = $id_usuario
ORDER BY l.titulo ASC
";

$result_livros = $conn->query($sql_livros);
$lista_livros = [];
while ($row = $result_livros->fetch_assoc()) {
    $lista_livros[] = $row;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Avaliar Livro</title>

<style>
body {
    background-color: #043447;
    font-family: Arial, sans-serif;
    color: white;
    margin: 0;
}

.container {
    text-align: center;
    padding: 40px;
}

.card {
    background: #07425A;
    padding: 40px;
    max-width: 900px;
    margin: auto;
    border-radius: 12px;
}

.select-box {
    margin-bottom: 25px;
}

select {
    padding: 12px;
    width: 60%;
    border-radius: 8px;
    font-size: 16px;
}

.livro {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 25px;
    margin: 30px 0;
}

.livro img {
    width: 140px;
    height: 200px;
    object-fit: cover;
    border-radius: 6px;
}

.feedback-box {
    background: #EDEDED;
    padding: 25px;
    border-radius: 18px;
    color: #333;
    width: 90%;
    margin: auto;
}

textarea {
    width: 100%;
    height: 200px;
    border: none;
    resize: none;
    outline: none;
    background: #EDEDED;
    font-size: 17px;
}

.char-count {
    text-align: right;
    font-size: 14px;
    color: #555;
}

button {
    margin-top: 20px;
    background: #00A86B;
    padding: 12px 25px;
    border: none;
    color: white;
    font-size: 18px;
    cursor: pointer;
    border-radius: 10px;
}

button:hover {
    background: #11BF7F;
}

.mensagem {
    margin-bottom: 15px;
    font-size: 18px;
    color: #00FFAA;
}
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="container">

<div class="card">

    <?php if ($mensagem != ""): ?>
        <p class="mensagem"><?= $mensagem ?></p>
    <?php endif; ?>

    <h2>Feedback do Livro</h2>

    <!-- SELECIONAR LIVRO -->
    <div class="select-box">
        <select id="selectLivro">
            <option value="">Selecione um livro</option>

            <?php foreach ($lista_livros as $livro): ?>
                <option value="<?= $livro['id_livro'] ?>"
                        data-titulo="<?= $livro['titulo'] ?>"
                        data-autor="<?= $livro['autor'] ?>"
                        data-capa="<?= $livro['imagem_capa'] ?>">
                    <?= $livro['titulo'] ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <!-- EXIBIÇÃO DO LIVRO -->
    <div id="livroBox" style="display:none;">
        <div class="livro">
            <img id="capaLivro" src="">
            <div>
                <h2 id="tituloLivro"></h2>
                <p id="autorLivro"></p>
            </div>
        </div>

        <form method="POST">

            <input type="hidden" name="id_livro" id="idLivroInput">

            <div class="feedback-box">

                <textarea id="comentario" name="comentario"
                    maxlength="255"
                    placeholder="Dê o seu feedback sobre o Livro!"
                    required></textarea>

                <div class="char-count" id="contador">0/255</div>

            </div>

            <button type="submit">Enviar Feedback</button>
        </form>
    </div>

</div>
</div>

<script>
// Atualiza contador
document.getElementById("comentario").addEventListener("input", () => {
    document.getElementById("contador").innerText =
        comentario.value.length + "/255";
});

// Mostrar informações do livro
document.getElementById("selectLivro").addEventListener("change", function() {
    let option = this.options[this.selectedIndex];

    if (option.value === "") {
        document.getElementById("livroBox").style.display = "none";
        return;
    }

    document.getElementById("livroBox").style.display = "block";

    document.getElementById("tituloLivro").textContent = option.dataset.titulo;
    document.getElementById("autorLivro").textContent = option.dataset.autor;
    document.getElementById("capaLivro").src = option.dataset.capa;
    document.getElementById("idLivroInput").value = option.value;
});
</script>

<!-- SIDEBAR -->

<?php include "sidebar.php"; ?>

</body>
</html>
