<?php
// termina a sessão. Só aceita POST (o botão "Terminar sessão" do menu).

require __DIR__ . '/inc/sessao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];       // esvazia os dados da sessão
    session_destroy();    // apaga a sessão no servidor
    header('Location: entrar.php?saiu=1');
    exit;
}

// quem chega aqui por link (GET)  volta ao painel.
header('Location: painel.php');
exit;
