// Comportamentos de interface, login rápido, checkout e gráficos.
document.addEventListener('DOMContentLoaded', () => {
  // Preenchimento rápido de contas de teste no login
  document.querySelectorAll('[data-fill-email]').forEach(btn => {
    btn.addEventListener('click', () => {
      const emailInp = document.getElementById('email');
      const passInp = document.getElementById('senha');
      if (emailInp) emailInp.value = btn.dataset.fillEmail;
      if (passInp) passInp.value = btn.dataset.fillPass;
    });
  });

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

  // Máscara de CPF
  document.querySelectorAll('#cpf').forEach(inp => {
    inp.addEventListener('input', () => {
      let v = inp.value.replace(/\D/g, '').slice(0, 11);
      v = v.replace(/(\d{3})(\d)/, '$1.$2');
      v = v.replace(/(\d{3})(\d)/, '$1.$2');
      v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
      inp.value = v;
    });
  });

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
