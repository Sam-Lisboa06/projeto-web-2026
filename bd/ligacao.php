<?php
// ligação à base de dados para as páginas do SITE (catalogo.php e produto.php).
// não escreve nada para o browser. Se a base não existir, lança uma exceção
// e é a página que decide o que mostrar (try/catch).
//
// usar nas páginas de licação:  require __DIR__ . '/bd/ligacao.php';   // fica disponível $bd

$caminhoBd = __DIR__ . '/motaprints.sqlite';

// sem esta verificação, o PDO cria um ficheiro vazio em vez da base de dados.
if (!file_exists($caminhoBd)) {
    throw new RuntimeException('A base de dados não existe. Corre: php bd/criar-bd.php');
}

$bd = new PDO('sqlite:' . $caminhoBd, null, null, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$bd->exec('PRAGMA foreign_keys = ON');
