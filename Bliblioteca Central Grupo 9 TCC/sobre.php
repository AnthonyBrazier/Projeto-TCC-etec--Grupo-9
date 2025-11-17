<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre - Biblioteca Central</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css"> 

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #043447;
            color: white;
        }

        /* Conteúdo da página */
        .sobre-container {
            margin-left: 260px; 
            padding: 40px;
        }

        .sobre-box {
            background-color: #09485F;
            padding: 40px;
            border-radius: 12px;
            max-width: 900px;
            margin-bottom: 40px;
        }

        .sobre-titulo {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .sobre-logo img {
            width: 60px;
        }

        .sobre-texto {
            font-size: 18px;
            line-height: 1.6;
        }

        .criadores-box {
            background-color: #09485F;
            padding: 40px;
            border-radius: 12px;
            max-width: 900px;
        }

        .criadores-titulo {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .criadores-titulo i {
            font-size: 40px;
        }
    </style>

</head>
<body>

    <!-- IMPORTA O HEADER -->
    <?php include "header.php"; ?>

    <!-- IMPORTA A SIDEBAR -->
    <?php include "sidebar.php"; ?>

    <div class="sobre-container">

        <!-- SEÇÃO 1 - SOBRE A BIBLIOTECA -->
        <div class="sobre-box">
            <div class="sobre-titulo">
                <div>
    <img src="https://cdn.discordapp.com/attachments/1439611819558830274/1439635989768311061/bibliotecafoto.png?ex=691b3cff&is=6919eb7f&hm=c524900d62f56766a255e2d2c488a80ef198eee6889f0d0397f929156decb466&" 
         alt="Logo Biblioteca"
         style="height: 50px;">
</div>
                Sobre a Biblioteca Central
            </div>

            <div class="sobre-texto">
                A Biblioteca Central é uma plataforma digital desenvolvida para oferecer uma experiência simples, prática e moderna no aluguel de livros. Nosso objetivo é aproximar leitores do conhecimento, reunindo em um só lugar um catálogo organizado, acessível e sempre atualizado. <br><br>

                Aqui, você encontra informações completas sobre cada título — como capa, autor e sinopse — e pode realizar o aluguel de forma rápida e intuitiva. Também é possível acompanhar suas retiradas, datas de devolução e manter sua própria lista de livros favoritos. <br><br>

                A Biblioteca Central foi criada para todos que desejam explorar novos mundos, estudar, aprender e viver boas histórias com apenas alguns cliques.
            </div>
        </div>

        <!-- SEÇÃO 2 - CRIADORES -->
        <div class="criadores-box">
            <div class="criadores-titulo">
                <i class="fa-regular fa-user"></i>
                Criadores
            </div>

            <div class="sobre-texto">
                A plataforma Biblioteca Central foi idealizada e desenvolvida por André Bellin, Anthony Brazier, Nicolly Tito e Victor Fernandes. <br><br>

                Unindo tecnologia, criatividade e dedicação, o grupo criou um ambiente digital pensado para facilitar o acesso à leitura e modernizar a forma como livros são alugados e organizados.
            </div>
        </div>

    </div>

</body>
</html>
