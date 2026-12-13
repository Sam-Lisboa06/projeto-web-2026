<?php
// MotaPrints Admin · produtos.php · Produtos: LISTA (ler) e ponto de partida do CRUD
//
// O que esta página faz:
// - Liga à base (inc/ligacao.php) dentro de try/catch: se falhar, mostra um aviso.
// - Lista todos os produtos com a categoria de cada um (JOIN).
// - Botão "Novo produto" -> produto-novo.php
// - Em cada linha: "Editar" -> produto-editar.php?id=...  e  "Apagar" -> produto-apagar.php?id=...
// - Mensagens flash: as outras páginas guardam em $_SESSION['flash'] (sucesso) ou
//   $_SESSION['flash_erro'] o texto e redirecionam para aqui; esta página mostra-o UMA vez e apaga-o.

require __DIR__ . '/inc/so-admin.php';

$paginaAtual = 'produtos';

$produtos = [];
$erroBd = '';

// Mensagens deixadas por outras páginas (PRG). Lêem-se e apagam-se logo.
$flash     = $_SESSION['flash'] ?? '';
$flashErro = $_SESSION['flash_erro'] ?? '';
unset($_SESSION['flash'], $_SESSION['flash_erro']);

try {
    require __DIR__ . '/inc/ligacao.php';

    $sql = 'SELECT p.id, p.codigo, p.nome, p.preco, p.materiais, p.foto, p.personalizavel,
                   c.nome AS categoria
            FROM produtos p
            JOIN categorias c ON c.id = p.categoria_id
            ORDER BY c.nome, p.nome';
    $produtos = $bd->query($sql)->fetchAll();
} catch (RuntimeException | PDOException $e) {
    $erroBd = 'Não foi possível ler a base de dados. ' . $e->getMessage();
}

// 4.5 -> "4,50 €"
function preco(float $valor): string
{
    return number_format($valor, 2, ',', ' ') . ' €';
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Produtos · MotaPrints Admin</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased">

  <div class="md:grid md:min-h-screen md:grid-cols-[14rem_1fr]">

    <?php require __DIR__ . '/inc/menu.php'; ?>

    <main class="min-w-0 px-4 py-8 md:px-8">
      <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
          <p class="text-xs uppercase tracking-widest text-slate-500">Catálogo</p>
          <h1 class="text-3xl font-bold tracking-tight">Produtos</h1>
        </div>
        <a href="produto-novo.php"
           class="rounded bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
          Novo produto
        </a>
      </div>

      <?php if ($flash !== ''): ?>
        <p class="mt-6 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
          <?= htmlspecialchars($flash) ?>
        </p>
      <?php endif; ?>
      <?php if ($flashErro !== ''): ?>
        <p class="mt-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
          <?= htmlspecialchars($flashErro) ?>
        </p>
      <?php endif; ?>

      <?php if ($erroBd !== ''): ?>
        <p class="mt-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
          <?= htmlspecialchars($erroBd) ?>
        </p>

      <?php elseif (count($produtos) === 0): ?>
        <p class="mt-6 text-slate-600">Ainda não há produtos.</p>

      <?php else: ?>
        <p class="mt-1 text-slate-600"><?= count($produtos) ?> produtos</p>

        <!-- A tabela desliza na horizontal em ecrãs pequenos -->
        <div class="mt-6 overflow-x-auto rounded-lg border border-slate-200 bg-white">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
              <tr>
                <th scope="col" class="px-4 py-3 font-medium">Produto</th>
                <th scope="col" class="px-4 py-3 font-medium">Código</th>
                <th scope="col" class="px-4 py-3 font-medium">Categoria</th>
                <th scope="col" class="px-4 py-3 font-medium">Material</th>
                <th scope="col" class="px-4 py-3 text-right font-medium">Preço</th>
                <th scope="col" class="px-4 py-3 text-right font-medium">Ações</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">

              <?php foreach ($produtos as $produto): ?>
                <tr class="hover:bg-slate-50">
                  <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                      <!-- a foto está na pasta img/ do site, um nível acima de admin/ -->
                      <img src="../<?= htmlspecialchars($produto['foto']) ?>" alt="" width="48" height="48"
                           class="h-12 w-12 shrink-0 rounded bg-slate-200 object-cover">
                      <span class="font-medium"><?= htmlspecialchars($produto['nome']) ?></span>
                    </div>
                  </td>
                  <td class="px-4 py-3 font-mono text-slate-600"><?= htmlspecialchars($produto['codigo']) ?></td>
                  <td class="px-4 py-3 text-slate-600"><?= htmlspecialchars($produto['categoria']) ?></td>
                  <td class="px-4 py-3 text-slate-600"><?= htmlspecialchars(strtoupper(str_replace(',', ', ', $produto['materiais']))) ?></td>>
                  <td class="px-4 py-3 text-right font-medium"><?= preco($produto['preco']) ?></td>
                  <td class="whitespace-nowrap px-4 py-3 text-right">
                    <a href="produto-editar.php?id=<?= (int) $produto['id'] ?>"
                       aria-label="Editar <?= htmlspecialchars($produto['nome']) ?>"
                       class="font-medium text-blue-700 hover:underline">Editar</a>
                    <span class="mx-1 text-slate-300" aria-hidden="true">|</span>
                    <a href="produto-apagar.php?id=<?= (int) $produto['id'] ?>"
                       aria-label="Apagar <?= htmlspecialchars($produto['nome']) ?>"
                       class="font-medium text-red-700 hover:underline">Apagar</a>
                  </td>
                </tr>
              <?php endforeach; ?>

            </tbody>
          </table>
        </div>
      <?php endif; ?>

    </main>
  </div>

</body>
</html>
