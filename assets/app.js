/* NeuroNet - Bedienung, Netzgrafik und Fehlerkurve. Gerechnet wird in netz.js. */
(function () {
  'use strict';

  const skript = document.currentScript;
  const workerUrl = skript.dataset.worker;
  const netzUrl = new URL(skript.dataset.netz, document.baseURI).href;

  const $ = id => document.getElementById(id);
  const GEWICHTE = ['ga1', 'ga2', 'gb1', 'gb2', 'b1', 'b2', 'g1a', 'g2a', 'ba'];
  const MAX_EPOCHEN = 1000000;
  const TAKT_MS = 16; // ein Zwischenstand pro Takt, damit man das Lernen sieht

  let netz = null;      // trainiertes Netz
  let worker = null;
  let takt = null;
  let verlauf = [];     // [{ epoche, fehler }]

  const ganz = z => z.toLocaleString('de-CH');
  const kurz = z => z.toFixed(2);

  function zahl(text) {
    const t = text.trim().replace(',', '.');
    return /^[+-]?(\d+\.?\d*|\.\d+)(e[+-]?\d+)?$/i.test(t) ? Number(t) : NaN;
  }

  function melde(id, text, art = '') {
    $(id).textContent = text;
    $(id).dataset.art = art;
  }

  const aufgabe = () => document.querySelector('input[name=aufgabe]:checked').value;

  /* ---------- Netzgrafik ---------- */

  function zeigeGewichte(n) {
    for (const id of GEWICHTE) {
      const linie = $('l-' + id);
      $('w-' + id).textContent = n ? kurz(n[id]) : '–';
      linie.classList.toggle('pos', !!n && n[id] >= 0);
      linie.classList.toggle('neg', !!n && n[id] < 0);
      linie.style.strokeWidth = n ? Math.min(2 + Math.abs(n[id]) * 0.8, 12) : '';
    }
  }

  function fuelleGewichtsfelder(n) {
    for (const id of GEWICHTE) {
      $('g-' + id).value = n ? n[id] : '';
      $('g-' + id).removeAttribute('aria-invalid');
    }
  }

  function leereErgebnis() {
    for (const id of ['a', 'b', 'n1', 'n2', 'aus']) $('w-' + id).textContent = '–';
    $('rechnung').hidden = true;
  }

  /* ---------- Training ---------- */

  function sperre(amTrainieren) {
    $('trainFelder').disabled = amTrainieren;
    $('testFelder').disabled = amTrainieren || !netz;
    $('gewichte').disabled = amTrainieren || !netz;
    $('trainKnopf').textContent = amTrainieren ? 'Abbrechen' : (netz ? 'Neu trainieren' : 'Netz trainieren');
  }

  function verwerfeNetz() {
    netz = null;
    verlauf = [];
    zeigeGewichte(null);
    fuelleGewichtsfelder(null);
    leereErgebnis();
    zeichneKurve(0);
    melde('testMeldung', 'Zuerst das Netz trainieren.');
  }

  function stoppeTraining() {
    clearInterval(takt);
    if (worker) worker.terminate();
    takt = worker = null;
  }

  function starteTraining() {
    const epochen = Number($('epochen').value.replace(/['’\s]/g, ''));
    if (!Number.isInteger(epochen) || epochen < 1 || epochen > MAX_EPOCHEN) {
      melde('trainMeldung', `Bitte eine ganze Zahl zwischen 1 und ${ganz(MAX_EPOCHEN)} eingeben.`, 'fehler');
      return;
    }
    verwerfeNetz();

    const warteschlange = [];
    worker = new Worker(workerUrl);
    worker.onmessage = e => warteschlange.push(e.data);
    worker.onerror = () => {
      stoppeTraining();
      verwerfeNetz();
      sperre(false);
      melde('trainMeldung', 'Das Training konnte nicht gestartet werden. Bitte die Seite neu laden.', 'fehler');
    };
    worker.postMessage({ skript: netzUrl, aufgabe: aufgabe(), epochen });
    sperre(true);

    const ohneAnimation = matchMedia('(prefers-reduced-motion: reduce)').matches;
    takt = setInterval(() => {
      let stand = null;
      while (warteschlange.length) {
        stand = warteschlange.shift();
        verlauf.push({ epoche: stand.epoche, fehler: stand.fehler });
        if (!ohneAnimation) break;
      }
      if (!stand) return;
      zeigeGewichte(stand.netz);
      zeichneKurve(epochen);
      melde('trainMeldung', `Epoche ${ganz(stand.epoche)} von ${ganz(epochen)}, Fehler ${stand.fehler.toFixed(3)}`);
      if (stand.fertig) beendeTraining(stand);
    }, TAKT_MS);
  }

  function beendeTraining(stand) {
    stoppeTraining();
    netz = stand.netz;
    fuelleGewichtsfelder(netz);
    fuelleTabelle();
    sperre(false);
    melde('testMeldung', hinweisEingaben());

    const text = `Trainiert mit ${ganz(stand.epoche)} Epochen. Fehler nach dem Training: ${stand.fehler.toFixed(4)}`;
    const art = aufgabe();
    const falsch = (art === 'xor' || art === 'and')
      && Netz.beispiele(art).some(([a, b, soll]) => Math.round(Netz.berechne(netz, a, b).aus) !== soll);
    if (falsch) melde('trainMeldung', text + '. Das Netz löst die Aufgabe noch nicht: mehr Epochen wählen oder neu trainieren.', 'warnung');
    else melde('trainMeldung', text, 'gut');
  }

  $('trainForm').addEventListener('submit', e => {
    e.preventDefault();
    if (worker) {
      stoppeTraining();
      verwerfeNetz();
      sperre(false);
      melde('trainMeldung', 'Training abgebrochen.');
    } else {
      starteTraining();
    }
  });

  document.querySelectorAll('input[name=aufgabe]').forEach(r => r.addEventListener('change', () => {
    verwerfeNetz();
    sperre(false);
    melde('trainMeldung', 'Neue Aufgabe gewählt: Das Netz muss neu trainiert werden.');
  }));

  /* ---------- Test ---------- */

  function hinweisEingaben() {
    switch (aufgabe()) {
      case 'add': return 'Eingaben zwischen 0 und 0.5.';
      case 'mul': return 'Eingaben zwischen 0 und 1.';
      default: return 'Eingaben 0 oder 1.';
    }
  }

  function pruefeEingaben(a, b) {
    if (Number.isNaN(a) || Number.isNaN(b)) return 'Ungültige Eingabe: Bitte Zahlen eingeben.';
    const ausserhalb = max => [a, b].some(x => x < 0 || x > max);
    switch (aufgabe()) {
      case 'add': return ausserhalb(0.5) ? 'Bei der Addition sind nur Eingaben zwischen 0 und 0.5 erlaubt.' : '';
      case 'mul': return ausserhalb(1) ? 'Bei der Multiplikation sind nur Eingaben zwischen 0 und 1 erlaubt.' : '';
      default: return [a, b].some(x => x !== 0 && x !== 1) ? 'Bei XOR und AND sind nur die Eingaben 0 oder 1 erlaubt.' : '';
    }
  }

  function erwartet(a, b) {
    switch (aufgabe()) {
      case 'xor': return a !== b ? 1 : 0;
      case 'and': return a && b ? 1 : 0;
      case 'add': return a + b;
      default: return a * b;
    }
  }

  function rechenzeile(name, teile, biasWert, ergebnis) {
    const summe = teile.map(([g, w]) => `${kurz(g)} · ${kurz(w)}`).join(' + ');
    return `${name} = σ ( ${summe} + ${kurz(biasWert)} ) = ${kurz(ergebnis)}`.replace(/\+ -/g, '− ');
  }

  function teste() {
    const a = zahl($('eingabeA').value);
    const b = zahl($('eingabeB').value);
    const fehler = pruefeEingaben(a, b);
    leereErgebnis();
    if (fehler) {
      melde('testMeldung', fehler, 'fehler');
      return;
    }

    const r = Netz.berechne(netz, a, b);
    const werte = { a, b, n1: r.n1, n2: r.n2, aus: r.aus };
    for (const id in werte) $('w-' + id).textContent = kurz(werte[id]);

    $('rechnung').replaceChildren(...[
      rechenzeile('Neuron 1', [[netz.ga1, a], [netz.gb1, b]], netz.b1, r.n1),
      rechenzeile('Neuron 2', [[netz.ga2, a], [netz.gb2, b]], netz.b2, r.n2),
      rechenzeile('Ausgabe', [[netz.g1a, r.n1], [netz.g2a, r.n2]], netz.ba, r.aus),
    ].map(text => Object.assign(document.createElement('div'), { textContent: text })));
    $('rechnung').hidden = false;

    melde('testMeldung', `Ausgabe: ${kurz(r.aus)} (erwartet: ${kurz(erwartet(a, b))})`, 'ergebnis');
  }

  $('testForm').addEventListener('submit', e => {
    e.preventDefault();
    teste();
  });

  for (const id of GEWICHTE) {
    $('g-' + id).addEventListener('change', e => {
      const wert = zahl(e.target.value);
      e.target.toggleAttribute('aria-invalid', Number.isNaN(wert));
      if (Number.isNaN(wert)) return;
      netz[id] = wert;
      zeigeGewichte(netz);
      leereErgebnis();
      melde('testMeldung', 'Gewicht geändert: Ausgabe neu berechnen.');
    });
  }

  /* ---------- Fehlerkurve ---------- */

  const B = 1000, H = 260, RAND = { l: 74, r: 18, o: 18, u: 44 };
  let kurveX = null, kurveY = null;

  function svgTeil(name, attribute, text) {
    const el = document.createElementNS('http://www.w3.org/2000/svg', name);
    for (const k in attribute) el.setAttribute(k, attribute[k]);
    if (text !== undefined) el.textContent = text;
    return el;
  }

  /** Beschriftung einer Zehnerpotenz: 1'000, 10, 1, 0.1, 0.01 … */
  const potenzText = k => k >= 0 ? ganz(10 ** k) : (10 ** k).toFixed(-k);

  function zeichneKurve(bis) {
    const box = $('kurve');
    if (!verlauf.length) {
      box.replaceChildren(Object.assign(document.createElement('p'),
        { className: 'leer', textContent: 'Die Kurve erscheint, sobald das Netz trainiert wird.' }));
      $('kurveTabelle').tBodies[0].replaceChildren();
      return;
    }
    // Logarithmische y-Achse: Jede Zehnerpotenz bekommt gleich viel Platz. So bleibt auch die
    // langsame Verbesserung nach dem steilen Abfall am Anfang sichtbar.
    const log = f => Math.log10(Math.max(f, 1e-9));
    const fehlerwerte = verlauf.map(p => p.fehler);
    const oben = Math.ceil(log(Math.max(...fehlerwerte)));
    const unten = Math.min(Math.floor(log(Math.min(...fehlerwerte))), oben - 1);
    kurveX = epoche => RAND.l + (B - RAND.l - RAND.r) * epoche / bis;
    kurveY = fehler => RAND.o + (H - RAND.o - RAND.u) * (oben - log(fehler)) / (oben - unten);

    const svg = svgTeil('svg', { viewBox: `0 0 ${B} ${H}`, role: 'img', 'aria-label': 'Fehler nach Epoche' });
    const schritt = Math.ceil((oben - unten) / 6); // höchstens etwa sechs Rasterlinien
    for (let k = oben; k >= unten; k -= schritt) {
      const y = kurveY(10 ** k);
      svg.append(svgTeil('line', { class: 'raster', x1: RAND.l, x2: B - RAND.r, y1: y, y2: y }));
      svg.append(svgTeil('text', { class: 'achse', x: RAND.l - 10, y, 'text-anchor': 'end', 'dominant-baseline': 'central' }, potenzText(k)));
    }
    svg.append(svgTeil('text', { class: 'achse', x: RAND.l, y: H - 8 }, '0'));
    svg.append(svgTeil('text', { class: 'achse', x: (RAND.l + B - RAND.r) / 2, y: H - 8, 'text-anchor': 'middle' }, 'Epochen'));
    svg.append(svgTeil('text', { class: 'achse', x: B - RAND.r, y: H - 8, 'text-anchor': 'end' }, ganz(bis)));
    svg.append(svgTeil('polyline', { class: 'linie', points: verlauf.map(p => `${kurveX(p.epoche)},${kurveY(p.fehler)}`).join(' ') }));
    svg.append(svgTeil('line', { class: 'faden', y1: RAND.o, y2: H - RAND.u, visibility: 'hidden' }));
    svg.append(svgTeil('circle', { class: 'marke', r: 6, visibility: 'hidden' }));

    box.replaceChildren(svg, Object.assign(document.createElement('div'), { className: 'tipp', hidden: true }));
  }

  function fuelleTabelle() {
    const jeder = Math.ceil(verlauf.length / 20);
    const zeilen = verlauf.filter((p, i) => i % jeder === 0 || i === verlauf.length - 1);
    $('kurveTabelle').tBodies[0].replaceChildren(...zeilen.map(p => {
      const tr = document.createElement('tr');
      tr.insertCell().textContent = ganz(p.epoche);
      tr.insertCell().textContent = p.fehler.toFixed(4);
      return tr;
    }));
  }

  $('kurve').addEventListener('pointermove', e => {
    const svg = $('kurve').querySelector('svg');
    if (!svg) return;
    const r = svg.getBoundingClientRect();
    const x = (e.clientX - r.left) / r.width * B;
    const p = verlauf.reduce((best, q) => Math.abs(kurveX(q.epoche) - x) < Math.abs(kurveX(best.epoche) - x) ? q : best);
    const px = kurveX(p.epoche);
    const faden = svg.querySelector('.faden'), marke = svg.querySelector('.marke'), tipp = $('kurve').querySelector('.tipp');
    faden.setAttribute('x1', px);
    faden.setAttribute('x2', px);
    marke.setAttribute('cx', px);
    marke.setAttribute('cy', kurveY(p.fehler));
    faden.setAttribute('visibility', 'visible');
    marke.setAttribute('visibility', 'visible');
    tipp.textContent = `Epoche ${ganz(p.epoche)}: ${p.fehler.toFixed(4)}`;
    tipp.hidden = false;
    const links = px / B * r.width - tipp.offsetWidth / 2;
    tipp.style.left = Math.min(Math.max(links, 0), r.width - tipp.offsetWidth) + 'px';
  });
  $('kurve').addEventListener('pointerleave', () => {
    $('kurve').querySelectorAll('.faden, .marke').forEach(el => el.setAttribute('visibility', 'hidden'));
    const tipp = $('kurve').querySelector('.tipp');
    if (tipp) tipp.hidden = true;
  });

  // Nach dem Neuladen stellt der Browser evtl. Feldinhalte wieder her, das Netz aber nicht.
  fuelleGewichtsfelder(null);
  sperre(false);
})();
