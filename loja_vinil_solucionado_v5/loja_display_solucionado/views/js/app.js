document.addEventListener('DOMContentLoaded', () => {
  // Seletor de variação na página de detalhe atualiza preço e limite de estoque
  const selVariacao = document.getElementById('variacao_id');
  const precoExibido = document.getElementById('preco-exibido');
  const qtdInput = document.getElementById('quantidade');
  if (selVariacao) {
    const syncVariacao = () => {
      const opt = selVariacao.options[selVariacao.selectedIndex];
      if (!opt) return;
      const preco = opt.getAttribute('data-preco');
      const est = parseInt(opt.getAttribute('data-estoque') || '1', 10);
      if (preco && precoExibido) precoExibido.textContent = preco;
      if (qtdInput && est > 0) {
        qtdInput.max = String(est);
        if (parseInt(qtdInput.value || '1', 10) > est) qtdInput.value = String(est);
      }
    };
    selVariacao.addEventListener('change', syncVariacao);
    syncVariacao();
  }

  // Alternância Pix / Cartão no checkout
  const radiosPgto = document.querySelectorAll('[data-pgto-radio]');
  const boxPix = document.querySelector('[data-box-pix]');
  const boxCartao = document.querySelector('[data-box-cartao]');
  if (radiosPgto.length) {
    const syncPgto = () => {
      const selecionado = document.querySelector('[data-pgto-radio]:checked');
      const val = selecionado ? selecionado.value : 'pix';
      if (boxPix) boxPix.style.display = val === 'pix' ? '' : 'none';
      if (boxCartao) boxCartao.style.display = val === 'cartao' ? '' : 'none';
    };
    radiosPgto.forEach((r) => r.addEventListener('change', syncPgto));
    syncPgto();
  }

  // Cálculo automático do total no formulário de entrada de estoque por fornecedor
  const entradaForm = document.querySelector('[data-entrada-form]');
  if (entradaForm) {
    const qtdEl = entradaForm.querySelector('[data-ent-qtd]');
    const custoEl = entradaForm.querySelector('[data-ent-custo]');
    const totalEl = entradaForm.querySelector('[data-ent-total]');
    const parseMoeda = (v) => {
      let s = String(v || '').trim().replace(/[^\d,.-]/g, '');
      if (s.includes(',')) s = s.replace(/\./g, '').replace(',', '.');
      const n = parseFloat(s);
      return Number.isFinite(n) ? n : 0;
    };
    const calcTotal = () => {
      const q = parseInt(qtdEl?.value || '0', 10) || 0;
      const c = parseMoeda(custoEl?.value || '0');
      const tot = Math.max(0, q) * Math.max(0, c);
      if (totalEl) totalEl.textContent = tot.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    };
    qtdEl?.addEventListener('input', calcTotal);
    custoEl?.addEventListener('input', calcTotal);
    calcTotal();
  }

  // Consulta automática / botão ViaCEP
  document.querySelectorAll('[data-viacep-form]').forEach((form) => {
    const cepInput = form.querySelector('[data-cep-input]');
    const btnCep = form.querySelector('[data-buscar-cep]');
    const statusEl = form.querySelector('[data-cep-status]');
    const logradouroEl = form.querySelector('[data-cep-logradouro]');
    const bairroEl = form.querySelector('[data-cep-bairro]');
    const cidadeEl = form.querySelector('[data-cep-cidade]');
    const ufEl = form.querySelector('[data-cep-uf]');
    const numeroEl = form.querySelector('[data-cep-numero]');

    const buscar = async () => {
      if (!cepInput) return;
      const limpo = cepInput.value.replace(/\D/g, '');
      if (limpo.length !== 8) {
        if (statusEl) statusEl.textContent = 'Digite um CEP válido com 8 dígitos.';
        return;
      }
      if (statusEl) statusEl.textContent = 'Consultando ViaCEP…';
      try {
        const resp = await fetch(`index.php?action=api_cep&cep=${encodeURIComponent(limpo)}`);
        const data = await resp.json();
        if (data.erro) {
          if (statusEl) statusEl.textContent = data.erro;
          return;
        }
        if (logradouroEl && data.logradouro) logradouroEl.value = data.logradouro;
        if (bairroEl && data.bairro) bairroEl.value = data.bairro;
        if (cidadeEl && data.cidade) cidadeEl.value = data.cidade;
        if (ufEl && data.uf) ufEl.value = data.uf.toUpperCase();
        if (statusEl) statusEl.textContent = 'Endereço preenchido via ViaCEP.';
        if (numeroEl && !numeroEl.value) numeroEl.focus();
      } catch (e) {
        if (statusEl) statusEl.textContent = 'Não foi possível consultar o CEP agora.';
      }
    };

    btnCep?.addEventListener('click', buscar);
    cepInput?.addEventListener('blur', () => {
      if (cepInput.value.replace(/\D/g, '').length === 8) buscar();
    });
  });

  if (typeof Chart === 'undefined') return;

  const corPrimaria = getComputedStyle(document.documentElement).getPropertyValue('--accent').trim() || '#b83b08';
  const corTinta = getComputedStyle(document.documentElement).getPropertyValue('--ink').trim() || '#17130f';
  const gradeCor = 'rgba(23, 19, 15, 0.08)';
  const paleta = ['#b83b08', '#17130f', '#2b6cb0', '#165b33', '#b7791f', '#6b46c1', '#2c7a7b', '#9b2c2c'];

  const lerJson = (el, attr) => {
    try { return JSON.parse(el.getAttribute(attr) || '[]'); } catch (e) { return []; }
  };

  const elReceita = document.getElementById('graficoReceita');
  if (elReceita) {
    new Chart(elReceita, {
      type: 'line',
      data: {
        labels: lerJson(elReceita, 'data-labels'),
        datasets: [{
          label: 'Receita paga (R$)',
          data: lerJson(elReceita, 'data-valores'),
          borderColor: corPrimaria,
          backgroundColor: corPrimaria + '22',
          fill: true,
          tension: 0.35,
          borderWidth: 2.5,
          pointRadius: 4,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          x: { grid: { display: false } },
          y: { beginAtZero: true, grid: { color: gradeCor } }
        }
      }
    });
  }

  const elCat = document.getElementById('graficoCategorias');
  if (elCat) {
    const labels = lerJson(elCat, 'data-labels');
    new Chart(elCat, {
      type: 'bar',
      data: {
        labels,
        datasets: [{
          label: 'Unidades',
          data: lerJson(elCat, 'data-valores'),
          backgroundColor: labels.map((_, i) => paleta[i % paleta.length]),
          borderRadius: 6,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          x: { grid: { display: false } },
          y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gradeCor } }
        }
      }
    });
  }

  const elPag = document.getElementById('graficoPagamentos');
  if (elPag) {
    new Chart(elPag, {
      type: 'doughnut',
      data: {
        labels: lerJson(elPag, 'data-labels'),
        datasets: [{
          data: lerJson(elPag, 'data-valores'),
          backgroundColor: [corPrimaria, corTinta, '#b7791f'],
          borderWidth: 0,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '62%',
        plugins: { legend: { position: 'bottom' } }
      }
    });
  }
});
