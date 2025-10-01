<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cadastro</title>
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

    .container {
      flex-grow: 1;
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
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.5);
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
      border: 1px solid #fcfffdff;
      border-radius: 6px;
    }

    main {
      flex: 1;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: center;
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
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.5);
    }

    .login-left h1 {
      margin-bottom: 40px;
      font-size: 28px;
      font-weight: 700;
      text-align: center;
      color: #fff;
      letter-spacing: 0.2em;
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

    input[type="email"],
    input[type="password"] {
      margin-bottom: 20px;
      padding: 12px;
      border-radius: 6px;
      border: none;
      font-size: 14px;
      background-color: #e0e0e0;
      color: #000;
    }

    .radio-group {
      display: flex;
      gap: 20px;
      margin-bottom: 20px;
      align-items: center;
    }

    .radio-group input[type="radio"] {
      accent-color: #ffffffff;
      width: 18px;
      height: 18px;
      cursor: pointer;
    }

    .radio-group label {
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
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
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.5);
    }

    .login-right img {
      width: 100%;
      height: 80vh;
      object-fit: cover;
      display: block;
    }

    .login-left,
    .login-right {
      margin: 10px;
    }
  </style>
</head>

<script>
  function check() {
    const form = document.getElementById('cadastro');
    if (document.getElementById('vendedor').checked) {
      form.action = "../model/inserirvendedor.php";
    } else if (document.getElementById('administrador').checked) {
      form.action = "../model/inseriradm.php";
    }
  }
</script>

<body>
  <div class="container">
    <header>
      <img src="../imagens/logo.png" alt="logo da empresa" width="110" height="110">
      <a href="../index.php">Voltar</a>
    </header>
    <main>
      <section class="login-left">
        <h1>Cadastro</h1>
        <form id="cadastro" method="POST">
          <label for="email">Email:</label>
          <input type="email" name="cxemail" id="email" required>

          <label for="senha">Senha:</label>
          <input type="password" id="senha" name="cxsenha" required>

          <label>Cargo:</label>
          <div class="radio-group">
            <input type="radio" name="cargo" id="vendedor" value="vendedor" onclick="check()" required>
            <label for="vendedor">Vendedor</label>

            <input type="radio" name="cargo" id="administrador" value="adm" onclick="check()">
            <label for="administrador">Administrador</label>
          </div>

          <button type="submit">Cadastrar</button>
        </form>
      </section>
      <section class="login-right">
        <img src="../imagens/foto-mouse-teclado.png" alt="Mão usando teclado e mouse" />
      </section>
    </main>
  </div>
</body>

</html>