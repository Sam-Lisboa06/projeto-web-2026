<?php
// quem abre /admin/ vai para o painel (e, sem sessão, daí para o login).

header('Location: painel.php');
exit;
