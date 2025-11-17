<?php
session_start();

// Verifica login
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

$id_user = $_SESSION['id_usuario'];
$consulta = $conn->query("SELECT tipo FROM usuarios WHERE id_usuario = $id_user");
$dadosUsuario = $consulta->fetch_assoc();

if ($dadosUsuario['tipo'] !== 'admin') {
    echo "Acesso negado!";
    exit;
}

/* =======================================================
   ADICIONAR LIVRO
   ======================================================= */
if (isset($_POST['add_livro'])) {

    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $genero = $_POST['genero'];
    $ano = intval($_POST['ano']);
    $descricao = $_POST['descricao'];
    $disponivel = $_POST['disponivel'];
    $imagem = $_POST['imagem']; // agora é URL

    $sqlAdd = $conn->prepare("
        INSERT INTO livros (titulo, autor, genero, ano_publicacao, descricao, disponivel, imagem_capa)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $sqlAdd->bind_param("sssisss", $titulo, $autor, $genero, $ano, $descricao, $disponivel, $imagem);
    $sqlAdd->execute();

    header("Location: admin_pedidos.php?msg=livro_add_ok");
    exit;
}

/* =======================================================
   EDITAR LIVRO
   ======================================================= */
if (isset($_POST['edit_livro'])) {

    $id_livro = intval($_POST['id_livro']);
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $genero = $_POST['genero'];
    $ano = intval($_POST['ano']);
    $descricao = $_POST['descricao'];
    $disponivel = $_POST['disponivel'];
    $imagem = $_POST['imagem']; // URL nova (se enviada)

    $sql = $conn->prepare("
        UPDATE livros SET 
        titulo=?, autor=?, genero=?, ano_publicacao=?, descricao=?, disponivel=?, imagem_capa=?
        WHERE id_livro=?
    ");
    $sql->bind_param("sssisssi", $titulo, $autor, $genero, $ano, $descricao, $disponivel, $imagem, $id_livro);
    $sql->execute();

    header("Location: admin_pedidos.php?msg=livro_edit_ok");
    exit;
}

/* =======================================================
   BUSCAR PEDIDOS E LIVROS
   ======================================================= */
$pedidos = $conn->query("
SELECT 
    p.id_pedido, p.status, p.data_pedido, p.data_retirada, p.data_entrega,
    u.nome AS usuario, l.titulo AS livro
FROM pedidos p
JOIN usuarios u ON u.id_usuario = p.id_usuario
JOIN livros l ON l.id_livro = p.id_livro
ORDER BY p.data_pedido DESC
");

$livros = $conn->query("SELECT * FROM livros ORDER BY id_livro DESC");

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel Administrativo</title>

<style>
body {
    margin: 0;
    background-color: #022733;
    font-family: Arial;
    color: white;
}
.container {
    width: 92%;
    margin: auto;
    padding: 30px;
}
h1, h2 { text-align: center; }

table {
    width: 100%;
    border-collapse: collapse;
    background: #08475c;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 40px;
}
th, td {
    padding: 12px;
    text-align: center;
}
th { background: #0e607a; }
tr:nth-child(even) { background: #0a3948; }

input, textarea, select {
    width: 95%;
    padding: 8px;
    margin: 5px;
    border-radius: 8px;
}

button {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    background: #00A86B;
    color: white;
}
button:hover { background: #11BF7F; }

.form-box {
    background: #08475c;
    padding: 20px;
    border-radius: 12px;
}
img.capa {
    width: 60px;
    border-radius: 6px;
}

/* ======================= BOTÃO LOGOUT ======================= */
.btnLogout {
    position: fixed;
    top: 15px;
    left: 15px;
    background: #b81c1c;
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    border: 2px solid #ff4a4a;
}
.btnLogout:hover {
    background: #ff4a4a;
}
</style>
</head>
<body>

<!-- BOTÃO DE SAIR -->
<a href="login.php" class="btnLogout">Sair</a>

<div class="container">

<!-- ======================= 1 - PEDIDOS ====================== -->
<h1>Pedidos</h1>

<table>
<tr>
    <th>ID</th>
    <th>Usuário</th>
    <th>Livro</th>
    <th>Pedido</th>
    <th>Retirada</th>
    <th>Entrega</th>
    <th>Status</th>
    <th>Alterar</th>
</tr>

<?php while ($p = $pedidos->fetch_assoc()): ?>
<tr>
    <td><?= $p['id_pedido'] ?></td>
    <td><?= $p['usuario'] ?></td>
    <td><?= $p['livro'] ?></td>
    <td><?= $p['data_pedido'] ?></td>
    <td><?= $p['data_retirada'] ?: '-' ?></td>
    <td><?= $p['data_entrega'] ?: '-' ?></td>

    <td><?= $p['status'] ?></td>

    <td>
        <form method="POST">
            <input type="hidden" name="id_pedido" value="<?= $p['id_pedido'] ?>">
            <select name="status">
                <option>Pendente</option>
                <option>Retirado</option>
                <option>Entregue</option>
                <option>Atrasado</option>
                <option>Cancelado</option>
            </select>
            <button>Salvar</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>

<!-- ======================= 2 - ADICIONAR LIVRO ====================== -->
<h2>Adicionar Livro</h2>

<div class="form-box">
<form method="POST">

    <input type="text" name="titulo" placeholder="Título" required>
    <input type="text" name="autor" placeholder="Autor" required>
    <input type="text" name="genero" placeholder="Gênero" required>
    <input type="number" name="ano" placeholder="Ano" required>
    <textarea name="descricao" placeholder="Descrição" required></textarea>

    <input type="text" name="imagem" placeholder="URL da capa (ex: https://...)" required>

    <select name="disponivel">
        <option value="1">Disponível</option>
        <option value="0">Indisponível</option>
    </select>

    <button name="add_livro">Adicionar</button>
</form>
</div>

<!-- ======================= 3 - EDITAR LIVROS ====================== -->
<h2>Editar Livros</h2>

<table>
<tr>
    <th>ID</th>
    <th>Capa</th>
    <th>Título</th>
    <th>Autor</th>
    <th>Gênero</th>
    <th>Ano</th>
    <th>Editar</th>
</tr>

<?php while ($l = $livros->fetch_assoc()): ?>
<tr>
    <td><?= $l['id_livro'] ?></td>

    <td>
        <?php if ($l['imagem_capa']): ?>
            <img class="capa" src="<?= $l['imagem_capa'] ?>">
        <?php else: ?>
            Sem capa
        <?php endif; ?>
    </td>

    <td><?= $l['titulo'] ?></td>
    <td><?= $l['autor'] ?></td>
    <td><?= $l['genero'] ?></td>
    <td><?= $l['ano_publicacao'] ?></td>

    <td>
        <form method="POST">
            <input type="hidden" name="id_livro" value="<?= $l['id_livro'] ?>">

            <input type="text" name="titulo" value="<?= $l['titulo'] ?>" required>
            <input type="text" name="autor" value="<?= $l['autor'] ?>" required>
            <input type="text" name="genero" value="<?= $l['genero'] ?>" required>
            <input type="number" name="ano" value="<?= $l['ano_publicacao'] ?>" required>

            <textarea name="descricao"><?= $l['descricao'] ?></textarea>

            <input type="text" name="imagem" value="<?= $l['imagem_capa'] ?>" placeholder="URL da capa">

            <select name="disponivel">
                <option value="1" <?= $l['disponivel'] ? 'selected':'' ?>>Disponível</option>
                <option value="0" <?= !$l['disponivel'] ? 'selected':'' ?>>Indisponível</option>
            </select>

            <button name="edit_livro">Salvar</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>
