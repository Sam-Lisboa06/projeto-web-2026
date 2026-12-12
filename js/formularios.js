// Formulários de contactos.html e pedido-especial.html.
// Ainda não há servidor que receba as mensagens: ao enviar, mostra-se uma confirmação (simulação).
// Mais tarde, o action do formulário passa a apontar para um ficheiro PHP.

const TAMANHO_MAXIMO = 10 * 1024 * 1024; // 10 MB, em bytes

// Mostra uma mensagem num aviso que estava escondido
function mostrarAviso(aviso, texto) {
  aviso.textContent = texto;
  aviso.classList.remove('hidden');
}

// ---------- Página de contactos ----------

const formContacto = document.querySelector('#form-contacto');

if (formContacto !== null) {
  const avisoContacto = document.querySelector('#aviso-contacto');

  formContacto.addEventListener('submit', (evento) => {
    evento.preventDefault(); // impede a página de recarregar
    const nome = formContacto.querySelector('#nome').value.trim();
    mostrarAviso(avisoContacto, `Obrigado, ${nome}! Mensagem enviada (simulação). Respondemos assim que possível.`);
    formContacto.reset();
  });
}

// ---------- Página de pedido de peça especial ----------

const formPedido = document.querySelector('#form-pedido');

if (formPedido !== null) {
  const avisoPedido = document.querySelector('#aviso-pedido');
  const campoFicheiro = document.querySelector('#ficheiro');
  const erroFicheiro = document.querySelector('#erro-ficheiro');

  // Ficheiro demasiado grande: avisa e limpa o campo
  campoFicheiro.addEventListener('change', () => {
    erroFicheiro.classList.add('hidden');
    if (campoFicheiro.files.length > 0 && campoFicheiro.files[0].size > TAMANHO_MAXIMO) {
      erroFicheiro.textContent = 'O ficheiro tem mais de 10 MB. Escolhe um mais pequeno.';
      erroFicheiro.classList.remove('hidden');
      campoFicheiro.value = '';
    }
  });

  formPedido.addEventListener('submit', (evento) => {
    evento.preventDefault();
    const nome = formPedido.querySelector('#nome').value.trim();
    mostrarAviso(avisoPedido, `Obrigado, ${nome}! Pedido enviado (simulação). Respondemos com um orçamento.`);
    formPedido.reset();
  });
}
