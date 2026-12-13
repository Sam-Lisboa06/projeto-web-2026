<?php
// MotaPrints · produto.php?id=porta-chaves-nome
// A página de produto lê o produto DIRETAMENTE da base de dados, pelo código que vem no endereço.
//
// - O código vem de $_GET['id']. Vai para a consulta como PARÂMETRO (prepare + execute),
//   nunca colado no texto SQL: assim não há SQL injection.
// - Se o produto não existir, mostra "Produto não encontrado" (e o estado 404).
// - Os materiais e as cores estão na base como texto separado por vírgulas ("petg,pla"):
//   o explode() transforma-os numa lista para fazer as opções dos <select>.
// - O formulário leva o código, o nome e o preço em data-..., que o js/carrinho.js lê.

$codigo  = $_GET['id'] ?? '';
$produto = null;
$erroBd  = '';

try {
    require __DIR__ . '/bd/ligacao.php';

    if (is_string($codigo) && $codigo !== '') {
        $sql = 'SELECT p.codigo, p.nome, p.preco, p.materiais, p.cores, p.foto, p.descricao, p.personalizavel
                FROM produtos p
                WHERE p.codigo = :codigo';
        $consulta = $bd->prepare($sql);
        $consulta->execute(['codigo' => $codigo]);
        $produto = $consulta->fetch(); // false se não existir
    }
} catch (RuntimeException | PDOException $e) {
    $erroBd = 'A página não está disponível neste momento.';
}

if ($erroBd === '' && !$produto) {
    http_response_code(404);
}

// "petg,pla" -> ['petg', 'pla']
$materiais = $produto ? explode(',', $produto['materiais']) : [];
$cores     = $produto ? explode(',', $produto['cores']) : [];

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
      content="Produto impresso em 3D pela MotaPrints: escolhe o material e a cor."
    />
    <title><?= $produto ? htmlspecialchars($produto['nome']) : 'Produto' ?> · MotaPrints</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/menu.js" defer></script>
    <script src="js/carrinho.js" defer></script>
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
           class="block rounded px-3 py-1.5 bg-blue-100 text-blue-800 font-semibold">Catálogo</a>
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
        <a href="catalogo.php" class="hover:underline">Catálogo</a>
        <span aria-hidden="true"> › </span>
        <span aria-current="page"><?= $produto ? htmlspecialchars($produto['nome']) : 'Produto' ?></span>
      </nav>

      <?php if ($erroBd !== ''): ?>
        <p class="mt-8 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
          <?= htmlspecialchars($erroBd) ?>
        </p>

      <?php elseif (!$produto): ?>
        <div class="mt-8 rounded-lg border border-slate-200 bg-white p-8 text-center">
          <p class="text-lg font-semibold">Produto não encontrado.</p>
          <a href="catalogo.php"
             class="mt-6 inline-block rounded bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">Voltar ao catálogo</a>
        </div>

      <?php else: ?>
        <article class="mt-4 grid gap-8 lg:grid-cols-2">
          <!-- Foto -->
          <img
            src="<?= htmlspecialchars($produto['foto']) ?>"
            alt="<?= htmlspecialchars($produto['nome']) ?>"
            width="800" height="800"
            class="aspect-square w-full rounded-lg bg-slate-200 object-cover"
          />

          <!-- Informação e opções de compra -->
          <div class="flex flex-col gap-5">
            <div>
              <h1 class="text-3xl font-bold tracking-tight"><?= htmlspecialchars($produto['nome']) ?></h1>
              <p class="mt-2 text-2xl font-semibold text-blue-700"><?= preco($produto['preco']) ?></p>
            </div>
            <p class="max-w-prose text-slate-700"><?= htmlspecialchars($produto['descricao']) ?></p>

            <!-- Os data-... são lidos por js/carrinho.js ao adicionar ao carrinho -->
            <form
              id="form-produto"
              data-id="<?= htmlspecialchars($produto['codigo']) ?>"
              data-nome="<?= htmlspecialchars($produto['nome']) ?>"
              data-preco="<?= htmlspecialchars((string) $produto['preco']) ?>"
              action="#"
              method="post"
              class="flex flex-col gap-4 rounded-lg border border-slate-200 bg-white p-4 sm:p-6"
            >
              <div class="grid gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-1">
                  <label for="material" class="font-semibold">Material</label>
                  <select id="material" name="material" required class="w-full rounded border border-slate-300 bg-white px-3 py-2.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                    <?php foreach ($materiais as $material): ?>
                      <option value="<?= htmlspecialchars($material) ?>"><?= htmlspecialchars(strtoupper($material)) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="flex flex-col gap-1">
                  <label for="cor" class="font-semibold">Cor</label>
                  <select id="cor" name="cor" required class="w-full rounded border border-slate-300 bg-white px-3 py-2.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                    <?php foreach ($cores as $cor): ?>
                      <option value="<?= htmlspecialchars($cor) ?>"><?= htmlspecialchars($cor) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <!-- O campo existe sempre (o carrinho.js lê-o), mas só se vê nos produtos personalizáveis -->
              <div id="grupo-texto" class="<?= $produto['personalizavel'] ? '' : 'hidden' ?> flex flex-col gap-1">
                <label for="texto" class="font-semibold">Nome ou texto</label>
                <input id="texto" name="texto" type="text" maxlength="20" placeholder="ex.: Miguel" class="w-full rounded border border-slate-300 bg-white px-3 py-2.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" />
                <p class="text-sm text-slate-500">Até 20 caracteres.</p>
              </div>

              <div class="flex flex-col gap-1 sm:w-32">
                <label for="quantidade" class="font-semibold">Quantidade</label>
                <input id="quantidade" name="quantidade" type="number" min="1" max="20" value="1" required class="w-full rounded border border-slate-300 bg-white px-3 py-2.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" />
              </div>

              <button
                type="submit"
                class="rounded bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
              >
                Adicionar ao carrinho
              </button>

              <p id="aviso-carrinho" role="status" class="hidden rounded bg-green-50 p-3 text-sm text-green-800">
                Adicionado ao carrinho.
                <a href="carrinho.html" class="font-semibold underline">Ver carrinho</a>
              </p>
            </form>

            <!-- Ficha técnica -->
            <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
              <table class="w-full text-left text-sm">
                <caption class="sr-only">Ficha técnica</caption>
                <tbody class="divide-y divide-slate-200">
                  <tr>
                    <th scope="row" class="w-1/3 bg-slate-50 px-4 py-3 font-semibold">Material</th>
                    <td class="px-4 py-3"><?= htmlspecialchars(strtoupper(implode(', ', $materiais))) ?></td>
                  </tr>
                  <tr>
                    <th scope="row" class="bg-slate-50 px-4 py-3 font-semibold">Cores</th>
                    <td class="px-4 py-3"><?= htmlspecialchars(implode(', ', $cores)) ?></td>
                  </tr>
                  <tr>
                    <th scope="row" class="bg-slate-50 px-4 py-3 font-semibold">Personalização</th>
                    <td class="px-4 py-3"><?= $produto['personalizavel'] ? 'Nome ou texto, até 20 caracteres' : 'Sem texto; escolhe só a cor' ?></td>
                  </tr>
                  <tr>
                    <th scope="row" class="bg-slate-50 px-4 py-3 font-semibold">Prazo de produção</th>
                    <td class="px-4 py-3">A confirmar com a MotaPrints</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </article>
      <?php endif; ?>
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
