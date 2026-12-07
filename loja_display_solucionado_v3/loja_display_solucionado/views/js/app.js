// Comportamentos de interface, API ViaCEP, checkout e gráficos.
document.addEventListener('DOMContentLoaded', () => {
  // Confirmação antes de ações destrutivas
  document.querySelectorAll('form[data-confirmar]').forEach(f => f.addEventListener('submit', e => {
    if (!confirm(f.dataset.confirmar)) e.preventDefault();
  }));

  // Seleção de variação no detalhe do disco
  const selVar = document.getElementById('variacao_id');
  const precoEl = document.getElementById('preco-exibido');
  const qtdEl = document.getElementById('quantidade');
  if (selVar && precoEl && qtdEl) {
    selVar.addEventListener('change', () => {
      const opt = selVar.options[selVar.selectedIndex];
      if (opt.dataset.preco) precoEl.textContent = opt.dataset.preco;
      if (opt.dataset.estoque) {
        qtdEl.max = opt.dataset.estoque;
        if (parseInt(qtdEl.value, 10) > parseInt(opt.dataset.estoque, 10)) {
          qtdEl.value = opt.dataset.estoque;
        }
      }
    });
  }

  // Máscara visual leve de CPF (sem bloquear envio)
  document.querySelectorAll('#cpf').forEach(inp => {
    inp.addEventListener('input', () => {
      let v = inp.value.replace(/\D/g, '').slice(0, 11);
      v = v.replace(/(\d{3})(\d)/, '$1.$2');
      v = v.replace(/(\d{3})(\d)/, '$1.$2');
      v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
      inp.value = v;
    });
  });

  // Integração API ViaCEP (automática ao digitar 8 dígitos ou clicar no botão)
  const cepInput = document.querySelector('[data-viacep]');
  const btnCep = document.querySelector('[data-btn-cep]');
  const cepStatus = document.getElementById('cep-status');

  async function buscarViaCep() {
    if (!cepInput) return;
    const limpo = cepInput.value.replace(/\D/g, '');
    if (limpo.length !== 8) {
      if (cepStatus) cepStatus.textContent = 'Digite os 8 números do CEP.';
      return;
    }
    if (cepStatus) cepStatus.textContent = 'Consultando ViaCEP…';

    try {
      let dados = null;
      try {
        const resDireto = await fetch(`https://viacep.com.br/ws/${limpo}/json/`);
        if (resDireto.ok) dados = await resDireto.json();
      } catch (_) {
        // Fallback para proxy PHP interno
      }
      if (!dados) {
        const resProxy = await fetch(`index.php?action=api_cep&cep=${limpo}`);
        if (resProxy.ok) dados = await resProxy.json();
      }

      if (!dados || dados.erro) {
        if (cepStatus) cepStatus.textContent = 'CEP não encontrado.';
        return;
      }

      const setVal = (id, val) => {
        const el = document.getElementById(id);
        if (el && val) el.value = val;
      };
      setVal('logradouro', dados.logradouro);
      setVal('bairro', dados.bairro);
      setVal('cidade', dados.localidade);
      setVal('uf', dados.uf);

      if (cepStatus) cepStatus.textContent = `Endereço localizado: ${dados.localidade}/${dados.uf}`;
      const numEl = document.getElementById('numero');
      if (numEl && !numEl.value) numEl.focus();
    } catch (err) {
      if (cepStatus) cepStatus.textContent = 'Falha ao consultar ViaCEP.';
    }
  }

  if (cepInput) {
    cepInput.addEventListener('input', () => {
      let v = cepInput.value.replace(/\D/g, '').slice(0, 8);
      if (v.length > 5) v = v.slice(0, 5) + '-' + v.slice(5);
      cepInput.value = v;
      if (v.replace(/\D/g, '').length === 8) {
        buscarViaCep();
      }
    });
  }
  if (btnCep) {
    btnCep.addEventListener('click', buscarViaCep);
  }

  // Alternar Pix / Cartão no checkout
  const radiosPgto = document.querySelectorAll('input[name="forma_pagamento"]');
  const boxPix = document.getElementById('box-pix');
  const boxCartao = document.getElementById('box-cartao');
  if (radiosPgto.length && boxPix && boxCartao) {
    radiosPgto.forEach(r => r.addEventListener('change', () => {
      boxPix.style.display = r.value === 'pix' ? 'block' : 'none';
      boxCartao.style.display = r.value === 'cartao' ? 'block' : 'none';
    }));
  }

  // Máscaras de cartão
  const numCartao = document.getElementById('numero_cartao');
  if (numCartao) {
    numCartao.addEventListener('input', () => {
      let v = numCartao.value.replace(/\D/g, '').slice(0, 16);
      numCartao.value = v.replace(/(\d{4})(?=\d)/g, '$1 ');
    });
  }
  const valCartao = document.getElementById('validade_cartao');
  if (valCartao) {
    valCartao.addEventListener('input', () => {
      let v = valCartao.value.replace(/\D/g, '').slice(0, 4);
      if (v.length >= 3) v = v.slice(0, 2) + '/' + v.slice(2);
      valCartao.value = v;
    });
  }
});

// Painel administrativo: gráficos (Chart.js)
document.addEventListener('DOMContentLoaded', () => {
  const caixa = document.querySelector('[data-graficos]');
  if (!caixa || typeof Chart === 'undefined') return;
  const d = JSON.parse(caixa.dataset.graficos);
  const css = getComputedStyle(document.documentElement);
  const cor = n => css.getPropertyValue(n).trim();
  const paleta = [cor('--c1'), cor('--c2'), cor('--c3'), cor('--c4'), cor('--c5'), cor('--c6')];
  Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
  Chart.defaults.color = cor('--texto-2');
  Chart.defaults.maintainAspectRatio = false;
  const brl = v => v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
  const grade = { color: cor('--linha') };
  const pega = id => document.getElementById(id);

  if (pega('g-receita')) new Chart(pega('g-receita'), {
    type: 'line',
    data: { labels: d.receita.labels, datasets: [{ label: 'Receita', data: d.receita.valores, borderColor: cor('--c1'),
      backgroundColor: cor('--c1-suave'), fill: true, tension: .35, pointRadius: 4, pointBackgroundColor: cor('--c1') }] },
    options: { plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => brl(c.parsed.y) } } },
      scales: { y: { beginAtZero: true, grid: grade, ticks: { callback: v => brl(v) } }, x: { grid: { display: false } } } }
  });

  if (pega('g-estoque')) new Chart(pega('g-estoque'), {
    type: 'bar',
    data: { labels: d.estoque.labels, datasets: [{ label: 'Unidades', data: d.estoque.valores, backgroundColor: paleta, borderRadius: 6 }] },
    options: { plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, grid: grade, ticks: { precision: 0 } }, x: { grid: { display: false } } } }
  });

  if (pega('g-tipos')) new Chart(pega('g-tipos'), {
    type: 'doughnut',
    data: { labels: d.tipos.labels, datasets: [{ data: d.tipos.valores, backgroundColor: [cor('--c1'), cor('--c2'), cor('--c3')], borderWidth: 0 }] },
    options: { cutout: '62%', plugins: { legend: { position: 'bottom' } } }
  });

  if (pega('g-top')) new Chart(pega('g-top'), {
    type: 'bar',
    data: { labels: d.top.labels, datasets: [{ label: 'Unidades', data: d.top.valores, backgroundColor: cor('--c2'), borderRadius: 6 }] },
    options: { indexAxis: 'y', plugins: { legend: { display: false } },
      scales: { x: { beginAtZero: true, grid: grade, ticks: { precision: 0 } }, y: { grid: { display: false } } } }
  });
});
