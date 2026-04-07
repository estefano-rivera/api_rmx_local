<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detalle de Propiedad</title>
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
      font-family: "Segoe UI", Tahoma, sans-serif;
      color: var(--text);
      background: var(--bg);
    }
    .container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 0 14px;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 10px;
    }
    .back {
      text-decoration: none;
      color: var(--accent);
      border: 1px solid var(--accent);
      border-radius: 8px;
      padding: 6px 10px;
      background: #fff;
    }
    h1 {
      margin: 0;
      color: var(--accent);
      font-size: 1.3rem;
    }
    .status {
      margin: 6px 0 10px;
      color: var(--muted);
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 12px;
    }
    .card {
      background: var(--card);
      border: 1px solid var(--line);
      border-radius: 12px;
      padding: 12px;
    }
    .card h2 {
      margin: 0 0 8px;
      font-size: 1rem;
      color: #12385a;
    }
    dl {
      margin: 0;
      display: grid;
      grid-template-columns: 150px 1fr;
      gap: 6px 10px;
    }
    dt {
      color: var(--muted);
      font-size: 0.86rem;
    }
    dd {
      margin: 0;
      font-size: 0.9rem;
      word-break: break-word;
    }
    .images {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 8px;
    }
    .images img {
      width: 100%;
      height: 120px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid var(--line);
      background: #fff;
    }
    .mono {
      font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
      font-size: 0.86rem;
      background: #f8fbff;
      border: 1px solid var(--line);
      border-radius: 8px;
      padding: 10px;
      overflow: auto;
      max-height: 360px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Ficha completa de propiedad</h1>
      <a class="back" href="propiedades_local.php">Volver al listado</a>
    </div>
    <p id="status" class="status">Cargando...</p>
    <div id="content"></div>
  </div>

  <script>
    const statusEl = document.getElementById('status');
    const contentEl = document.getElementById('content');
    const propId = new URLSearchParams(location.search).get('propiedad_id');

    function esc(v) {
      return String(v ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#39;');
    }

    function rowsFromObject(obj, preferredKeys = []) {
      if (!obj || typeof obj !== 'object') return '';
      const keys = preferredKeys.length ? preferredKeys : Object.keys(obj);
      return keys
        .filter(k => Object.prototype.hasOwnProperty.call(obj, k))
        .map(k => `<dt>${esc(k)}</dt><dd>${esc(obj[k])}</dd>`)
        .join('');
    }

    function imageList(propiedad) {
      const imgs = Array.isArray(propiedad?.imagenes) ? propiedad.imagenes : [];
      if (!imgs.length) return '<p>No hay imágenes.</p>';
      return `
        <div class="images">
          ${imgs.map(i => {
            const src = i?.path ? `https://cdn.remax.com.mx/${i.path}` : 'https://cdn.remax.com.mx/properties/default_rebrand.jpg';
            return `<img loading="lazy" src="${esc(src)}" alt="Imagen propiedad">`;
          }).join('')}
        </div>
      `;
    }

    async function loadDetail() {
      if (!propId) {
        statusEl.textContent = 'Falta parametro propiedad_id';
        return;
      }

      statusEl.textContent = `Consultando propiedad_id=${propId}...`;
      const res = await fetch(`fetchpropiedad_proxy.php?propiedad_id=${encodeURIComponent(propId)}`);
      if (!res.ok) throw new Error(`HTTP ${res.status}`);

      const data = await res.json();
      const propiedad = data?.data?.propiedad || {};
      const agente = data?.data?.agente || {};
      const oficina = data?.data?.oficina || {};

      const mainKeys = [
        'propiedad_id', 'clave', 'operacion', 'tipo_nombre', 'sector', 'moneda',
        'mxn_corriente', 'usd_corriente', 'estado_nombre', 'ciudad_nombre',
        'colonia_nombre', 'postal', 'calle', 'numero_exterior', 'numero_interior',
        'm2_terreno', 'm2_construccion', 'm2_bodega', 'cuartos', 'banos',
        'numero_estacionamientos', 'latitud', 'longitud', 'fecha_publica'
      ];

      const agentKeys = [
        'agente_id', 'nombre', 'apellido', 'email', 'telefono', 'usuario',
        'reunion_activar', 'reunion_virtual', 'certificaciones'
      ];

      const officeKeys = [
        'oficina_id', 'oficina_nombre', 'oficina_email', 'oficina_telefono',
        'website', 'oficina_slug', 'reunion_virtual'
      ];

      contentEl.innerHTML = `
        <div class="grid">
          <section class="card">
            <h2>Resumen propiedad</h2>
            <dl>${rowsFromObject(propiedad, mainKeys)}</dl>
          </section>

          <section class="card">
            <h2>Agente (incluye agente_id)</h2>
            <dl>${rowsFromObject(agente, agentKeys)}</dl>
          </section>

          <section class="card">
            <h2>Oficina</h2>
            <dl>${rowsFromObject(oficina, officeKeys)}</dl>
          </section>
        </div>

        <section class="card" style="margin-top:12px;">
          <h2>Imágenes</h2>
          ${imageList(propiedad)}
        </section>

        <section class="card" style="margin-top:12px;">
          <h2>JSON completo (propiedad)</h2>
          <pre class="mono">${esc(JSON.stringify(propiedad, null, 2))}</pre>
        </section>
      `;

      statusEl.textContent = `Clave: ${propiedad.clave || 'N/D'} | propiedad_id: ${propiedad.propiedad_id || propId} | agente_id: ${agente.agente_id || 'N/D'}`;
    }

    (async () => {
      try {
        await loadDetail();
      } catch (e) {
        statusEl.textContent = `Error: ${e.message}`;
      }
    })();
  </script>
</body>
</html>

