// Interações progressivas da Loja Display.
document.addEventListener('DOMContentLoaded', () => {
  // 1. Vitrine: busca com debounce e filtro por gênero sem recarregar a página
  const form = document.querySelector('.filtros');
  const wrap = document.getElementById('vitrine-wrap');
  if (form && wrap) {
    let timer;
    const atualizar = () => {
      const qs = new URLSearchParams(new FormData(form));
      history.replaceState(null, '', 'index.php?' + qs);
      qs.set('parcial', '1');
      fetch('index.php?' + qs).then(r => r.text()).then(html => { wrap.innerHTML = html; });
    };
    form.querySelector('select')?.addEventListener('change', atualizar);
    form.querySelector('input[type="search"]')?.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(atualizar, 260);
    });
    form.addEventListener('submit', e => { e.preventDefault(); atualizar(); });
  }

  // 2. Detalhe do disco: atualiza preço e limite de estoque ao trocar edição
  const selVariacao = document.getElementById('variacao_id');
  const precoExibido = document.getElementById('preco-exibido');
  const inputQtd = document.getElementById('quantidade');
  if (selVariacao && precoExibido) {
    selVariacao.addEventListener('change', () => {
      const opt = selVariacao.options[selVariacao.selectedIndex];
      if (opt.dataset.preco) precoExibido.textContent = opt.dataset.preco;
      if (inputQtd && opt.dataset.estoque) {
        inputQtd.max = opt.dataset.estoque;
        if (Number(inputQtd.value) > Number(opt.dataset.estoque)) {
          inputQtd.value = opt.dataset.estoque;
        }
      }
    });
  }

  // 3. Máscaras de CPF, Cartão e Validade
  document.querySelectorAll('[data-mask="cpf"]').forEach(el => {
    el.addEventListener('input', () => {
      let v = el.value.replace(/\D/g, '').slice(0, 11);
      v = v.replace(/(\d{3})(\d)/, '$1.$2');
      v = v.replace(/(\d{3})(\d)/, '$1.$2');
      v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
      el.value = v;
    });
  });

  document.querySelectorAll('[data-mask="cartao"]').forEach(el => {
    el.addEventListener('input', () => {
      let v = el.value.replace(/\D/g, '').slice(0, 16);
      el.value = v.replace(/(\d{4})(?=\d)/g, '$1 ');
    });
  });

  document.querySelectorAll('[data-mask="validade"]').forEach(el => {
    el.addEventListener('input', () => {
      let v = el.value.replace(/\D/g, '').slice(0, 4);
      if (v.length >= 3) v = v.slice(0, 2) + '/' + v.slice(2);
      el.value = v;
    });
  });

  // 4. Checkout: alterna painel Pix / Cartão
  const radiosPgto = document.querySelectorAll('input[name="forma_pagamento"]');
  const boxPix = document.getElementById('box-pix');
  const boxCartao = document.getElementById('box-cartao');
  if (radiosPgto.length && boxPix && boxCartao) {
    radiosPgto.forEach(r => r.addEventListener('change', () => {
      boxPix.classList.toggle('oculto', r.value !== 'pix');
      boxCartao.classList.toggle('oculto', r.value !== 'cartao');
    }));
  }

  // 5. Gráficos do painel administrativo (Chart.js)
  const caixa = document.querySelector('[data-graficos]');
  if (!caixa || typeof Chart === 'undefined') return;
  const d = JSON.parse(caixa.dataset.graficos);
  const paleta = ['#d9480f', '#1f6f6b', '#e8a33d', '#8c2f39', '#3b5b92', '#6b7a3a'];
  Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
  Chart.defaults.color = '#5f5750';
  Chart.defaults.maintainAspectRatio = false;
  const brl = v => v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

  new Chart(document.getElementById('g-receita'), {
    type: 'line',
    data: { labels: d.receita.labels, datasets: [{ data: d.receita.valores, borderColor: '#d9480f',
            backgroundColor: 'rgba(217,72,15,.14)', fill: true, tension: .35, pointRadius: 4 }] },
    options: { plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => brl(c.parsed.y) } } },
               scales: { y: { beginAtZero: true, ticks: { callback: v => brl(v) } } } }
  });

  new Chart(document.getElementById('g-estoque'), {
    type: 'bar',
    data: { labels: d.estoque.labels, datasets: [{ data: d.estoque.valores, backgroundColor: paleta, borderRadius: 6 }] },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
  });

  new Chart(document.getElementById('g-tipos'), {
    type: 'doughnut',
    data: { labels: d.tipos.labels, datasets: [{ data: d.tipos.valores, backgroundColor: ['#d9480f', '#1f6f6b', '#e8a33d'], borderWidth: 0 }] },
    options: { cutout: '62%', plugins: { legend: { position: 'bottom' } } }
  });

  const elTop = document.getElementById('g-top');
  if (elTop && d.top.labels.length) {
    new Chart(elTop, {
      type: 'bar',
      data: { labels: d.top.labels, datasets: [{ data: d.top.valores, backgroundColor: '#1f6f6b', borderRadius: 6 }] },
      options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
  }
});
