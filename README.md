🇩🇪 **Deutsch** | 🇬🇧 [English](README.en.md)

# NeuroNet 2.0

![NeuroNet: Netz trainieren und testen](TopIMG.jpg)

Ein einfaches neuronales Netz zum Ausprobieren: zwei Eingaben, zwei versteckte Neuronen, eine Ausgabe.
Es lernt **XOR, AND, Addition und Multiplikation** und zeigt dabei alle Gewichte und Zwischenwerte.

Online: https://masdrive.ch/neuronet/

Version 2.0 (Dezember 2026) ersetzt die frühere ASP.NET-WebForms-App (VB.NET). PHP liefert nur noch
die Seiten aus, **das Training läuft im Browser** (JavaScript, Web Worker) und belastet den Server nicht.

## Funktionen

- Vier Aufgaben, 1 bis 1'000'000 Trainingsepochen
- Gewichte und Fehlerkurve live während des Trainings, jederzeit abbrechbar
- Test mit eigenen Eingaben, mit Rechenweg für jedes Neuron
- Gewichte und Bias-Werte von Hand veränderbar
- Seite mit Erklärungen: XOR-Problem, Berechnungsschritte, Sigmoidfunktion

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
| `web.config` | Zugriffsschutz für IIS |

Keine Konfiguration, keine Daten, kein Login, keine fremden Bibliotheken.

## Betrieb

Jeder Webserver mit PHP 8 genügt. Für Wartungsarbeiten `_app_offline.htm` in `app_offline.htm` umbenennen.
Die Besucherstatistik (`tracker.js` in `includes/start.php`) gehört zu masdrive.ch; wer die App selbst
betreibt, entfernt diese Zeile.

## Lokal testen

Im Projektordner:

```
php -S localhost:8167
```
