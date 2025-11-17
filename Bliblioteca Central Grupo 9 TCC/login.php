<?php
// ====================================
//  CONEXÃO COM O BANCO
// ====================================
$host = "localhost";
$user = "root";
$pass = "";
$db = "biblioteca";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro ao conectar: " . $conn->connect_error);
}

session_start();
$mensagem = "";

// ====================================
//  PROCESSAMENTO DO LOGIN
// ====================================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST["email"];
    $senha = $_POST["senha"];
    $tipo_selecionado = $_POST["tipo"];

    $stmt = $conn->prepare("SELECT id_usuario, nome, senha, tipo FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        // tipo selecionado x tipo do banco
        if ($tipo_selecionado !== $user["tipo"]) {
            $mensagem = "❌ Tipo incorreto! Você escolheu '$tipo_selecionado', mas sua conta é '$user[tipo]'.";
        }
        elseif (password_verify($senha, $user["senha"])) {

            // cria sessão
            $_SESSION["id_usuario"] = $user["id_usuario"];
            $_SESSION["nome"] = $user["nome"];
            $_SESSION["tipo"] = $user["tipo"];

            // redirecionamento
            if ($user["tipo"] === "admin") {
                header("Location: admin_pedidos.php");
            } else {
                header("Location: index.php");
            }
            exit;

        } else {
            $mensagem = "❌ Senha incorreta!";
        }

    } else {
        $mensagem = "❌ Usuário não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Login - Biblioteca</title>

<style>
    body {
        margin: 0;
        padding: 0;
        background-color: #009688;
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
    }

    .card {
        width: 360px;
        background-color: #003b57;
        border-radius: 30px;
        padding: 35px;
        text-align: center;
        color: white;
    }

    .card h2 {
        font-size: 28px;
        margin-bottom: 10px;
    }

    .msg {
        margin-bottom: 15px;
        font-size: 15px;
        font-weight: bold;
    }

    label {
        display: block;
        text-align: left;
        margin-bottom: 5px;
        font-size: 13px;
    }

    /* ---------------------------- */
    /* ALTERAÇÃO FEITA AQUI ↓↓↓↓↓↓↓ */
    /* ---------------------------- */
    input, select {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 20px;
        border: 2px solid white;
        background: #003b57;
        color: white;
        font-size: 15px;
        cursor: pointer;
    }

    select option {
        color: black;
    }
    /* ---------------------------- */
    /* FIM DA ALTERAÇÃO             */
    /* ---------------------------- */

    .btn {
        width: 120px;
        padding: 10px;
        border-radius: 20px;
        border: 2px solid white;
        background: transparent;
        color: white;
        cursor: pointer;
        margin-top: 10px;
    }

    .btn:hover {
        background: white;
        color: #003b57;
    }

    .cadastro {
        margin-top: 20px;
        font-size: 14px;
    }

    .cadastro a {
        color: white;
        font-weight: bold;
        text-decoration: none;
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

    <h2>LOGIN</h2>
    <p>Faça login e acesse seu aplicativo!</p>

    <?php if ($mensagem != ""): ?>
        <div class="msg"><?= $mensagem ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>EMAIL</label>
        <input type="email" name="email" placeholder="Digite seu e-mail" required>

        <label>SENHA</label>
        <input type="password" name="senha" placeholder="Digite sua senha" required>

        <label>VOCÊ É:</label>
        <select name="tipo" required>
            <option value="" disabled selected>Selecione</option>
            <option value="cliente">Cliente</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit" class="btn">Entrar</button>
    </form>

    <div class="cadastro">
        Ainda não possui um cadastro? <br>
        <a href="registrar.php">CADASTRE-SE</a>
    </div>

</div>

</body>
</html>
