// Página de produto: mostra o produto indicado no endereço.
// Exemplo: produto.html?id=porta-chaves-nome
// Os dados vêm da lista "produtos" (js/produtos.js).

// ---------- 1. Ler o id do endereço e procurar o produto ----------

const parametrosEndereco = new URLSearchParams(window.location.search);
const idPedido = parametrosEndereco.get('id');

let produtoAtual = null;
for (const item of produtos) {
  if (item.id === idPedido) {
    produtoAtual = item;
  }
}

const areaProduto = document.querySelector('#produto-conteudo');
const areaErro = document.querySelector('#produto-erro');

if (produtoAtual === null) {
  // id em falta ou desconhecido
  areaErro.classList.remove('hidden');
} else {
  areaProduto.classList.remove('hidden');
  preencherProduto(produtoAtual);
}

// ---------- 2. Preencher a página com os dados do produto ----------

function preencherProduto(produto) {
  document.title = `${produto.nome} · MotaPrints`;
  document.querySelector('#trilho-produto').textContent = produto.nome;
  document.querySelector('#produto-nome').textContent = produto.nome;
  document.querySelector('#produto-preco').textContent = precoEmTexto(produto.preco);
  document.querySelector('#produto-descricao').textContent = produto.descricao;

  const foto = document.querySelector('#produto-foto');
  foto.setAttribute('src', produto.foto);
  foto.setAttribute('alt', produto.nome);

  // O formulário guarda os dados que o carrinho (js/carrinho.js) vai ler
  const formulario = document.querySelector('#form-produto');
  formulario.setAttribute('data-id', produto.id);
  formulario.setAttribute('data-nome', produto.nome);
  formulario.setAttribute('data-preco', produto.preco);

  // Opções de material
  let opcoesMaterial = '';
  for (const material of produto.materiais) {
    opcoesMaterial = opcoesMaterial + `<option value="${material}">${material.toUpperCase()}</option>`;
  }
  document.querySelector('#material').innerHTML = opcoesMaterial;

  // Opções de cor
  let opcoesCor = '';
  for (const cor of produto.cores) {
    opcoesCor = opcoesCor + `<option value="${cor}">${cor}</option>`;
  }
  document.querySelector('#cor').innerHTML = opcoesCor;

  // O campo do texto só aparece nos produtos personalizáveis
  const grupoTexto = document.querySelector('#grupo-texto');
  if (produto.personalizavel) {
    grupoTexto.classList.remove('hidden');
  } else {
    grupoTexto.classList.add('hidden');
  }

  // Ficha técnica
  let textoPersonalizacao = 'Sem texto; escolhe só a cor';
  if (produto.personalizavel) {
    textoPersonalizacao = 'Nome ou texto, até 20 caracteres';
  }
  const materiaisEmTexto = produto.materiais.join(', ').toUpperCase();
  document.querySelector('#ficha-tecnica').innerHTML = `
    <tr><th scope="row" class="w-1/3 bg-slate-50 px-4 py-3 font-semibold">Material</th><td class="px-4 py-3">${materiaisEmTexto}</td></tr>
    <tr><th scope="row" class="bg-slate-50 px-4 py-3 font-semibold">Cores</th><td class="px-4 py-3">${produto.cores.join(', ')}</td></tr>
    <tr><th scope="row" class="bg-slate-50 px-4 py-3 font-semibold">Personalização</th><td class="px-4 py-3">${textoPersonalizacao}</td></tr>
    <tr><th scope="row" class="bg-slate-50 px-4 py-3 font-semibold">Prazo de produção</th><td class="px-4 py-3">A confirmar com a MotaPrints</td></tr>`;

  desenharRelacionados(produto);
}

// ---------- 3. "Também te pode interessar": 3 outros produtos ----------

function desenharRelacionados(produto) {
  const outros = [];

  // Primeiro os da mesma categoria
  for (const item of produtos) {
    if (item.id !== produto.id && item.categoria === produto.categoria) {
      outros.push(item);
    }
  }
  // Depois os restantes, para completar
  for (const item of produtos) {
    if (item.id !== produto.id && !outros.includes(item)) {
      outros.push(item);
    }
  }

  const tres = outros.slice(0, 3); // só os 3 primeiros

  let html = '';
  for (const item of tres) {
    html = html + `
      <li>
        <a href="produto.html?id=${item.id}" class="block h-full overflow-hidden rounded-lg border border-slate-200 bg-white transition-shadow hover:shadow-md">
          <img src="${item.foto}" alt="${item.nome}" width="400" height="400" loading="lazy" class="aspect-square w-full object-cover" />
          <div class="p-3 sm:p-4">
            <h3 class="font-semibold leading-snug">${item.nome}</h3>
            <p class="mt-1 font-semibold text-blue-700">${precoEmTexto(item.preco)}</p>
          </div>
        </a>
      </li>`;
  }
  document.querySelector('#relacionados').innerHTML = html;
}
