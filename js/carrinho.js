// Carrinho de compras
// Os artigos ficam guardados no navegador (localStorage), como texto JSON.
// Este ficheiro é usado em duas páginas:
//   produto.html  -> botão "Adicionar ao carrinho"
//   carrinho.html -> lista de artigos, quantidades e total
// Cada artigo: { id, nome, preco, material, cor, texto, quantidade }

const CHAVE = 'carrinho';

// ---------- Funções de apoio ----------

// Lê o carrinho guardado. Se não houver nada (ou estiver estragado), devolve uma lista vazia.
function lerCarrinho() {
  const guardado = localStorage.getItem(CHAVE);
  if (guardado === null) {
    return [];
  }
  try {
    return JSON.parse(guardado);
  } catch (erro) {
    return [];
  }
}

// Guarda a lista de artigos como texto JSON
function guardarCarrinho(artigos) {
  localStorage.setItem(CHAVE, JSON.stringify(artigos));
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

    const novo = {
      id: formularioProduto.getAttribute('data-id'),
      nome: formularioProduto.getAttribute('data-nome'),
      preco: Number(formularioProduto.getAttribute('data-preco')),
      material: formularioProduto.querySelector('#material').value,
      cor: formularioProduto.querySelector('#cor').value,
      texto: formularioProduto.querySelector('#texto').value.trim(),
      quantidade: Number(formularioProduto.querySelector('#quantidade').value),
    };

    const artigos = lerCarrinho();

    // Se já existe um artigo igual (mesmo produto, material, cor e texto), soma a quantidade
    let encontrado = false;
    for (const artigo of artigos) {
      if (
        artigo.id === novo.id &&
        artigo.material === novo.material &&
        artigo.cor === novo.cor &&
        artigo.texto === novo.texto
      ) {
        artigo.quantidade = artigo.quantidade + novo.quantidade;
        encontrado = true;
      }
    }
    if (!encontrado) {
      artigos.push(novo);
    }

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
          <p class="mt-2 text-sm text-slate-500">${formatarPreco(artigo.preco)} cada</p>
        </div>
        <div class="flex flex-col items-end justify-between gap-2">
          <label>
            <span class="sr-only">Quantidade de ${escapar(artigo.nome)}</span>
            <input
              type="number"
              min="1"
              max="20"
              value="${artigo.quantidade}"
              data-quantidade="${i}"
              class="w-20 rounded border border-slate-300 px-2 py-1.5"
            />
          </label>
          <p class="font-semibold">${formatarPreco(subtotal)}</p>
          <button
            type="button"
            data-remover="${i}"
            class="text-sm text-red-700 underline hover:text-red-800"
          >Remover</button>
        </div>
      </li>`;
  }

  listaCarrinho.innerHTML = html;
  resumoArtigos.textContent = totalArtigos;
  resumoTotal.textContent = formatarPreco(total);

  // Como a lista foi desenhada de novo, ligamos os eventos aos campos e botões novos

  // Alterar a quantidade
  const campos = listaCarrinho.querySelectorAll('input[data-quantidade]');
  for (const campo of campos) {
    campo.addEventListener('change', () => {
      const indice = Number(campo.getAttribute('data-quantidade'));
      let quantidade = Number(campo.value);
      if (quantidade < 1) {
        quantidade = 1;
      }
      if (quantidade > 20) {
        quantidade = 20;
      }
      const lista = lerCarrinho();
      lista[indice].quantidade = quantidade;
      guardarCarrinho(lista);
      desenharCarrinho();
    });
  }

  // Remover um artigo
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

if (listaCarrinho !== null) {
  botaoEsvaziar.addEventListener('click', () => {
    localStorage.removeItem(CHAVE);
    desenharCarrinho();
  });

  botaoFinalizar.addEventListener('click', () => {
    // Simulação: ainda não há servidor para guardar a encomenda
    localStorage.removeItem(CHAVE);
    mensagem.textContent = 'Encomenda registada (simulação). Obrigado!';
    mensagem.classList.remove('hidden');
    desenharCarrinho();
  });

  desenharCarrinho();
}
