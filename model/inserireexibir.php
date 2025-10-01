<?php 
require_once('../factory/conexao.php'); 

if (isset($_POST['Cadastrar'])) {
    $conn = new caminho();

    $query = "INSERT INTO tbproduto 
              (produto_nome, produto_preco, produto_descricao, produto_modelo, produto_contato, foto) 
              VALUES (:nome, :preco, :descricao, :modelo, :contato, :nome_imagem)";
    
    $foto = $_FILES["foto"]; 

    if (!empty($foto["name"])) {
        $largura = 1500;
        $altura = 1800;
        $tamanho = 2048000; 
        $error = array();

        if(!preg_match("/^image\/(jpg|jpeg|png|gif|bmp)$/", $foto["type"])){
            $error[] = "Isso não é uma imagem.";
        } 
        
        $dimensoes = getimagesize($foto["tmp_name"]);
        
        if($dimensoes[0] > $largura) {
            $error[] = "A largura da imagem não deve ultrapassar ".$largura." pixels";
        }

        if($dimensoes[1] > $altura) {
            $error[] = "A altura da imagem não deve ultrapassar ".$altura." pixels";
        }
        
        if($foto["size"] > $tamanho) {
            $error[] = "A imagem deve ter no máximo ".$tamanho." bytes";
        }

        if (count($error) == 0) {
            preg_match("/\.(gif|bmp|png|jpg|jpeg){1}$/i", $foto["name"], $ext);
            $nome_imagem = md5(uniqid(time())) . "." . $ext[1];
            $caminho_imagem = "../fotos/" . $nome_imagem;

            move_uploaded_file($foto["tmp_name"], $caminho_imagem);
        
            $cadastrar = $conn->getConn()->prepare($query);   
            
            $cadastrar->bindParam(':nome',$_POST['cxnome'],PDO::PARAM_STR);
            $cadastrar->bindParam(':preco',$_POST['cxpreco'],PDO::PARAM_STR);
            $cadastrar->bindParam(':descricao',$_POST['cxdescricao'],PDO::PARAM_STR);
            $cadastrar->bindParam(':modelo',$_POST['cxmodelo'],PDO::PARAM_STR);
			$cadastrar->bindParam(':contato',$_POST['cxcontato'],PDO::PARAM_STR);
            $cadastrar->bindParam(':nome_imagem',$nome_imagem,PDO::PARAM_STR);

            $cadastrar->execute();
                
            if ($cadastrar->rowCount()) { 
                echo "
                <script> 
                    alert('Produto cadastrado com sucesso!'); 
                    location.href = '../view/telaexibirfotos.php'; 
                </script>";
            } else {
                echo "<script>alert('Erro ao cadastrar o produto.');</script>";
            } 
        } else {
            $totalerro = implode('\n', $error);
            echo('<script>window.alert("'.$totalerro.'");window.location="../view/cadproduto.php";</script>');
        }
    } else {
        echo('<script>window.alert("Você não selecionou nenhum arquivo!");window.location="../view/cadproduto.php";</script>');
    }
}
?>
