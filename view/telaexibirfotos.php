<?php
require_once('../factory/conexao.php');
$conn = new caminho();
$sql = "SELECT id, produto_nome, produto_preco, produto_descricao, produto_modelo, produto_contato, foto FROM tbproduto";
$stmt = $conn->getConn()->prepare($sql);
$stmt->execute();
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
	<meta charset="UTF-8">
	<title>Produtos</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}

		body {
			font-family: 'Inter', sans-serif;
			background: #1f1f1f;
			color: #fff;
			padding: 10px;

		}

		header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			background: linear-gradient(90deg, #1f1f1f, #2c2c2c);
			width: 100%;
			height: 10vh;
		}

		header img {
			height: 80px;
			border-radius: 8px;
			margin-left: 30px;
		}

		header a {
			color: #fff;
			text-decoration: none;
			margin-left: 20px;
			font-weight: 600;
			transition: color 0.3s;
			margin-right: 30px;
		}

		header a:hover {
			border: 1px solid #fcfffdff;
			border-radius: 6px;
		}

		h1 {
			text-align: center;
			margin-bottom: 30px;
			font-size: 36px;
			font-weight: 700;
			margin-top: 40px;
			color: #ffffff;
			text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7);
		}

		.grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
			gap: 25px;
			justify-items: center;
		}

		.card {
			background: #2c2c2c;
			border-radius: 12px;
			padding: 20px;
			text-align: center;
			box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
			transition: transform 0.3s, box-shadow 0.3s;
			width: 100%;
			max-width: 300px;
		}

		.card:hover {
			transform: translateY(-5px);
			box-shadow: 0 10px 25px rgba(0, 0, 0, 0.6);
		}

		.card img {
			max-width: 100%;
			height: 200px;
			object-fit: cover;
			border-radius: 10px;
			margin-bottom: 15px;
			transition: transform 0.3s;
		}

		.card img:hover {
			transform: scale(1.05);
		}

		.card h2 {
			font-size: 20px;
			margin-bottom: 10px;
			color: #ffffff;
		}

		.card p {
			font-size: 14px;
			margin: 5px 0;
			color: #ccc;
		}

		.card .preco {
			margin-top: 10px;
			font-weight: bold;
			font-size: 16px;
			color: #4caf50;
		}

		.card form {
			margin-top: 15px;
		}

		.card button {
			background: #e53935;
			border: none;
			color: white;
			padding: 10px 16px;
			border-radius: 6px;
			cursor: pointer;
			font-weight: 600;
			transition: background 0.3s, transform 0.2s;
		}

		.card button:hover {
			background: #f44336;
			transform: scale(1.05);
		}
	</style>
</head>

<body>
	<header>
		<div>
			<img src="../imagens/logo.png" alt="logo da empresa">
		</div>
		<div>
			<a href="../index.php">Home</a>
			<a href="cadproduto.php">Cadastrar Novo Produto</a>
		</div>
	</header>

	<h1>Produtos Cadastrados</h1>

	<div class="grid">
		<?php foreach ($produtos as $p): ?>
			<div class="card">
				<img src="../fotos/<?php echo $p['foto']; ?>" alt="Imagem do produto">
				<h2><?php echo $p['produto_nome']; ?></h2>
				<p><?php echo $p['produto_descricao']; ?></p>
				<p><b>Modelo:</b> <?php echo $p['produto_modelo']; ?></p>
				<p><b>Contato:</b> <?php echo $p['produto_contato']; ?></p>
				<p class="preco">R$ <?php echo number_format($p['produto_preco'], 2, ',', '.'); ?></p>

				<form action="../model/excluirproduto.php" method="POST" onsubmit="return confirm('Deseja realmente excluir este produto?')">
					<input type="hidden" name="id" value="<?php echo $p['id']; ?>">
					<input type="hidden" name="foto" value="<?php echo $p['foto']; ?>">
					<button type="submit">Excluir</button>
				</form>
			</div>
		<?php endforeach; ?>
	</div>
</body>

</html>