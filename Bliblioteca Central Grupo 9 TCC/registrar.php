<?php
// =============================
// CONEXÃO COM O BANCO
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
// PROCESSAMENTO DO FORMULÁRIO
// =============================
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // segurança!

    // Verifica se email já existe
    $check = $conn->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $mensagem = "❌ Este e-mail já está cadastrado!";
    } else {
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, telefone, email, senha) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nome, $telefone, $email, $senha);

        if ($stmt->execute()) {
            $mensagem = "✅ Cadastro realizado com sucesso!";
        } else {
            $mensagem = "❌ Erro ao cadastrar usuário!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Registrar - Biblioteca</title>
<style>
    body {
        margin: 0;
        padding: 0;
        background-color: #003b57;
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    img {
        position: absolute;
        top: 25px;
        left: 25px;
        background: white;
        width: 140px;
        padding: 10px;
        border-radius: 15px;
        font-weight: bold;
        color: #004d40;
        text-align: center;
        font-size: 14px;
    }

    .card {
        width: 370px;
        background-color: #009688;
        border-radius: 30px;
        padding: 35px;
        text-align: center;
        color: white;
    }

    .card h2 {
        margin-bottom: 25px;
    }

    label {
        display: block;
        text-align: left;
        margin-bottom: 5px;
        font-size: 13px;
    }

    input {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 20px;
        border: 2px solid white;
        background: transparent;
        color: white;
        outline: none;
        font-size: 15px;
    }

    .btn {
        width: 150px;
        padding: 10px;
        border-radius: 20px;
        background: #003b57;
        border: none;
        color: white;
        cursor: pointer;
        font-size: 15px;
        margin-top: 10px;
    }

    .btn:hover {
        opacity: 0.8;
    }

    .login-link {
        margin-top: 15px;
        font-size: 14px;
    }

    .login-link a {
        color: white;
        font-weight: bold;
        text-decoration: none;
    }

    .msg {
        margin-bottom: 15px;
        font-size: 15px;
        font-weight: bold;
    }
</style>
</head>
<body>

<div>
    <img src="https://cdn.discordapp.com/attachments/1439611819558830274/1439727042534047854/image.png?ex=691b91cb&is=691a404b&hm=b4e5c82fab98a5c6b4eb4015c85ac516fc4c82ef236a61bb4daee25db7cfd10e&" 
         alt="Logo Biblioteca"
         style="height: 100px;">
</div>

<div class="card">

    <h2>REGISTRAR</h2>

    <?php if ($mensagem != ""): ?>
        <div class="msg"><?= $mensagem ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>NOME</label>
        <input type="text" name="nome" required>

        <label>TELEFONE</label>
        <input type="text" name="telefone">

        <label>EMAIL</label>
        <input type="email" name="email" required>

        <label>SENHA</label>
        <input type="password" name="senha" required>

        <button type="submit" class="btn">CADASTRAR</button>
    </form>

    <div class="login-link">
        Já possui um cadastro? <br>
        <a href="login.php">LOGIN</a>
    </div>
</div>

</body>
</html>