🇩🇪 **Deutsch** | 🇬🇧 [English](README.en.md)

# NeuroNet 2.1

![NeuroNet: Netz trainieren und testen](TopIMG.jpg)

**KI von ganz unten verstehen.** NeuroNet ist ein neuronales Netz, das klein genug ist, um es ganz zu
überblicken: zwei Eingaben, zwei versteckte Neuronen, eine Ausgabe, zusammen neun Zahlen (Gewichte und
Bias-Werte). Es lernt **XOR, AND, Addition und Multiplikation**. Man sieht zu, wie sich die Zahlen beim
Training einpendeln, und kann jeden Rechenschritt nachvollziehen.

Niemand programmiert dabei die Lösung: Dasselbe Netz lernt alle vier Aufgaben, allein aus Beispielen.
Auch grosse KI-Modelle bestehen im Kern aus Gewichten, die beim Training schrittweise angepasst werden,
nur sind es dort Milliarden.

**Zum Nachlesen im Code:** Das ganze Netz steht in [`assets/netz.js`](assets/netz.js), rund 80 Zeilen
JavaScript ohne Bibliotheken. `berechne()` rechnet vorwärts, `trainiereEpoche()` ist das Lernen.
Die App zeigt beide Funktionen auch selbst an (Seite «Links und Erklärungen», Abschnitt «Der Code»).

Online: https://masdrive.ch/neuronet/

Wie es weitergeht: [NeuroNet2](https://masdrive.ch/neuronet2/) lernt die vier Grundrechenarten mit den Zahlen
1 bis 100, mit einer oder zwei versteckten Schichten.

Version 2.0 (Dezember 2026) ersetzt die frühere ASP.NET-WebForms-App (VB.NET). PHP liefert nur noch
die Seiten aus, **das Training läuft im Browser** (JavaScript, Web Worker) und belastet den Server nicht.

## Funktionen

- Vier Aufgaben, 1 bis 1'000'000 Trainingsepochen
- Gewichte und Fehlerkurve (logarithmische Skala) live während des Trainings, jederzeit abbrechbar
- Test mit eigenen Eingaben, mit Rechenweg für jedes Neuron
- Gewichte und Bias-Werte von Hand veränderbar
- Seite mit Erklärungen: XOR-Problem, Berechnungsschritte, Sigmoidfunktion und der Code des Netzes,
  direkt aus `netz.js` gelesen

## Lernverfahren

Backpropagation nach jedem Beispiel, Lernrate 0.1, Sigmoid in beiden Schichten. Gewichte und
Bias-Werte beginnen mit Zufallszahlen zwischen 0 und 1. Für Addition und Multiplikation werden je
100 Beispiele mit Zufallszahlen erzeugt.

Bei XOR bleibt das Training manchmal in einem lokalen Minimum stecken. Die App meldet das; ein neuer
Anlauf hilft.

## Dateien

| Datei | Inhalt |
|---|---|
| `index.php` | Die Seite |
| `erklaerungen.php` | Links und Erklärungen |
| `includes/start.php` | Wartungsmodus, Seitenkopf und Seitenfuss |
| `assets/netz.js` | Das neuronale Netz: rechnen und trainieren |
| `assets/training.js` | Training im Hintergrund (Web Worker) |
| `assets/app.js` | Bedienung, Netzgrafik und Fehlerkurve |
| `assets/app.css` | Gestaltung |
| `assets/icons/`, `manifest.webmanifest` | Icon für den Startbildschirm (iPhone/Android) |
| `web.config` | Zugriffsschutz für IIS |

Keine Konfiguration, keine Daten, kein Login, keine fremden Bibliotheken.

## Betrieb

Jeder Webserver mit PHP 8 genügt. Für Wartungsarbeiten `_app_offline.htm` in `app_offline.htm` umbenennen.
Die Besucherstatistik (`tracker.js` in `includes/start.php`) gehört zu masdrive.ch; wer die App selbst
betreibt, entfernt diese Zeile.

## Lizenz

[MIT](LICENSE)

## Lokal testen

Im Projektordner:

```
php -S localhost:8167
```
