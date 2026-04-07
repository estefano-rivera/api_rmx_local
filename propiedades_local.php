<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Propiedades Oficina 449</title>
  <style>
    :root {
      --text: #1f2a37;
      --muted: #6b7280;
      --accent: #0f4c81;
      --bg: #f4f7fb;
      --card: #ffffff;
      --line: #d8e0ea;
    }

    * { box-sizing: border-box; }
    body {
      margin: 0;
      background: var(--bg);
      color: var(--text);
      font-family: "Segoe UI", Tahoma, sans-serif;
    }
    .container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 0 14px;
    }
    .topbar {
      display: flex;
      gap: 10px;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      margin-bottom: 12px;
    }
    h1 {
      margin: 0;
      font-size: 1.3rem;
      color: var(--accent);
    }
    .actions {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }
    button {
      border: 1px solid var(--line);
      background: var(--card);
      color: var(--text);
      border-radius: 8px;
      padding: 8px 12px;
      cursor: pointer;
    }
    button.primary {
      background: var(--accent);
      border-color: var(--accent);
      color: #fff;
    }
    .status {
      margin: 8px 0 12px;
      color: var(--muted);
    }
    .table-wrap {
      background: var(--card);
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: auto;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 980px;
    }
    th, td {
      padding: 10px;
      border-bottom: 1px solid var(--line);
      font-size: 0.9rem;
      text-align: left;
      vertical-align: top;
    }
    th {
      background: #f8fbff;
      color: #12385a;
      position: sticky;
      top: 0;
    }
    .badge {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 999px;
      background: #e8eef6;
      font-size: 0.8rem;
    }
    .pager {
      display: flex;
      gap: 8px;
      align-items: center;
      justify-content: flex-end;
      margin-top: 12px;
      flex-wrap: wrap;
    }
    .link-btn {
      border: 1px solid var(--accent);
      color: var(--accent);
      text-decoration: none;
      border-radius: 8px;
      padding: 6px 10px;
      display: inline-block;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="topbar">
      <h1>Propiedades RE/MAX - Oficina 449</h1>
      <div class="actions">
        <button id="btn-all" class="primary">Todas</button>
        <button id="btn-sale">Venta</button>
        <button id="btn-rent">Renta</button>
      </div>
    </div>

    <p id="status" class="status">Cargando...</p>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Clave</th>
            <th>Operación</th>
            <th>Tipo</th>
            <th>Precio</th>
            <th>Ubicación</th>
            <th>Cuartos</th>
            <th>Baños</th>
            <th>M2 Terreno</th>
            <th>Detalle</th>
          </tr>
        </thead>
        <tbody id="tbody"></tbody>
      </table>
    </div>

    <div class="pager">
      <button id="prev">Anterior</button>
      <span id="page-label" class="badge">Página 1</span>
      <button id="next">Siguiente</button>
    </div>
  </div>

  <script>
    const statusEl = document.getElementById('status');
    const tbodyEl = document.getElementById('tbody');
    const pageLabel = document.getElementById('page-label');
    const prevBtn = document.getElementById('prev');
    const nextBtn = document.getElementById('next');
    const btnAll = document.getElementById('btn-all');
    const btnSale = document.getElementById('btn-sale');
    const btnRent = document.getElementById('btn-rent');

    let allRows = [];
    let currentPage = 1;
    const pageSize = 20;
    let currentFilter = '';

    function setActive(button) {
      [btnAll, btnSale, btnRent].forEach(btn => btn.classList.remove('primary'));
      button.classList.add('primary');
    }

    function esc(v) {
      return String(v ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#39;');
    }

    function opLabel(op) {
      if (op === '1') return 'Venta';
      if (op === '2') return 'Renta';
      return 'N/D';
    }

    function money(item) {
      const n = Number(item.mxn_corriente || 0);
      return n.toLocaleString('es-MX', {
        style: 'currency',
        currency: item.moneda || 'MXN',
        maximumFractionDigits: 0
      });
    }

    function renderPage() {
      const totalPages = Math.max(1, Math.ceil(allRows.length / pageSize));
      if (currentPage > totalPages) currentPage = totalPages;
      if (currentPage < 1) currentPage = 1;

      const start = (currentPage - 1) * pageSize;
      const rows = allRows.slice(start, start + pageSize);

      tbodyEl.innerHTML = rows.map(item => {
        const location = `${item.colonia_nombre || 'N/D'}, ${item.ciudad_nombre || 'N/D'}, ${item.estado_nombre || 'N/D'}`;
        const detailUrl = `propiedad_detalle_local.php?propiedad_id=${encodeURIComponent(item.propiedad_id || '')}`;
        return `
          <tr>
            <td>${esc(item.clave || '')}</td>
            <td><span class="badge">${esc(opLabel(item.operacion))}</span></td>
            <td>${esc(item.tipo_nombre || 'N/D')}</td>
            <td>${esc(money(item))}</td>
            <td>${esc(location)}</td>
            <td>${esc(item.cuartos || 'N/D')}</td>
            <td>${esc(item.banos || 'N/D')}</td>
            <td>${esc(item.m2_terreno || 'N/D')}</td>
            <td><a class="link-btn" href="${detailUrl}">Ver ficha</a></td>
          </tr>
        `;
      }).join('');

      pageLabel.textContent = `Página ${currentPage} de ${totalPages}`;
      prevBtn.disabled = currentPage <= 1;
      nextBtn.disabled = currentPage >= totalPages;
      statusEl.textContent = `${allRows.length} propiedades (${currentFilter || 'todas'})`;
    }

    async function fetchRows(extra = '') {
      statusEl.textContent = 'Consultando endpoint...';
      tbodyEl.innerHTML = '';
      const url = `fetchmap_proxy.php?oficina_id=449&moneda=MXN${extra}`;
      const res = await fetch(url);
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const json = await res.json();
      allRows = json?.data?.prop_data || [];
      currentPage = 1;
      renderPage();
    }

    prevBtn.addEventListener('click', () => {
      currentPage--;
      renderPage();
    });
    nextBtn.addEventListener('click', () => {
      currentPage++;
      renderPage();
    });

    btnAll.addEventListener('click', async () => {
      setActive(btnAll);
      currentFilter = 'todas';
      try { await fetchRows(''); } catch (e) { statusEl.textContent = `Error: ${e.message}`; }
    });
    btnSale.addEventListener('click', async () => {
      setActive(btnSale);
      currentFilter = 'venta';
      try { await fetchRows('&operacion=1'); } catch (e) { statusEl.textContent = `Error: ${e.message}`; }
    });
    btnRent.addEventListener('click', async () => {
      setActive(btnRent);
      currentFilter = 'renta';
      try { await fetchRows('&operacion=2'); } catch (e) { statusEl.textContent = `Error: ${e.message}`; }
    });

    (async () => {
      try {
        currentFilter = 'todas';
        await fetchRows('');
      } catch (e) {
        statusEl.textContent = `Error al cargar: ${e.message}`;
      }
    })();
  </script>
</body>
</html>
