/*
 * NeuroNet - Training im Hintergrund (Web Worker), damit die Seite bedienbar bleibt.
 * Erhält { skript, aufgabe, epochen } und meldet höchstens 151 Zwischenstände.
 */
'use strict';

self.onmessage = e => {
  const { skript, aufgabe, epochen } = e.data;
  importScripts(skript);

  const daten = Netz.beispiele(aufgabe);
  const netz = Netz.neuesNetz();
  const schritt = Math.ceil(epochen / 150);

  for (let epoche = 1; epoche <= epochen; epoche++) {
    const fehler = Netz.trainiereEpoche(netz, daten);
    if (epoche === 1 || epoche % schritt === 0 || epoche === epochen) {
      self.postMessage({ epoche, fehler, netz, fertig: epoche === epochen });
    }
  }
};
