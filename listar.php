<?php
$arquivo = 'receitas.md';

if (file_exists($arquivo)) {
    $conteudo = file_get_contents($arquivo);
    
    echo "<h1>Lista de Receitas</h1>";


    $receitas = explode("---", $conteudo);

    foreach ($receitas as $rec) {
        if (trim($rec) !== "") {
            echo "<div style='border: 1px solid #ccc; padding: 20px; margin-bottom: 20px; border-radius: 8px;'>";


            $html = preg_replace('/!\[Foto\]\((.*?)\)/', '<br><img src="$1" width="250" style="border-radius: 5px;"><br>', $rec);


            $html = preg_replace('/^##\s+(.*)$/m', '<h2>$1</h2>', $html);


            $html = preg_replace('/^###\s+(.*)$/m', '<h3>$1</h3>', $html);


            echo nl2br($html);

            echo "</div>";
        }
    }
} else {
    echo "Nenhuma receita cadastrada ainda.";
}
?>