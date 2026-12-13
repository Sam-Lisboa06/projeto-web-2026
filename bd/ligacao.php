<?php
// Ligação à base de dados para as páginas do SITE (catalogo.php e produto.php).
// (O admin tem a sua própria: admin/inc/ligacao.php.)
//
// Não escreve nada para o browser. Se a base não existir, lança uma exceção
// e é a página que decide o que mostrar (try/catch).
//
// Uso:  require __DIR__ . '/bd/ligacao.php';   // fica disponível $bd

$caminhoBd = __DIR__ . '/motaprints.sqlite';

// Sem esta verificação, o PDO criava um ficheiro vazio no lugar da base.
if (!file_exists($caminhoBd)) {
    throw new RuntimeException('A base de dados não existe. Corre: php bd/criar-bd.php');
}

$bd = new PDO('sqlite:' . $caminhoBd, null, null, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$bd->exec('PRAGMA foreign_keys = ON');
