<?php
require_once "../factory/conexao.php";

if (!empty($_POST['cargo']) && $_POST['cargo'] === 'adm') {
    $email = $_POST['cxemail'] ?? '';
    $senha = $_POST['cxsenha'] ?? '';

    if ($email && $senha) {
        $conn = new Caminho;

        $verifica = "SELECT * FROM tbadministrador WHERE administrador_email = :email AND administrador_senha = :senha";
        $check = $conn->getConn()->prepare($verifica);
        $check->bindParam(':email', $email, PDO::PARAM_STR);
        $check->bindParam(':senha', $senha, PDO::PARAM_STR);
        $check->execute();

        if ($check->rowCount() > 0) {
            echo "<script>
                alert('Já existe um usuário com essas informações.');
                window.location.href='../view/cadastro.php';
                </script>";
        } else {
            $query = "INSERT INTO tbadministrador (administrador_email, administrador_senha) VALUES (:email, :senha)";
            $cadastrar = $conn->getConn()->prepare($query);
            $cadastrar->bindParam(':email', $email, PDO::PARAM_STR);
            $cadastrar->bindParam(':senha', $senha, PDO::PARAM_STR);
            $cadastrar->execute();

            if ($cadastrar->rowCount()) {
                echo "<script>
                    alert('Cadastrado com sucesso!');
                    window.location.href='../index.php';
                    </script>";
            } else {
                echo "<script>
                    alert('Erro ao cadastrar. Tente novamente.');
                    window.location.href='../view/cadastro.php';
                    </script>";
            }
        }
    } else {
        echo "<script>
            alert('Preencha todos os campos obrigatórios.');
            window.location.href='../view/cadastro.php';
            </script>";
    }
}
?>