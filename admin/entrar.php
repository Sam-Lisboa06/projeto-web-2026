<?php
// MotaPrints Admin · entrar.php · Passo 1 de 2
// Email + palavra-passe. Se estiverem certos, ainda NÃO entra:
// gera um código, guarda-o na sessão e passa para verificar.php.

require __DIR__ . '/config.php';
require __DIR__ . '/inc/sessao.php';

// Já tem sessão iniciada? Vai diretamente para o painel.
if (!empty($_SESSION['admin'])) {
    header('Location: painel.php');
    exit;
}

$email = '';
$erro  = '';

// Aviso deixado por outra página (ex.: código expirado). Mostra-se uma vez e apaga-se.
$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);
if (isset($_GET['saiu'])) {
    $aviso = 'Sessão terminada.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $passe = $_POST['palavra_passe'] ?? ''; // a palavra-passe não leva trim

    if ($email === '' || $passe === '') {
        $erro = 'Preencha o email e a palavra-passe.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Indique um email válido.';
    } elseif (strtolower($email) !== ADMIN_EMAIL || !password_verify($passe, ADMIN_PASSE)) {
        // Mensagem igual para os dois casos: não revela se o email existe.
        $erro = 'Email ou palavra-passe incorretos.';
    } else {
        // Credenciais certas: gerar o código e "enviar o SMS".
        $_SESSION['pendente'] = [
            'codigo'     => (string) random_int(100000, 999999),
            'expira'     => time() + CODIGO_VALIDADE,
            'tentativas' => CODIGO_TENTATIVAS,
        ];
        header('Location: verificar.php');
        exit;
    }
} else {
    // Abrir esta página (GET) recomeça o processo: anula um código pendente.
    unset($_SESSION['pendente']);
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Entrar · MotaPrints Admin</title>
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

      <div class="text-center">
        <h1 class="text-3xl font-bold tracking-tight">Administração</h1>
        <p class="mt-1 text-slate-500">Acesso reservado</p>
      </div>

      <?php if ($aviso !== ''): ?>
        <p class="rounded border border-sky-200 bg-sky-50 px-3 py-2 text-sm text-sky-800" role="status">
          <?= htmlspecialchars($aviso) ?>
        </p>
      <?php endif; ?>

      <form action="entrar.php" method="post" class="flex flex-col gap-4 rounded-lg border border-slate-200 bg-white p-6">

        <div class="flex flex-col gap-1">
          <label for="email" class="text-sm font-medium">Email</label>
          <input type="email" id="email" name="email" required autocomplete="username"
                 value="<?= htmlspecialchars($email) ?>"
                 class="rounded border border-slate-300 px-3 py-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
        </div>

        <div class="flex flex-col gap-1">
          <label for="palavra_passe" class="text-sm font-medium">Palavra-passe</label>
          <input type="password" id="palavra_passe" name="palavra_passe" required autocomplete="current-password"
                 class="rounded border border-slate-300 px-3 py-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
        </div>

        <?php if ($erro !== ''): ?>
          <p class="rounded border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">
            <?= htmlspecialchars($erro) ?>
          </p>
        <?php endif; ?>

        <button type="submit" class="rounded bg-blue-700 px-4 py-2 font-medium text-white hover:bg-blue-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
          Continuar
        </button>
      </form>

      <a href="../index.html" class="text-center text-sm text-blue-700 hover:underline">Voltar ao site</a>

    </div>
  </main>

</body>
</html>
