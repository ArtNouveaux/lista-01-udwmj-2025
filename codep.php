<?php
    echo "<h1>Olá, Mundo!</h1>";

    // Exemplo de variável
    $nome = "Usuário";
    echo "<p>Olá, " . $nome . "!</p>";

    // Exemplo de laço de repetição
    echo "<ul>";
    for ($i = 1; $i <= 3; $i++) {
        echo "<li>Contagem: " . $i . "</li>";
    }
    echo "</ul>";

    // Exibe informações detalhadas sobre a configuração do PHP
    phpinfo();
?>