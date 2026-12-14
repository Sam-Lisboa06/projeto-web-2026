<?php
// ligação à base de dados .sqlite
// como usar: require __DIR__ . '/inc/ligacao.php';   // fica disponível $bd

$caminhoBd = __DIR__ . '/../../bd/motaprints.sqlite';

//   verificação, sem ela  o PDO cria um ficheiro vazio no lugar da base.
if (!file_exists($caminhoBd)) {
    throw new RuntimeException('A base de dados não existe. Corre: php bd/criar-bd.php');
}

$bd = new PDO('sqlite:' . $caminhoBd, null, null, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$bd->exec('PRAGMA foreign_keys = ON');
