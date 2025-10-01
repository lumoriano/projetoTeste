<?php
require_once('../factory/conexao.php');

if (isset($_POST['id']) && isset($_POST['foto'])) {
    $id = $_POST['id'];
    $foto = $_POST['foto'];

    $conn = new caminho();

    // Excluir produto do banco
    $sql = "DELETE FROM tbproduto WHERE id = :id";
    $stmt = $conn->getConn()->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount()) {
        // Excluir imagem da pasta
        $caminho = "../fotos/" . $foto;
        if (file_exists($caminho)) {
            unlink($caminho);
        }

        echo "
        <script>
          alert('Produto excluído com sucesso!');
          location.href = '../view/telaexibirfotos.php';
        </script>";
    } else {
        echo "
        <script>
          alert('Erro ao excluir o produto!');
          location.href = '../view/telaexibirfotos.php';
        </script>";
    }
} else {
    header("Location: ../view/telaexibirfotos.php");
    exit;
}
?>
