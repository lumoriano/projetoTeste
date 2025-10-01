<?php
session_start();
require_once "../factory/conexao.php";

if (!isset($_POST['email']) || !isset($_POST['senha'])) {
    header("Location: ../view/login?erro=1");
    exit;
}

$email = $_POST['email'];
$senha = $_POST['senha'];
$conn = new Caminho();

function verificarLogin($conn, $tabela, $campoEmail, $campoSenha, $cargo) {
    $sql = "SELECT id, {$campoEmail} AS email FROM {$tabela} WHERE {$campoEmail} = :email AND {$campoSenha} = :senha";
    $stmt = $conn->getConn()->prepare($sql);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':senha', $_POST['senha']);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['usuario'] = $usuario['email'];
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['cargo'] = $cargo;
        return true;
    }
    return false;
}

if (verificarLogin($conn, 'tbadministrador', 'administrador_email', 'administrador_senha', 'adm')) {
    header("Location: ../view/cadastro.php");
    exit;
}

if (verificarLogin($conn, 'tbvendedor', 'vendedor_email', 'vendedor_senha', 'vendedor')) {
    header("Location: ../view/telaexibirfotos.php");
    exit;
}

$_SESSION['erro'] = "Nome de usuário ou senha incorretos";
header("Location: ../view/login.php");
exit;
?>