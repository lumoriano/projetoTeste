<?php
require_once('factory/conexao.php');
$conn = new caminho();
$sql = "SELECT produto_nome, produto_preco, produto_descricao, produto_modelo, produto_contato, foto FROM tbproduto";
$stmt = $conn->getConn()->prepare($sql);
$stmt->execute();
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <title>Catálogo de Produtos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #121212;
            color: #fff;
            line-height: 1.6;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(90deg, #1f1f1f, #2c2c2c);
            padding: 10px 40px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.5);
        }

        header img {
            display: block;
        }

        .login {
            list-style: none;
            display: flex;
            align-items: center;
        }

        .login a {
            color: #fff;
            text-decoration: none;
            font-size: 15px;
            letter-spacing: 1px;
            border-radius: 6px;
            transition: 0.3s;
            border: 1px solid transparent;
        }

        .login a:hover {
            border: 1px solid #fcfffdff;
        }

        .container {
            position: relative;
            height: 85vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('imagens/telafundo.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.5;
            z-index: 0;
        }

        .container h1 {
            position: relative;
            z-index: 1;
            text-align: center;
            font-size: 60px;
            font-weight: bold;
            color: #fff;
            opacity: 1;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
            margin-top: 40px;
            padding: 30px;
        }

        .card {
            background: #1e1e1e;
            border-radius: 12px;
            padding: 18px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.6);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.8);
        }

        .card img {
            max-width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .card h2 {
            font-size: 18px;
            margin: 8px 0;
            color: #fff;
        }

        .card p {
            font-size: 14px;
            margin: 4px 0;
            color: #ccc;
        }

        .card .preco {
            margin-top: 10px;
            font-weight: bold;
            font-size: 18px;
            color: #4caf50;
        }

        footer {
            background: #1f1f1f;
            text-align: center;
            padding: 15px;
            margin-top: 40px;
            font-size: 14px;
            color: #aaa;
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">
            <img src="imagens/logo.png" alt="logo da empresa" width="90" height="90">
        </div>
        <ul class="login">
            <img src="imagens/imagem-perfil.png" alt="logo perfil" width="40" height="40">
            <li><a href="view/login.php">LOGIN</a></li>
        </ul>
    </header>

    <div class="container">
        <h1>SEJA BEM VINDO</h1>
    </div>

    <div class="grid">
        <?php foreach ($produtos as $p): ?>
            <div class="card">
                <img src="fotos/<?php echo $p['foto']; ?>" alt="Imagem do produto">
                <h2><?php echo $p['produto_nome']; ?></h2>
                <p><?php echo $p['produto_descricao']; ?></p>
                <p><b>Modelo:</b> <?php echo $p['produto_modelo']; ?></p>
                <p><b>Contato:</b> <?php echo $p['produto_contato']; ?></p>
                <p class="preco">R$ <?php echo number_format($p['produto_preco'], 2, ',', '.'); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>