// Formulários de contactos.html e pedido-especial.html.
// Ainda não há servidor que receba as mensagens: ao enviar, mostra-se uma confirmação (simulação).
// Mais tarde, o action do formulário passa a apontar para um ficheiro PHP.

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
    mostrarAviso(avisoContacto, `Obrigado, ${nome}! Mensagem enviada.`);
    formContacto.reset();
  });
}

// ---------- Página de pedido de peça especial ----------

const formPedido = document.querySelector('#form-pedido');

if (formPedido !== null) {
  const avisoPedido = document.querySelector('#aviso-pedido');
  const campoFicheiro = formPedido.querySelector('#ficheiro');
  const erroFicheiro = formPedido.querySelector('#erro-ficheiro');
  const MAX_FICHEIRO = 5 * 1024 * 1024; // 5 MB

  if (campoFicheiro !== null && erroFicheiro !== null) {
    campoFicheiro.addEventListener('change', () => {
      const ficheiro = campoFicheiro.files[0];

      if (ficheiro && ficheiro.size > MAX_FICHEIRO) {
        erroFicheiro.textContent = 'O ficheiro ultrapassa o limite de 5 MB.';
        erroFicheiro.classList.remove('hidden');
        campoFicheiro.value = '';
      } else {
        erroFicheiro.textContent = '';
        erroFicheiro.classList.add('hidden');
      }
    });
  }

  formPedido.addEventListener('submit', (evento) => {
    evento.preventDefault();
    const nome = formPedido.querySelector('#nome').value.trim();
    mostrarAviso(avisoPedido, `Obrigado, ${nome}! Pedido enviado.`);
    formPedido.reset();
    if (erroFicheiro !== null) {
      erroFicheiro.textContent = '';
      erroFicheiro.classList.add('hidden');
    }
  });
}
