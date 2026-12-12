<?php
// MotaPrints Admin · verificar.php · Passo 2 de 2
// Pede o código de 6 algarismos "enviado por SMS".
// O SMS é simulado: a notificação aparece no topo desta página.

require __DIR__ . '/config.php';
require __DIR__ . '/inc/sessao.php';

if (!empty($_SESSION['admin'])) {
    header('Location: painel.php');
    exit;
}

// Só se chega aqui depois do passo 1.
if (empty($_SESSION['pendente'])) {
    header('Location: entrar.php');
    exit;
}

$pendente = $_SESSION['pendente'];

// Código fora de prazo: recomeçar.
if (time() > $pendente['expira']) {
    unset($_SESSION['pendente']);
    $_SESSION['aviso'] = 'O código expirou. Volte a entrar.';
    header('Location: entrar.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = trim($_POST['codigo'] ?? '');

    if (strlen($codigo) !== 6 || !ctype_digit($codigo)) {
        // Formato errado não gasta tentativas.
        $erro = 'O código tem 6 algarismos.';
    } elseif (!hash_equals($pendente['codigo'], $codigo)) {
        $_SESSION['pendente']['tentativas']--;

        if ($_SESSION['pendente']['tentativas'] <= 0) {
            unset($_SESSION['pendente']);
            $_SESSION['aviso'] = 'Esgotou as tentativas. Volte a entrar.';
            header('Location: entrar.php');
            exit;
        }
        $erro = 'Código incorreto.';
    } else {
        // Código certo: login concluído.
        unset($_SESSION['pendente']);
        session_regenerate_id(true); // novo id de sessão ao mudar de privilégio
        $_SESSION['admin'] = true;
        header('Location: painel.php');
        exit;
    }
}

$tentativas = $_SESSION['pendente']['tentativas'];
$telefone   = '••• ••• ' . substr(ADMIN_TELEFONE, -3);
$minutos    = intdiv(CODIGO_VALIDADE, 60);
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Código de acesso · MotaPrints Admin</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-900 antialiased">

  <header class="bg-slate-900 text-white">
    <div class="mx-auto flex max-w-6xl items-baseline gap-2 px-4 py-4">
      <span class="text-2xl font-bold tracking-tight">MotaPrints</span>
      <span class="text-xs uppercase tracking-widest text-slate-400">administração</span>
    </div>
  </header>

  <main class="flex flex-1 items-start justify-center px-4 py-12">
    <div class="flex w-full max-w-sm flex-col gap-6">

      <!-- SMS simulado: imita a notificação que aparece no topo do telemóvel -->
      <div>
        <div class="flex items-start gap-3 rounded-2xl border border-slate-300 bg-white px-3 py-2.5" role="status">
          <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path d="M4 5h16v11H8l-4 4z" stroke-linejoin="round"/></svg>
          </div>
          <div class="min-w-0 flex-1">
            <p class="flex justify-between text-xs text-slate-500"><span>Mensagens · MotaPrints</span><span>agora</span></p>
            <p class="mt-0.5 text-sm">
              O seu código de acesso é
              <span class="font-mono font-medium"><?= htmlspecialchars($pendente['codigo']) ?></span>.
              Válido <?= $minutos ?> min.
            </p>
          </div>
        </div>
        <p class="mt-1.5 text-center text-xs text-slate-400">Notificação simulada · só existe nesta página</p>
      </div>

      <form action="verificar.php" method="post" class="flex flex-col gap-4 rounded-lg border border-slate-200 bg-white p-6">

        <p class="text-sm text-slate-600">
          Enviámos um código para
          <span class="font-mono"><?= htmlspecialchars($telefone) ?></span>
        </p>

        <div class="flex flex-col gap-1">
          <label for="codigo" class="text-sm font-medium">Código de 6 dígitos</label>
          <input type="text" id="codigo" name="codigo" required
                 inputmode="numeric" pattern="\d{6}" maxlength="6"
                 autocomplete="one-time-code" placeholder="000000" autofocus
                 class="rounded border border-slate-300 px-3 py-2 text-center font-mono text-lg tracking-[0.5em] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
        </div>

        <?php if ($erro !== ''): ?>
          <p class="rounded border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">
            <?= htmlspecialchars($erro) ?>
          </p>
        <?php endif; ?>

        <p class="text-xs text-slate-500">Tentativas restantes: <?= $tentativas ?></p>

        <button type="submit" class="rounded bg-blue-700 px-4 py-2 font-medium text-white hover:bg-blue-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
          Entrar
        </button>

        <a href="entrar.php" class="text-center text-sm text-blue-700 hover:underline">Voltar ao início</a>
      </form>

    </div>
  </main>

</body>
</html>
