// Carrinho de compras
// Os artigos ficam guardados no navegador (localStorage), como texto JSON.
// Este ficheiro é usado em duas páginas:
//   produto.html  -> botão "Adicionar ao carrinho"
//   carrinho.html -> lista de artigos, remover, esvaziar e finalizar
// Cada artigo: { id, nome, preco, material, cor, texto, quantidade }

// ---------- Funções de apoio ----------

// Lê o carrinho guardado. Se ainda não há nada, devolve uma lista vazia.
function lerCarrinho() {
  const guardado = localStorage.getItem('carrinho');
  if (guardado === null) {
    return [];
  }
  return JSON.parse(guardado); // de texto JSON para lista
}

// Guarda a lista de artigos como texto JSON
function guardarCarrinho(artigos) {
  localStorage.setItem('carrinho', JSON.stringify(artigos)); // de lista para texto JSON
}

// 4.5 -> "4,50 €"
function formatarPreco(valor) {
  return valor.toFixed(2).replace('.', ',') + ' €';
}

// Troca os caracteres especiais do HTML, para um texto escrito pelo cliente
// nunca ser interpretado como código (o equivalente ao htmlspecialchars do PHP)
function escapar(texto) {
  return texto
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;');
}

// ---------- Página do produto: adicionar ao carrinho ----------

const formularioProduto = document.querySelector('#form-produto');

if (formularioProduto !== null) {
  formularioProduto.addEventListener('submit', (evento) => {
    evento.preventDefault(); // impede a página de recarregar

    const artigos = lerCarrinho();

    artigos.push({
      id: formularioProduto.getAttribute('data-id'),
      nome: formularioProduto.getAttribute('data-nome'),
      preco: Number(formularioProduto.getAttribute('data-preco')),
      material: formularioProduto.querySelector('#material').value,
      cor: formularioProduto.querySelector('#cor').value,
      texto: formularioProduto.querySelector('#texto').value.trim(),
      quantidade: Number(formularioProduto.querySelector('#quantidade').value),
    });

    guardarCarrinho(artigos);
    document.querySelector('#aviso-carrinho').classList.remove('hidden');
  });
}

// ---------- Página do carrinho ----------

const listaCarrinho = document.querySelector('#carrinho-lista');
const blocoVazio = document.querySelector('#carrinho-vazio');
const blocoConteudo = document.querySelector('#carrinho-conteudo');
const resumoArtigos = document.querySelector('#resumo-artigos');
const resumoTotal = document.querySelector('#resumo-total');
const botaoEsvaziar = document.querySelector('#esvaziar');
const botaoFinalizar = document.querySelector('#finalizar');
const mensagem = document.querySelector('#mensagem');

// Desenha a lista de artigos e o resumo a partir do que está guardado
function desenharCarrinho() {
  const artigos = lerCarrinho();

  if (artigos.length === 0) {
    blocoVazio.classList.remove('hidden');
    blocoConteudo.classList.add('hidden');
    return;
  }

  blocoVazio.classList.add('hidden');
  blocoConteudo.classList.remove('hidden');

  let html = '';
  let total = 0;
  let totalArtigos = 0;

  for (let i = 0; i < artigos.length; i++) {
    const artigo = artigos[i];
    const subtotal = artigo.preco * artigo.quantidade;
    total = total + subtotal;
    totalArtigos = totalArtigos + artigo.quantidade;

    // Linha com a gravação, só se o cliente escreveu alguma
    let gravacao = '';
    if (artigo.texto !== '') {
      gravacao = `<p class="text-sm text-slate-600">Gravação: ${escapar(artigo.texto)}</p>`;
    }

    html = html + `
      <li class="flex gap-4 rounded-lg border border-slate-200 bg-white p-4">
        <div class="min-w-0 flex-1">
          <h2 class="font-semibold">${escapar(artigo.nome)}</h2>
          <p class="mt-1 text-sm text-slate-600">${escapar(artigo.material.toUpperCase())} · ${escapar(artigo.cor)}</p>
          ${gravacao}
          <p class="mt-2 text-sm text-slate-500">${artigo.quantidade} × ${formatarPreco(artigo.preco)}</p>
        </div>
        <div class="flex flex-col items-end justify-between gap-2">
          <p class="font-semibold">${formatarPreco(subtotal)}</p>
          <button type="button" data-remover="${i}" class="text-sm text-red-700 underline hover:text-red-800">Remover</button>
        </div>
      </li>`;
  }

  listaCarrinho.innerHTML = html;
  resumoArtigos.textContent = totalArtigos;
  resumoTotal.textContent = formatarPreco(total);

  // Os botões "Remover" são novos (a lista foi desenhada de novo): ligamos-lhes o clique
  const botoes = listaCarrinho.querySelectorAll('button[data-remover]');
  for (const botao of botoes) {
    botao.addEventListener('click', () => {
      const indice = Number(botao.getAttribute('data-remover'));
      const lista = lerCarrinho();
      lista.splice(indice, 1); // apaga 1 artigo a partir dessa posição
      guardarCarrinho(lista);
      desenharCarrinho();
    });
  }
}

const blocoCheckout = document.querySelector('#bloco-checkout');
const formCheckout = document.querySelector('#form-checkout');
const inputItens = document.querySelector('#itens-carrinho');
const inputFicheiro = document.querySelector('#ficheiro');
const erroFicheiro = document.querySelector('#erro-ficheiro');
const botaoCancelar = document.querySelector('#cancelar-checkout');
const MAX_TAMANHO = 5 * 1024 * 1024; // 5 MB

if (listaCarrinho !== null) {
  botaoEsvaziar.addEventListener('click', () => {
    localStorage.removeItem('carrinho');
    blocoCheckout.classList.add('hidden');
    desenharCarrinho();
  });

  // Mostra o formulário ao clicar em "Finalizar encomenda"
  botaoFinalizar.addEventListener('click', () => {
    blocoCheckout.classList.remove('hidden');
    blocoCheckout.scrollIntoView({ behavior: 'smooth' });
  });

  botaoCancelar.addEventListener('click', () => {
    blocoCheckout.classList.add('hidden');
  });

  // Verifica o tamanho do ficheiro logo ao escolher
  inputFicheiro.addEventListener('change', () => {
    erroFicheiro.classList.add('hidden');
    const ficheiro = inputFicheiro.files[0];
    if (ficheiro && ficheiro.size > MAX_TAMANHO) {
      erroFicheiro.textContent = 'O ficheiro tem de ter no máximo 5 MB.';
      erroFicheiro.classList.remove('hidden');
      inputFicheiro.value = '';
    }
  });

  // Passa os artigos do localStorage para o formulário antes de enviar
  formCheckout.addEventListener('submit', (evento) => {
    const artigos = lerCarrinho();
    const ficheiro = inputFicheiro.files[0];

    if (artigos.length === 0) {
      evento.preventDefault();
      return;
    }

    if (ficheiro && ficheiro.size > MAX_TAMANHO) {
      evento.preventDefault();
      erroFicheiro.textContent = 'O ficheiro tem de ter no máximo 5 MB.';
      erroFicheiro.classList.remove('hidden');
      return;
    }

    inputItens.value = JSON.stringify(artigos);
  });

  desenharCarrinho();
}
