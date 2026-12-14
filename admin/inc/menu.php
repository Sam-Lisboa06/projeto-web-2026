<?php
// painel lateral de opções, igual em todas as páginas do admin
//
// antes do require, cada página diz quem é:
//   $paginaAtual = 'painel';
//   require __DIR__ . '/inc/menu.php';


$paginaAtual = $paginaAtual ?? '';

$classeAtiva  = 'bg-slate-800 text-white font-medium';
$classeNormal = 'text-slate-300 hover:bg-slate-800 hover:text-white';
?>
<aside class="flex flex-col bg-slate-900 text-white md:sticky md:top-0 md:h-screen">

  <div class="border-b border-slate-800 px-5 py-5">
    <span class="block text-2xl font-bold tracking-tight">MotaPrints</span>
    <span class="block text-xs uppercase tracking-widest text-slate-400">administração</span>
  </div>

  <nav aria-label="Administração" class="flex-1 overflow-y-auto px-3 py-4">
    <ul class="flex flex-col gap-1 text-sm">
      <li>
        <a href="painel.php"
           class="block rounded px-3 py-2 <?= $paginaAtual === 'painel' ? $classeAtiva : $classeNormal ?>"
           <?= $paginaAtual === 'painel' ? 'aria-current="page"' : '' ?>>Painel</a>
      </li>
      <li class="mt-3">
        <a href="produtos.php"
           class="block rounded px-3 py-2 <?= $paginaAtual === 'produtos' ? $classeAtiva : $classeNormal ?>"
           <?= $paginaAtual === 'produtos' ? 'aria-current="page"' : '' ?>>Produtos</a>
      </li>

      <li>
        <a href="encomendas.php"
           class="block rounded px-3 py-2 <?= $paginaAtual === 'encomendas' ? $classeAtiva : $classeNormal ?>"
           <?= $paginaAtual === 'encomendas' ? 'aria-current="page"' : '' ?>>Encomendas</a>
      </li>
      
      <li class="mt-3">
        <a href="../index.html" class="block rounded px-3 py-2 <?= $classeNormal ?>">Ver o site</a>
      </li>
    </ul>
  </nav>

  <!-- terminar sessão é uma alteração (POST-->
  <form action="sair.php" method="post" class="border-t border-slate-800 px-3 py-4">
    <button type="submit" class="w-full rounded px-3 py-2 text-left text-sm text-slate-300 hover:bg-slate-800 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
      Terminar sessão
    </button>
  </form>

</aside>
