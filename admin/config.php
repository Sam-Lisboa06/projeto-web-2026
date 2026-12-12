<?php
// MotaPrints Admin · config.php
// Dados do único administrador. Não há tabela: são constantes.
//
// A palavra-passe NUNCA fica em texto. Guarda-se só o hash, que se gera UMA vez no terminal:
//   php -r "echo password_hash('A_TUA_PALAVRA_PASSE', PASSWORD_DEFAULT);"
// Copia o texto que aparecer (começa por $2y$) para ADMIN_PASSE, entre plicas.
// No login, o PHP compara com password_verify().
//
// Enquanto ADMIN_PASSE não tiver um hash verdadeiro, o login diz sempre "incorretos".

const ADMIN_EMAIL    = 'admin@motaprints.pt';
const ADMIN_PASSE    = '$2y$12$PXsnXvO1kSC933TPBI345O9UdXcH8pxzOTpy.hfpLfdLswW2rudnm';
const ADMIN_TELEFONE = '912 345 123';

// Código enviado por "SMS" (simulado)
const CODIGO_VALIDADE   = 300; // segundos (5 minutos)
const CODIGO_TENTATIVAS = 3;
