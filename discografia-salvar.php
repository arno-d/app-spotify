<?php

// discografia-salvar.php

$artista = $_POST['artista'];
$ano = $_POST['ano'];
$nome = $_POST['nome'];
$tipo = $_POST['tipo'];
$foto = $_POST['foto'];

echo "$artista - $ano - $nome - $tipo - $foto";

# abrir conexão
$conexao = mysqli_connect("localhost", "root", "", "db_spotify");
if(!$conexao){
    die ("<h3>Erro</h3>" . mysqli_connect_error());
}
# inserir dados
$sql = "INSERT INTO tb_discografia_2(artista, nome, ano, tipo, foto) VALUES ('$artista', '$nome', $ano, '$tipo', '$foto')";

$resultado = mysqli_query($conexao, $sql);

if($resultado){
    echo " cadastrado com sucesso";
}else{
    echo "deu b.o ai meu rei";
}
# fechar conexão
mysqli_close($conexao);
?>