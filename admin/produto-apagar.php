<?php
// MotaPrints Admin · produto-apagar.php?id=3 · Produtos: APAGAR
//
// Apagar é uma ação perigosa, por isso tem DOIS passos:
// - GET : mostra uma página a perguntar "Tem a certeza?" (não apaga nada).
// - POST: só quando se carrega no botão vermelho é que o DELETE corre.
// Uma ligação normal (GET) nunca apaga: assim um endereço copiado, um rastreador
// ou o botão "recuar" não conseguem apagar um produto por acidente.
// Depois de apagar: PRG (mensagem flash e redirecionamento para produtos.php).

require __DIR__ . '/inc/so-admin.php';

$paginaAtual = 'produtos';

// --- O id do endereço tem de ser um número ---
$idTexto = $_GET['id'] ?? '';
if (!is_string($idTexto) || !ctype_digit($idTexto)) {
    $_SESSION['flash_erro'] = 'Produto inválido.';
    header('Location: produtos.php');
    exit;
}
$id = (int) $idTexto;

$produto = null;
$erroBd  = '';

try {
    require __DIR__ . '/inc/ligacao.php';

    $consulta = $bd->prepare('SELECT id, nome, codigo FROM produtos WHERE id = :id');
    $consulta->execute(['id' => $id]);
    $produto = $consulta->fetch();

    if (!$produto) {
        $_SESSION['flash_erro'] = 'Esse produto não existe.';
        header('Location: produtos.php');
        exit;
    }

    // --- POST: apagar mesmo ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $apagar = $bd->prepare('DELETE FROM produtos WHERE id = :id');
        $apagar->execute(['id' => $id]);

        $_SESSION['flash'] = 'Produto "' . $produto['nome'] . '" apagado.';
        header('Location: produtos.php');
        exit;
    }
} catch (RuntimeException | PDOException $e) {
    $erroBd = 'Não foi possível aceder à base de dados. ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Apagar produto · MotaPrints Admin</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased">

  <div class="md:grid md:min-h-screen md:grid-cols-[14rem_1fr]">

    <?php require __DIR__ . '/inc/menu.php'; ?>

    <main class="min-w-0 px-4 py-8 md:px-8">
      <div class="max-w-xl">

        <p class="text-xs uppercase tracking-widest text-slate-500">Apagar</p>
        <h1 class="text-3xl font-bold tracking-tight">Apagar produto</h1>

        <?php if ($erroBd !== ''): ?>
          <p class="mt-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            <?= htmlspecialchars($erroBd) ?>
          </p>
          <p class="mt-4"><a href="produtos.php" class="text-sm text-blue-700 hover:underline">← Voltar aos produtos</a></p>

        <?php elseif ($produto): ?>
          <div class="mt-6 rounded-lg border border-red-200 bg-white p-6">
            <p>Tem a certeza de que quer apagar o produto
              <strong><?= htmlspecialchars($produto['nome']) ?></strong>
              (<span class="font-mono text-sm"><?= htmlspecialchars($produto['codigo']) ?></span>)?
            </p>
            <p class="mt-2 text-sm text-slate-600">Esta ação não se pode desfazer.</p>

            <form action="produto-apagar.php?id=<?= $id ?>" method="post" class="mt-6 flex items-center gap-4">
              <button type="submit"
                      class="rounded bg-red-700 px-4 py-2 font-medium text-white hover:bg-red-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2">
                Sim, apagar
              </button>
              <a href="produtos.php" class="text-sm text-slate-600 hover:underline">Cancelar</a>
            </form>
          </div>
        <?php endif; ?>

      </div>
    </main>
  </div>

</body>
</html>
