/* Chat flotante con streaming. Se instala con una sola etiqueta:
   <script src="assets/chat.js" defer data-endpoint="api/asistente.php" data-media="assets/ayuda/" data-nombre="Asistente"></script>
   El asistente envía imágenes escribiendo [[media:archivo.webp]]; se buscan en data-media.
   Con data-endpoint vacío responde una simulación local (sin servidor). */
(function () {
  'use strict';

  var guion = document.currentScript;
  var endpoint = (guion && guion.dataset.endpoint) || '';
  var asistente = (guion && guion.dataset.asistente) || 'aulas';
  var nombre = (guion && guion.dataset.nombre) || 'Asistente';
  var carpetaMedia = (guion && guion.dataset.media) || '';
  // Instalado en una subcarpeta: los enlaces que empiezan por data-sitio se abren dentro de ella.
  var sitio = (guion && guion.dataset.sitio) || '';
  // Cada instalación del mismo dominio guarda su propia conversación.
  var ambito = new URL('.', location.href).pathname;

  var sesion = '';
  try { sesion = sessionStorage.getItem('chat-sesion' + ambito) || ''; } catch (e) {}
  if (!sesion) {
    sesion = 'web-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 10);
    try { sessionStorage.setItem('chat-sesion' + ambito, sesion); } catch (e) {}
  }

  var estilo = document.createElement('style');
  estilo.textContent =
    '#cw-boton{position:fixed;right:18px;bottom:18px;z-index:9999;border:0;border-radius:99px;padding:14px 20px;background:#2f5bd3;color:#fff;font:600 15px system-ui,sans-serif;cursor:pointer;box-shadow:0 8px 24px rgba(0,0,0,.2)}' +
    '#cw-panel{position:fixed;right:18px;bottom:80px;z-index:9999;width:min(370px,calc(100vw - 36px));height:min(520px,calc(100vh - 110px));display:none;flex-direction:column;background:#fff;color:#1f2430;border:1px solid #e3e1db;border-radius:16px;overflow:hidden;box-shadow:0 16px 48px rgba(0,0,0,.22);font:15px/1.45 system-ui,sans-serif}' +
    '#cw-panel.abierto{display:flex}' +
    '#cw-titulo{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:#2f5bd3;color:#fff;font-weight:600}' +
    '#cw-cerrar{background:none;border:0;color:#fff;font-size:22px;cursor:pointer}' +
    '#cw-mensajes{flex:1;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:8px}' +
    '.cw-msg{max-width:85%;padding:9px 12px;border-radius:12px;white-space:pre-wrap;overflow-wrap:anywhere}' +
    '.cw-bot{align-self:flex-start;background:#f1f0ec}' +
    '.cw-bot a{color:#2f5bd3;text-decoration:underline}' +
    '.cw-foto{display:block;width:100%;margin-top:8px;padding:0;border:1px solid #d8d5cd;border-radius:8px;background:#fff;cursor:zoom-in;overflow:hidden}' +
    '.cw-foto img{display:block;width:100%;height:auto}' +
    '#cw-visor{position:fixed;inset:0;z-index:10000;display:flex;align-items:center;justify-content:center;padding:16px;border:0;background:rgba(15,18,28,.85);cursor:zoom-out}' +
    '#cw-visor img{max-width:100%;max-height:100%;border-radius:8px}' +
    '.cw-yo{align-self:flex-end;background:#2f5bd3;color:#fff}' +
    '#cw-form{display:flex;gap:8px;padding:10px;border-top:1px solid #e3e1db}' +
    '#cw-texto{flex:1;min-width:0;padding:10px;border:1px solid #cfccc4;border-radius:9px;font:inherit;background:#fff;color:#1f2430}' +
    '#cw-enviar{border:0;border-radius:9px;padding:0 16px;background:#2f5bd3;color:#fff;font:inherit;cursor:pointer}' +
    '#cw-enviar:disabled{opacity:.5;cursor:default}';
  document.head.appendChild(estilo);

  function crear(etiqueta, atributos, texto) {
    var el = document.createElement(etiqueta);
    for (var a in atributos) el.setAttribute(a, atributos[a]);
    if (texto) el.textContent = texto;
    return el;
  }

  var boton = crear('button', { id: 'cw-boton', type: 'button' }, '💬 Ayuda');
  var panel = crear('div', { id: 'cw-panel', role: 'dialog', 'aria-label': nombre });
  var titulo = crear('div', { id: 'cw-titulo' });
  var cerrar = crear('button', { id: 'cw-cerrar', type: 'button', 'aria-label': 'Cerrar' }, '×');
  var mensajes = crear('div', { id: 'cw-mensajes', 'aria-live': 'polite' });
  var form = crear('form', { id: 'cw-form' });
  var texto = crear('input', { id: 'cw-texto', type: 'text', maxlength: '500', placeholder: 'Escribe tu pregunta…', autocomplete: 'off', 'aria-label': 'Tu pregunta' });
  var enviar = crear('button', { id: 'cw-enviar', type: 'submit' }, 'Enviar');

  titulo.append(crear('span', {}, nombre), cerrar);
  form.append(texto, enviar);
  panel.append(titulo, mensajes, form);
  document.body.append(panel, boton);

  function alFinal() { mensajes.scrollTop = mensajes.scrollHeight; }

  function burbuja(contenido, clase) {
    var el = crear('div', { 'class': 'cw-msg ' + clase }, contenido);
    mensajes.appendChild(el);
    alFinal();
    return el;
  }

  function ampliar(url, descripcion) {
    var visor = crear('button', { id: 'cw-visor', type: 'button', 'aria-label': 'Cerrar imagen' });
    visor.appendChild(crear('img', { src: url, alt: descripcion }));
    visor.addEventListener('click', function () { visor.remove(); });
    document.body.appendChild(visor);
    visor.focus();
  }

  /* Solo nombres de archivo simples dentro de la carpeta de imágenes: sin rutas externas. */
  function imagen(archivo) {
    if (!carpetaMedia || !/^[a-z0-9_-]+\.(webp|png|jpe?g)$/i.test(archivo)) return null;
    var url = carpetaMedia + archivo;
    var descripcion = 'Imagen de ayuda: ' + archivo.replace(/\.\w+$/, '').replace(/[-_]/g, ' ');
    var marco = crear('button', { type: 'button', 'class': 'cw-foto', title: 'Ampliar imagen' });
    var img = crear('img', { src: url, alt: descripcion });
    img.addEventListener('load', alFinal);
    img.addEventListener('error', function () { marco.replaceWith('(No se pudo cargar la imagen)'); });
    marco.appendChild(img);
    marco.addEventListener('click', function () { ampliar(url, descripcion); });
    return marco;
  }

  /* Escribe la respuesta: texto, enlaces http(s) e imágenes [[media:...]], sin usar innerHTML. */
  function escribir(destino, contenido) {
    var archivos = [];
    var limpio = contenido
      .replace(/\[\[\s*media\s*:\s*([^\]]*?)\s*\]\]/gi, function (_, archivo) { archivos.push(archivo); return ''; })
      .replace(/\[(\[[^\]]*\]?)?$/, '') // marcador que aún está llegando
      .trim();
    destino.textContent = '';
    limpio.split(/(https?:\/\/[^\s<>"']+)/).forEach(function (parte, i) {
      if (i % 2 === 0) { destino.append(parte); return; }
      var url = parte.replace(/[.,;:!?)\]]+$/, '');
      var cola = parte.slice(url.length);
      if (sitio && url.indexOf(sitio) === 0) url = new URL('./' + url.slice(sitio.length), location.href).href;
      var atributos = { href: url };
      // Los enlaces del propio sitio abren en la misma pestaña; el chat conserva la conversación.
      var propio = url.indexOf(location.origin + '/') === 0;
      if (propio) atributos.title = url;
      else { atributos.target = '_blank'; atributos.rel = 'noopener noreferrer'; }
      destino.append(crear('a', atributos, propio ? 'Abrir apartado →' : url), cola);
    });
    archivos.forEach(function (archivo) {
      var foto = imagen(archivo);
      if (foto) destino.append(foto);
    });
  }

  /* La conversación se conserva al cambiar de página (solo en esta pestaña). */
  var historial = [];
  try { historial = JSON.parse(sessionStorage.getItem('chat-historial' + ambito) || '[]'); } catch (e) {}
  if (!Array.isArray(historial)) historial = [];

  function recordar(mio, contenido) {
    historial.push({ mio: mio, texto: contenido });
    historial = historial.slice(-30);
    try { sessionStorage.setItem('chat-historial' + ambito, JSON.stringify(historial)); } catch (e) {}
  }

  function abrir(abierto) {
    panel.classList.toggle('abierto', abierto);
    try { sessionStorage.setItem('chat-abierto' + ambito, abierto ? '1' : ''); } catch (e) {}
    if (abierto) alFinal();
  }

  burbuja((guion && guion.dataset.saludo) || '¡Hola! 👋 ¿En qué te puedo ayudar?', 'cw-bot');
  historial.forEach(function (m) {
    if (!m || typeof m.texto !== 'string') return;
    if (m.mio) burbuja(m.texto, 'cw-yo');
    else escribir(burbuja('', 'cw-bot'), m.texto);
  });
  try { if (sessionStorage.getItem('chat-abierto' + ambito)) abrir(true); } catch (e) {}

  boton.addEventListener('click', function () {
    abrir(!panel.classList.contains('abierto'));
    if (panel.classList.contains('abierto')) texto.focus();
  });
  cerrar.addEventListener('click', function () { abrir(false); });

  /* Separa los objetos JSON completos que van llegando. N8N los envía uno tras otro:
     {"type":"begin"}{"type":"item","content":"Ho"}…  Lo incompleto queda en "resto". */
  function separar(buffer) {
    var objetos = [], nivel = 0, enTexto = false, escape = false, inicio = -1, fin = 0;
    for (var i = 0; i < buffer.length; i++) {
      var c = buffer[i];
      if (enTexto) {
        if (escape) escape = false;
        else if (c === '\\') escape = true;
        else if (c === '"') enTexto = false;
      } else if (c === '"' && nivel > 0) {
        enTexto = true;
      } else if (c === '{') {
        if (nivel === 0) inicio = i;
        nivel++;
      } else if (c === '}' && nivel > 0) {
        nivel--;
        if (nivel === 0) {
          try { objetos.push(JSON.parse(buffer.slice(inicio, i + 1))); } catch (e) {}
          fin = i + 1;
        }
      }
    }
    return { objetos: objetos, resto: buffer.slice(nivel > 0 ? inicio : fin) };
  }

  /* Texto visible de cada objeto: streaming de N8N o respuesta normal (JSON completo). */
  function contenidoDe(o) {
    if (o.type === 'item' || o.type === 'error') return typeof o.content === 'string' ? o.content : '';
    if (o.type) return '';
    // "message" no cuenta: N8N lo usa para avisar que rechazó la petición.
    var v = o.reply || o.output || o.text;
    return typeof v === 'string' ? v : '';
  }

  async function responder(pregunta, destino) {
    var total = '';
    function pintar(parte) {
      if (!parte) return;
      total += parte;
      escribir(destino, total);
      alFinal();
    }

    if (!endpoint) {
      var demo = 'Simulación sin servidor: para ver tus calificaciones entra a Notas; tus lecciones están en Clases.'.split(' ');
      for (var i = 0; i < demo.length; i++) {
        await new Promise(function (r) { setTimeout(r, 90); });
        pintar(demo[i] + ' ');
      }
      return total;
    }

    var res = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ assistant: asistente, message: pregunta, sessionId: sesion })
    });
    if (!res.body) throw new Error('sin respuesta');

    var lector = res.body.getReader();
    var decodificador = new TextDecoder();
    var buffer = '', crudo = '';
    for (;;) {
      var paso = await lector.read();
      var trozo = paso.done ? decodificador.decode() : decodificador.decode(paso.value, { stream: true });
      crudo += trozo;
      var r = separar(buffer + trozo);
      buffer = r.resto;
      r.objetos.forEach(function (o) { pintar(contenidoDe(o)); });
      if (paso.done) break;
    }
    // Respuesta de texto plano (sin JSON).
    if (!total && res.ok && !/^\s*[\[{]/.test(crudo)) pintar(crudo.trim());
    if (!total) throw new Error('respuesta vacía');
    return total;
  }

  form.addEventListener('submit', async function (ev) {
    ev.preventDefault();
    var pregunta = texto.value.trim();
    if (!pregunta || enviar.disabled) return;
    texto.value = '';
    enviar.disabled = true;
    burbuja(pregunta, 'cw-yo');
    var destino = burbuja('Escribiendo…', 'cw-bot');
    recordar(true, pregunta);
    try {
      recordar(false, await responder(pregunta, destino));
    } catch (e) {
      if (destino.textContent === 'Escribiendo…') destino.textContent = 'No pude responder. Intenta de nuevo.';
    } finally {
      enviar.disabled = false;
      texto.focus();
    }
  });
})();
