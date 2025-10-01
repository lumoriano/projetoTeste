<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cadastro de Produto</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: #1f1f1f;
      color: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      background-color: #2f2f2f;
      height: 18vh;
      padding: 10px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 3px 10px rgba(0,0,0,0.5);
    }

    header a {
      color: #fff;
      font-size: 16px;
      letter-spacing: 1px;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s;
    }

    header a:hover {
      color: #4caf50;
    }

    main {
      flex: 1;
      display: flex;
      flex-wrap: wrap;
    }

    .login-left {
      flex: 1;
      min-width: 350px;
      padding: 60px 50px;
      background-color: #2c2c2c;
      display: flex;
      flex-direction: column;
      justify-content: center;
      border-radius: 10px;
      margin: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.5);
    }

    .login-left h1 {
      margin-bottom: 40px;
      font-size: 28px;
      font-weight: 700;
      color: #ffffff;
      text-align: center;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    label {
      margin-bottom: 5px;
      font-weight: 600;
      font-size: 14px;
    }

    input {
      margin-bottom: 20px;
      padding: 12px;
      border-radius: 6px;
      border: none;
      font-size: 14px;
    }

    input[type="file"] {
      padding: 5px;
      background-color: #fff;
      color: #000;
    }

    button {
      padding: 12px;
      border: none;
      border-radius: 6px;
      background-color: #0003adff;
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s, transform 0.2s;
    }

    button:hover {
      background-color: #2141f8ff;
      transform: scale(1.03);
    }

    .login-right {
      flex: 1;
      min-width: 350px;
      background-color: #000;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 20px;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 6px 20px rgba(0,0,0,0.5);
    }

    .login-right img {
      width: 100%;
      height: 80vh;
      object-fit: cover;
      display: block;
    }

      .login-left, .login-right {
        margin: 10px;
      }
      
  </style>
</head>
<body>
  <div class="container">
    <header>
      <img src="../imagens/logo.png" alt="logo da empresa" width="110" height="110">
      <a href="../index.php">Voltar</a>
    </header>
    <main>
      <section class="login-left">
        <h1>CADASTRAR PRODUTO</h1>
        <form action="../model/inserireexibir.php" method="POST" enctype="multipart/form-data">
          <label for="cxnome">Nome:</label>
          <input type="text" name="cxnome" id="cxnome" required>

          <label for="cxdescricao">Descrição:</label>
          <input type="text" name="cxdescricao" id="cxdescricao" required>

          <label for="cxpreco">Preço:</label>
          <input type="number" name="cxpreco" id="cxpreco" required>

          <label for="cxmodelo">Modelo:</label>
          <input type="text" name="cxmodelo" id="cxmodelo" required>

          <label for="cxcontato">Contato:</label>
          <input type="text" name="cxcontato" id="cxcontato" required>

          <label for="foto">Escolha uma imagem:</label>
          <input type="file" name="foto" id="foto" required>

          <button type="submit" name="Cadastrar">CADASTRAR</button>
        </form>
      </section>
      <section class="login-right">
        <img src="../imagens/foto-mouse-teclado.png" alt="Mão usando teclado e mouse" />
      </section>
    </main>
  </div>
</body>
</html>
