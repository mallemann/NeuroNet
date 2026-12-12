/*
 * NeuroNet - das neuronale Netz: 2 Eingaben, 2 versteckte Neuronen, 1 Ausgabe, Sigmoid.
 * Rechnet ohne Zugriff auf die Seite und wird darum von app.js und vom Worker (training.js) benutzt.
 * Lernverfahren: Backpropagation nach jedem Beispiel, Lernrate 0.1.
 */
(function (global) {
  'use strict';

  const LERNRATE = 0.1;
  const ANZAHL_BEISPIELE = 100; // Addition und Multiplikation

  const sigmoid = x => 1 / (1 + Math.exp(-x));

  /** Trainingsdaten als Liste von [Eingabe A, Eingabe B, erwartete Ausgabe]. */
  function beispiele(aufgabe) {
    switch (aufgabe) {
      case 'xor': return [[0, 0, 0], [0, 1, 1], [1, 0, 1], [1, 1, 0]];
      case 'and': return [[0, 0, 0], [0, 1, 0], [1, 0, 0], [1, 1, 1]];
      case 'add': return zufallsbeispiele(0.5, (a, b) => a + b);
      case 'mul': return zufallsbeispiele(1, (a, b) => a * b);
      default: throw new Error('Unbekannte Aufgabe: ' + aufgabe);
    }
  }

  function zufallsbeispiele(max, ziel) {
    return Array.from({ length: ANZAHL_BEISPIELE }, () => {
      const a = Math.random() * max;
      const b = Math.random() * max;
      return [a, b, ziel(a, b)];
    });
  }

  /** Neues Netz mit zufälligen Gewichten und Bias-Werten zwischen 0 und 1. */
  function neuesNetz() {
    const netz = {};
    for (const name of ['ga1', 'ga2', 'gb1', 'gb2', 'b1', 'b2', 'g1a', 'g2a', 'ba']) netz[name] = Math.random();
    return netz;
  }

  /** Vorwärts rechnen: Werte der beiden versteckten Neuronen und der Ausgabe. */
  function berechne(n, a, b) {
    const n1 = sigmoid(n.ga1 * a + n.gb1 * b + n.b1);
    const n2 = sigmoid(n.ga2 * a + n.gb2 * b + n.b2);
    return { n1, n2, aus: sigmoid(n.g1a * n1 + n.g2a * n2 + n.ba) };
  }

  /** Eine Epoche trainieren (ändert das Netz). Rückgabe: Summe der Abweichungen über alle Beispiele. */
  function trainiereEpoche(n, daten) {
    let fehler = 0;
    for (let i = 0; i < daten.length; i++) {
      const a = daten[i][0];
      const b = daten[i][1];

      // Vorwärts rechnen, genau wie in berechne()
      const n1 = sigmoid(n.ga1 * a + n.gb1 * b + n.b1);
      const n2 = sigmoid(n.ga2 * a + n.gb2 * b + n.b2);
      const aus = sigmoid(n.g1a * n1 + n.g2a * n2 + n.ba);


      // Wie weit liegt die Ausgabe neben dem erwarteten Wert?
      const abweichung = daten[i][2] - aus;
      fehler += Math.abs(abweichung);

      // Fehler von der Ausgabe zu den versteckten Neuronen zurückführen
      const dAus = abweichung * aus * (1 - aus);
      const d1 = dAus * n.g1a * n1 * (1 - n1);
      const d2 = dAus * n.g2a * n2 * (1 - n2);

      // Jedes Gewicht ein kleines Stück in die Richtung verschieben, die den Fehler verkleinert
      n.g1a += LERNRATE * dAus * n1;
      n.g2a += LERNRATE * dAus * n2;
      n.ba += LERNRATE * dAus;

      n.ga1 += LERNRATE * d1 * a;
      n.gb1 += LERNRATE * d1 * b;
      n.b1 += LERNRATE * d1;
      n.ga2 += LERNRATE * d2 * a;
      n.gb2 += LERNRATE * d2 * b;
      n.b2 += LERNRATE * d2;
    }
    return fehler;
  }

  global.Netz = { beispiele, neuesNetz, berechne, trainiereEpoche };
})(typeof self !== 'undefined' ? self : globalThis);
