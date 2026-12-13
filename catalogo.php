<?php
// MotaPrints · catalogo.php
// O catálogo lê os produtos DIRETAMENTE da base de dados (a mesma que o admin gere).
// Tudo o que se cria, edita ou apaga no admin aparece aqui.
//
// - bd/ligacao.php liga à base (dentro de try/catch: se falhar, mostra um aviso).
// - Um SELECT com JOIN traz cada produto com o código da sua categoria.
// - O foreach desenha um cartão por produto. Os data-... de cada <li> são lidos por js/catalogo.js
//   para filtrar. Um produto pode ter vários materiais ("petg,pla").
// - catalogo.php?categoria=motas deixa essa categoria já marcada nos filtros.

$categorias = [];
$produtos   = [];
$erroBd     = '';

// Categoria pedida no endereço (só se for texto)
$categoriaPedida = $_GET['categoria'] ?? '';
if (!is_string($categoriaPedida)) {
    $categoriaPedida = '';
}

try {
    require __DIR__ . '/bd/ligacao.php';

    $categorias = $bd->query('SELECT codigo, nome FROM categorias ORDER BY nome')->fetchAll();

    $sql = 'SELECT p.codigo, p.nome, p.preco, p.materiais, p.foto, c.codigo AS categoria
            FROM produtos p
            JOIN categorias c ON c.id = p.categoria_id
            ORDER BY p.id';
    $produtos = $bd->query($sql)->fetchAll();
} catch (RuntimeException | PDOException $e) {
    $erroBd = 'O catálogo não está disponível neste momento.';
}

// 4.5 -> "4,50 €"
function preco(float $valor): string
{
    return number_format($valor, 2, ',', ' ') . ' €';
}
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Catálogo MotaPrints: peças para motas e carros e porta-chaves impressos em 3D."
    />
    <title>Catálogo · MotaPrints</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/menu.js" defer></script>
    <script src="js/catalogo.js" defer></script>
  </head>

  <body class="bg-slate-50 text-slate-900 font-sans antialiased">
    <header class="sticky top-0 z-10 bg-blue-50 border-b border-slate-200">
      <div
        class="mx-auto max-w-6xl px-4 py-3 flex flex-wrap items-center justify-between gap-x-4 gap-y-3 md:grid md:grid-cols-[1fr_auto_1fr]"
      >
        <a href="index.html" class="flex w-fit items-center">
        <img src="img/logo_motaprints.png" alt="MotaPrints" class="h-20 w-auto">
        </a>
          
 
        <button
          type="button"
          id="menu-botao"
          aria-expanded="false"
          aria-controls="menu-principal"
          class="md:hidden rounded border border-slate-300 px-3 py-1.5 text-sm font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
        >
          <span id="menu-icone" aria-hidden="true">☰</span> Menu
        </button>
 
        <div id="menu-principal" class="hidden w-full md:contents">
  <nav aria-label="Principal" class="md:justify-self-center">
    <ul class="flex flex-col md:flex-row gap-1 text-sm border-t border-slate-200 pt-3 md:border-0 md:pt-0">
      <li>
        <a href="index.html"
           class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900">Início</a>
      </li>
      <li>
        <a href="catalogo.php" aria-current="page"
           class="block rounded px-3 py-1.5 bg-blue-50 text-blue-800 font-semibold">Catálogo</a>
      </li>
      <li>
        <a href="sobre-nos.html"
           class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900">Sobre nós</a>
      </li>
      <li>
        <a href="contactos.html"
           class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900">Contactos</a>
      </li>
    </ul>
  </nav>

  <nav aria-label="Pedidos e conta" class="md:justify-self-end">
    <ul class="flex flex-col md:flex-row md:items-center gap-1 text-sm">
      <li>
        <a href="pedido-especial.html"
           class="block rounded px-3 py-1.5 bg-blue-700 text-white font-semibold hover:bg-blue-800">Pedir peça especial</a>
      </li>
      <li>
  <a href="carrinho.html"
     class="flex items-center gap-2 rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900">
          <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="20" r="1" />
            <circle cx="18" cy="20" r="1" />
            <path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6" />
          </svg>
          <span class="md:sr-only">Carrinho</span>
          </a>
        </li>
      <li>
      <a href="admin/entrar.php"
          class="flex items-center gap-2 rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900">
          <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="8" r="4" />
            <path d="M4 21c0-4 4-6 8-6s8 2 8 6" />
          </svg>
        <span class="md:sr-only">Administração</span>
      </a>
    </li>
      
    </ul>
  </nav>
</div>
      </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8">
      <nav aria-label="Trilho de navegação" class="text-sm text-slate-500">
        <a href="index.html" class="hover:underline">Início</a>
        <span aria-hidden="true"> › </span>
        <span aria-current="page">Catálogo</span>
      </nav>

      <h1 class="mt-3 text-3xl font-bold tracking-tight">Catálogo</h1>

      <?php if ($erroBd !== ''): ?>
        <p class="mt-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
          <?= htmlspecialchars($erroBd) ?>
        </p>
      <?php endif; ?>

      <div class="mt-6 lg:grid lg:grid-cols-[16rem_1fr] lg:items-start lg:gap-8">
        <!-- Filtros: botão recolhível em mobile, barra lateral a partir de lg -->
        <aside aria-label="Filtros">
          <button
            type="button"
            id="filtros-botao"
            aria-expanded="false"
            aria-controls="filtros-painel"
            class="lg:hidden w-full rounded border border-slate-300 bg-white px-4 py-2.5 text-left font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
          >
            <span id="filtros-icone" aria-hidden="true">▾</span> Filtros
          </button>
          <div id="filtros-painel" class="hidden lg:block mt-3 lg:mt-0">
            <form
              id="filtros-form"
              class="flex flex-col gap-5 rounded-lg border border-slate-200 bg-white p-4 text-sm"
            >
              <fieldset>
                <legend class="font-semibold">Categoria</legend>
                <?php foreach ($categorias as $categoria): ?>
                  <label class="flex items-center gap-2 py-1.5">
                    <input type="checkbox" name="categoria" value="<?= htmlspecialchars($categoria['codigo']) ?>"
                           <?= $categoria['codigo'] === $categoriaPedida ? 'checked' : '' ?>
                           class="h-4 w-4 rounded border-slate-300 accent-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" />
                    <span><?= htmlspecialchars($categoria['nome']) ?></span>
                  </label>
                <?php endforeach; ?>
              </fieldset>
              <fieldset>
                <legend class="font-semibold">Material</legend>
                <label class="flex items-center gap-2 py-1.5">
                  <input type="checkbox" name="material" value="petg" class="h-4 w-4 rounded border-slate-300 accent-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" />
                  <span>PETG</span>
                </label>
                <label class="flex items-center gap-2 py-1.5">
                  <input type="checkbox" name="material" value="pla" class="h-4 w-4 rounded border-slate-300 accent-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" />
                  <span>PLA</span>
                </label>
                <label class="flex items-center gap-2 py-1.5">
                  <input type="checkbox" name="material" value="tpu" class="h-4 w-4 rounded border-slate-300 accent-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" />
                  <span>TPU</span>
                </label>
              </fieldset>
              <button
                type="button"
                id="filtros-limpar"
                class="rounded border border-blue-700 px-3 py-2 font-semibold text-blue-700 hover:bg-blue-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
              >
                Limpar filtros
              </button>
            </form>
          </div>
        </aside>

        <section aria-label="Produtos" class="mt-6 lg:mt-0">
          <p id="contagem" aria-live="polite" class="mb-4 text-sm text-slate-500"></p>

          <ul id="lista-produtos" class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3">
            <?php foreach ($produtos as $produto): ?>
              <li
                data-categoria="<?= htmlspecialchars($produto['categoria']) ?>"
                data-material="<?= htmlspecialchars($produto['materiais']) ?>"
              >
                <a
                  href="produto.php?id=<?= urlencode($produto['codigo']) ?>"
                  class="block h-full overflow-hidden rounded-lg border border-slate-200 bg-white hover:shadow-md transition-shadow"
                >
                  <img
                    src="<?= htmlspecialchars($produto['foto']) ?>"
                    alt="<?= htmlspecialchars($produto['nome']) ?>"
                    width="400" height="400" loading="lazy"
                    class="aspect-square w-full bg-slate-200 object-cover"
                  />
                  <div class="p-3 sm:p-4">
                    <h2 class="font-semibold leading-snug"><?= htmlspecialchars($produto['nome']) ?></h2>
                    <p class="text-xs sm:text-sm text-slate-500"><?= htmlspecialchars(strtoupper(str_replace(',', ', ', $produto['materiais']))) ?></p>
                    <p class="mt-2 font-semibold text-blue-700"><?= preco($produto['preco']) ?></p>
                    <span class="mt-3 block rounded bg-blue-700 px-3 py-2 text-center text-sm font-semibold text-white">Ver detalhe</span>
                  </div>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>

          <p id="sem-resultados" class="hidden rounded-lg border border-slate-200 bg-white p-6 text-center">
            Nenhum produto com estes filtros. Experimenta limpar os filtros.
          </p>
        </section>
      </div>
    </main>

    <footer class="bg-slate-900 text-slate-300">
      <div
        class="mx-auto max-w-6xl px-4 py-10 grid gap-8 text-sm sm:grid-cols-2 md:grid-cols-4"
      >
        <div>
          <p class="font-semibold text-white">MotaPrints</p>
          <p class="mt-2">Modelação e impressão 3D, feito em Portugal.</p>
        </div>
        <nav aria-label="Rodapé: navegação">
          <p class="font-semibold text-white">Navegação</p>
          <ul class="mt-2 flex flex-col gap-1">
            <li><a class="hover:text-white" href="index.html">Início</a></li>
            <li><a class="hover:text-white" href="sobre-nos.html">Sobre nós</a></li>
            <li><a class="hover:text-white" href="catalogo.php">Catálogo</a></li>
            <li><a class="hover:text-white" href="contactos.html">Contactos</a></li>
          </ul>
        </nav>
        <nav aria-label="Rodapé: categorias">
          <p class="font-semibold text-white">Categorias</p>
          <ul class="mt-2 flex flex-col gap-1">
            <li><a class="hover:text-white" href="catalogo.php?categoria=motas">Motas</a></li>
            <li><a class="hover:text-white" href="catalogo.php?categoria=carros">Carros</a></li>
            <li><a class="hover:text-white" href="catalogo.php?categoria=porta-chaves">Porta-chaves</a></li>
          </ul>
        </nav>
        <div>
          <p class="font-semibold text-white">Contacto</p>
          <ul class="mt-2 flex flex-col gap-1">
            <li>Instagram @motaprints</li>
            <li>motaprints@gmail.com</li>
          </ul>
        </div>
      </div>

    </footer>
  </body>
</html>
