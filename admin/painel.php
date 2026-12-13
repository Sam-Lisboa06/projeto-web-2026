<?php
// MotaPrints Admin · painel.php
// Primeira página protegida. O require do so-admin.php vai SEMPRE em primeiro lugar.

require __DIR__ . '/inc/so-admin.php';

$paginaAtual = 'painel';

// quantos produtos há na base de dados? 
$totalProdutos = '—';
try {
    require __DIR__ . '/inc/ligacao.php';
    $totalProdutos = $bd->query('SELECT COUNT(*) FROM produtos')->fetchColumn();
} catch (RuntimeException | PDOException $e) {
    // sem base de dados: o painel abre na mesma
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel · MotaPrints Admin</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased">

  <div class="md:grid md:min-h-screen md:grid-cols-[14rem_1fr]">

    <?php require __DIR__ . '/inc/menu.php'; ?>

    <main class="px-4 py-8 md:px-8">
      <h1 class="text-3xl font-bold tracking-tight">Painel</h1>
      <p class="mt-2 text-slate-600">Bem-vindo à área de administração da MotaPrints.</p>

      <ul class="mt-8 grid gap-4 sm:grid-cols-2">
        <li class="rounded-lg border border-slate-200 bg-white p-6">
          <h2 class="font-semibold">Produtos</h2>
          <p class="mt-1 text-3xl font-bold"><?= htmlspecialchars((string) $totalProdutos) ?></p>
          <p class="text-sm text-slate-600">no catálogo</p>
          <a href="produtos.php" class="mt-4 inline-block text-sm font-semibold text-blue-700 hover:underline">Ver produtos</a>
        </li>
        
      </ul>
    </main>

  </div>

</body>
</html>
