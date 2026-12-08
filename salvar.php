<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $ingredientes = $_POST['ingredientes'];
    $modo_preparo = $_POST['modo_preparo'];
    

    $foto = $_FILES['foto'];
    $pasta_destino = 'imagens/';
    

    if (!is_dir($pasta_destino)) {
        mkdir($pasta_destino, 0777, true);
    }
    
    $nome_arquivo = time() . '_' . basename($foto['name']);
    $caminho_foto = $pasta_destino . $nome_arquivo;
    
    if (move_uploaded_file($foto['tmp_name'], $caminho_foto)) {

        $conteudo_md = "## " . $nome . "\n\n";
        $conteudo_md .= "![Foto](" . $caminho_foto . ")\n\n";
        $conteudo_md .= "### Ingredientes\n" . $ingredientes . "\n\n";
        $conteudo_md .= "### Modo de Preparo\n" . $modo_preparo . "\n\n";
        $conteudo_md .= "---\n\n";
        

        file_put_contents('receitas.md', $conteudo_md, FILE_APPEND);
        
        echo "Receita salva com sucesso! <a href='listar.php'>Ver receitas</a>";
    } else {
        echo "Erro ao fazer upload da foto.";
    }
}
?>