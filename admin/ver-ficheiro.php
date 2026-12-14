<?php
// Abre um ficheiro da pasta admin/uploads/ (apenas para o administrador).

require __DIR__ . '/inc/so-admin.php';

$idTexto = $_GET['id'] ?? '';
if (!is_string($idTexto) || !ctype_digit($idTexto)) {
    exit('Pedido inválido.');
}

require __DIR__ . '/inc/ligacao.php';

$consulta = $bd->prepare('SELECT ficheiro FROM encomendas WHERE id = :id');
$consulta->execute(['id' => (int) $idTexto]);
$encomenda = $consulta->fetch();

if (!$encomenda || $encomenda['ficheiro'] === '') {
    exit('Ficheiro não encontrado.');
}

$nomeFicheiro = basename($encomenda['ficheiro']);
$caminho = __DIR__ . '/uploads/' . $nomeFicheiro;

if (!file_exists($caminho)) {
    exit('O ficheiro não existe no servidor.');
}

$ext = strtolower(pathinfo($nomeFicheiro, PATHINFO_EXTENSION));
$tipos = [
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'pdf'  => 'application/pdf',
];

header('Content-Type: ' . ($tipos[$ext] ?? 'application/octet-stream'));
header('Content-Disposition: inline; filename="' . $nomeFicheiro . '"');
readfile($caminho);
exit;