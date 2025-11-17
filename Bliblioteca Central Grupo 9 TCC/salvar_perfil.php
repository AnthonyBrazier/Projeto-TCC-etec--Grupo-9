<?php
session_start();
require "conexao.php";

// IMPEDIR ACESSO DIRETO SEM LOGIN
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id_usuario'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$senha_antiga = $_POST['senha_antiga'];
$senha_nova = $_POST['senha_nova'];

// BUSCAR SENHA ATUAL NO BANCO
$stmt = $pdo->prepare("SELECT senha FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id]);
$dados = $stmt->fetch(PDO::FETCH_ASSOC);

$senhaAtualBanco = $dados['senha'];

// VERIFICAR SE QUER TROCAR SENHA
$trocarSenha = false;

if (!empty($senha_antiga) && !empty($senha_nova)) {
    if (!password_verify($senha_antiga, $senhaAtualBanco)) {
        $erro = "A senha antiga está incorreta!";
    } else {
        $trocarSenha = true;
        $senhaHash = password_hash($senha_nova, PASSWORD_DEFAULT);
    }
}

// SE NÃO TIVER ERRO, ATUALIZA DADOS
if (!isset($erro)) {

    // Atualização normal sem trocar senha
    if (!$trocarSenha) {
        $stmt = $pdo->prepare("
            UPDATE usuarios 
            SET nome = ?, email = ?, telefone = ? 
            WHERE id_usuario = ?
        ");
        $stmt->execute([$nome, $email, $telefone, $id]);
    } 
    // Atualização com troca de senha
    else {
        $stmt = $pdo->prepare("
            UPDATE usuarios 
            SET nome = ?, email = ?, telefone = ?, senha = ?
            WHERE id_usuario = ?
        ");
        $stmt->execute([$nome, $email, $telefone, $senhaHash, $id]);
    }

    // Atualiza também o nome exibido na sessão
    $_SESSION['nome'] = $nome;

    $sucesso = true;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Atualizando...</title>

<!-- SWEETALERT POPUP -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>

<?php if (isset($sucesso)) : ?>

<script>
Swal.fire({
    icon: "success",
    title: "Alterações salvas!",
    text: "Seu perfil foi atualizado com sucesso.",
    confirmButtonColor: "#008b88"
}).then(() => {
    window.location.href = "perfil.php";
});
</script>

<?php else: ?>

<script>
Swal.fire({
    icon: "error",
    title: "Erro!",
    text: "<?= $erro ?>",
    confirmButtonColor: "#d33"
}).then(() => {
    window.location.href = "perfil.php";
});
</script>

<?php endif; ?>

</body>
</html>
