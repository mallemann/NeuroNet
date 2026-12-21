<?php
require __DIR__ . '/includes/start.php';

$aufgaben = ['xor' => 'XOR', 'and' => 'AND', 'add' => 'Addition', 'mul' => 'Multiplikation'];

// Grafik: id => [x, y, Beschriftung, Art]
$neuronen = [
    'a'   => [95, 170, 'Eingabe A', 'eingabe'],
    'b'   => [95, 410, 'Eingabe B', 'eingabe'],
    'n1'  => [500, 170, 'Neuron 1', 'versteckt'],
    'n2'  => [500, 410, 'Neuron 2', 'versteckt'],
    'aus' => [895, 290, 'Ausgabe', 'ausgabe'],
];
// Verbindung: Gewicht => [von, nach, Lage des Werts auf der Linie (0..1)]
$verbindungen = [
    'ga1' => ['a', 'n1', 0.5],
    'ga2' => ['a', 'n2', 0.36],
    'gb1' => ['b', 'n1', 0.36],
    'gb2' => ['b', 'n2', 0.5],
    'g1a' => ['n1', 'aus', 0.5],
    'g2a' => ['n2', 'aus', 0.5],
];
// Bias => [Neuron, Lage oben (-1) oder unten (1)]
$bias = ['b1' => ['n1', -1], 'b2' => ['n2', 1], 'ba' => ['aus', -1]];

$gewichte = [
    'ga1' => 'Eingabe A → Neuron 1', 'gb1' => 'Eingabe B → Neuron 1', 'b1' => 'Bias Neuron 1',
    'ga2' => 'Eingabe A → Neuron 2', 'gb2' => 'Eingabe B → Neuron 2', 'b2' => 'Bias Neuron 2',
    'g1a' => 'Neuron 1 → Ausgabe', 'g2a' => 'Neuron 2 → Ausgabe', 'ba' => 'Bias Ausgabe',
];

$tabellen = [
    'XOR' => ['', [[0, 0, 0], [0, 1, 1], [1, 0, 1], [1, 1, 0]]],
    'AND' => ['', [[0, 0, 0], [0, 1, 0], [1, 0, 0], [1, 1, 1]]],
    'Addition' => ['100 Beispiele mit Zufallszahlen z zwischen 0 und 0.5', [['z₁', 'z₂', 'z₁ + z₂']]],
    'Multiplikation' => ['100 Beispiele mit Zufallszahlen z zwischen 0 und 1', [['z₁', 'z₂', 'z₁ · z₂']]],
];

kopf('NeuroNet · Neuronales Netz im Browser trainieren',
    'KI von ganz unten verstehen: Trainiere ein kleines neuronales Netz im Browser mit XOR, AND, Addition oder Multiplikation und rechne jeden Schritt nach.', '', true);
?>
  <header class="kopf">
    <div>
      <h1><span class="akzent">◈</span> NeuroNet</h1>
      <div class="sub">Ein einfaches neuronales Netz, das XOR, AND, Addition und Multiplikation lernen kann</div>
    </div>
    <div class="knoepfe">
      <a class="knopf zweit" href="erklaerungen.php">Links und Erklärungen</a>
      <a class="knopf zweit" href="erklaerungen.php#code">Code ansehen</a>
      <a class="knopf zweit" href="https://masdrive.ch/neuronet2/" target="_blank" rel="noopener">Weiter zu NeuroNet2 ↗</a>
    </div>
  </header>

  <details class="panel">
    <summary>Was passiert hier?</summary>
    <div class="text weit">
      <div class="duo">
      <p>Ein neuronales Netz ist ein Modell des maschinellen Lernens. Es ist dem Gehirn nachempfunden, in dem biologische Neuronen zusammenwirken, um Muster zu erkennen, Optionen abzuwägen und Schlüsse zu ziehen.</p>
      <p>Dieses Netz gehört zu den einfachsten, die denkbar sind: zwei Eingabeneuronen (links), eine versteckte Schicht mit zwei Neuronen (Mitte) und ein Ausgabeneuron (rechts). Mit mehr Neuronen und Schichten lassen sich viel komplexere Aufgaben lernen.</p>
      <p>Der Wert eines Neurons berechnet sich aus den Werten der vorausgehenden Neuronen: <b>Sigmoid (Wert 1 · Gewicht 1 + Wert 2 · Gewicht 2 + Bias)</b>. Die Sigmoidfunktion wandelt jede Zahl in einen Wert zwischen 0 und 1 um.</p>
      <p>Das Training sucht Gewichte und Bias-Werte, die zu möglichst genauen Resultaten führen. Niemand programmiert dabei die Lösung: Dasselbe Netz lernt alle vier Aufgaben, allein aus Beispielen. Auch grosse KI-Modelle bestehen im Kern aus Gewichten, die beim Training schrittweise angepasst werden, nur sind es dort Milliarden.</p>
      </div>
      <p class="vor">Nur die Trainingsdaten sind je Aufgabe verschieden:</p>
      <div class="aufgaben">
        <?php foreach ($tabellen as $titel => [$info, $zeilen]): ?>
          <div>
            <h3><?= h($titel) ?></h3>
            <table>
              <thead><tr><th>A</th><th>B</th><th>Erwartet</th></tr></thead>
              <tbody><?php foreach ($zeilen as $z): ?><tr><?php foreach ($z as $wert): ?><td><?= h((string)$wert) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
            </table>
            <?php if ($info !== ''): ?><p><?= h($info) ?></p><?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="duo">
      <p><b>So probierst du es aus:</b> Trainiere das Netz zuerst mit wenig Epochen, zum Beispiel 10'000, und teste die Ausgabe. Trainiere dann mit 100'000 Epochen und vergleiche: Die Ausgabe wird genauer.</p>
      <p>Jedes Training beginnt mit neuen Zufallswerten. Bei XOR bleibt das Netz deshalb manchmal in einer Sackgasse stecken, aus der auch mehr Epochen nicht herausführen. Dann hilft nur ein neuer Anlauf.</p>
      </div>
    </div>
  </details>

  <div class="spalten">
    <section class="panel">
      <h2>Netz trainieren</h2>
      <form id="trainForm" novalidate>
        <fieldset id="trainFelder">
          <div class="segs" role="radiogroup" aria-label="Aufgabe">
            <?php foreach ($aufgaben as $id => $name): ?>
              <label class="seg"><input type="radio" name="aufgabe" value="<?= $id ?>"<?= $id === 'add' ? ' checked' : '' ?>><span><?= h($name) ?></span></label>
            <?php endforeach; ?>
          </div>
          <label class="feld">Epochen <input type="text" inputmode="numeric" id="epochen" value="10000" autocomplete="off"></label>
        </fieldset>
        <button type="submit" class="knopf" id="trainKnopf">Netz trainieren</button>
      </form>
      <p class="meldung" id="trainMeldung" role="status">Mehr Epochen führen zu genaueren Resultaten.</p>
    </section>

    <section class="panel">
      <h2>Netz testen</h2>
      <form id="testForm" novalidate>
        <fieldset id="testFelder" disabled>
          <label class="feld">Eingabe A <input type="text" inputmode="decimal" id="eingabeA" value="0" autocomplete="off"></label>
          <label class="feld">Eingabe B <input type="text" inputmode="decimal" id="eingabeB" value="0" autocomplete="off"></label>
          <button type="submit" class="knopf">Ausgabe berechnen</button>
        </fieldset>
      </form>
      <p class="meldung" id="testMeldung" role="status">Zuerst das Netz trainieren.</p>
    </section>
  </div>

  <section class="panel">
    <h2>Das Netz
      <small class="legende"><i class="pos"></i>positiver Wert <i class="neg"></i>negativer Wert</small>
    </h2>
    <svg class="netz" viewBox="0 0 1000 580" role="img" aria-label="Aufbau des Netzes mit zwei Eingaben, zwei versteckten Neuronen und einer Ausgabe. Die Gewichte stehen in der Liste darunter.">
      <?php foreach ($verbindungen as $id => [$von, $nach]): ?>
        <line class="kante" id="l-<?= $id ?>" x1="<?= $neuronen[$von][0] ?>" y1="<?= $neuronen[$von][1] ?>" x2="<?= $neuronen[$nach][0] ?>" y2="<?= $neuronen[$nach][1] ?>"/>
      <?php endforeach; ?>
      <?php foreach ($bias as $id => [$neuron, $seite]): [$x, $y] = $neuronen[$neuron]; $by = $y + $seite * 126; ?>
        <line class="kante" id="l-<?= $id ?>" x1="<?= $x ?>" y1="<?= $y ?>" x2="<?= $x ?>" y2="<?= $by ?>"/>
        <rect class="schild" x="<?= $x - 52 ?>" y="<?= $by - 23 ?>" width="104" height="46" rx="4"/>
        <text class="wert" id="w-<?= $id ?>" x="<?= $x ?>" y="<?= $by ?>">–</text>
        <text class="name" style="text-anchor:end" x="<?= $x - 62 ?>" y="<?= $by ?>">Bias</text>
      <?php endforeach; ?>
      <?php foreach ($verbindungen as $id => [$von, $nach, $lage]):
          $x = $neuronen[$von][0] + $lage * ($neuronen[$nach][0] - $neuronen[$von][0]);
          $y = $neuronen[$von][1] + $lage * ($neuronen[$nach][1] - $neuronen[$von][1]); ?>
        <rect class="schild" x="<?= $x - 52 ?>" y="<?= $y - 23 ?>" width="104" height="46" rx="23"/>
        <text class="wert" id="w-<?= $id ?>" x="<?= $x ?>" y="<?= $y ?>">–</text>
      <?php endforeach; ?>
      <?php foreach ($neuronen as $id => [$x, $y, $name, $art]): ?>
        <circle class="neuron <?= $art ?>" cx="<?= $x ?>" cy="<?= $y ?>" r="64"/>
        <text class="name" x="<?= $x ?>" y="<?= $y - 22 ?>"><?= h($name) ?></text>
        <text class="wert gross" id="w-<?= $id ?>" x="<?= $x ?>" y="<?= $y + 16 ?>">–</text>
      <?php endforeach; ?>
    </svg>
    <div class="rechnung" id="rechnung" hidden></div>

    <details class="unter">
      <summary>Alle Gewichte anzeigen und von Hand ändern</summary>
      <fieldset id="gewichte" class="gewichte" disabled>
        <?php foreach ($gewichte as $id => $name): ?>
          <label><span><?= h($name) ?> <code><?= $id ?></code></span><input type="text" id="g-<?= $id ?>" autocomplete="off"></label>
        <?php endforeach; ?>
      </fieldset>
    </details>
  </section>

  <section class="panel">
    <h2>Fehler während des Trainings <small>Summe der Abweichungen über alle Beispiele, logarithmische Skala</small></h2>
    <div class="kurve" id="kurve">
      <p class="leer">Die Kurve erscheint, sobald das Netz trainiert wird.</p>
    </div>
    <details class="unter">
      <summary>Werte als Tabelle</summary>
      <table id="kurveTabelle"><thead><tr><th>Epoche</th><th>Fehler</th></tr></thead><tbody></tbody></table>
    </details>
  </section>

  <script src="<?= asset('assets/netz.js') ?>"></script>
  <script src="<?= asset('assets/app.js') ?>" data-worker="<?= asset('assets/training.js') ?>" data-netz="<?= asset('assets/netz.js') ?>"></script>
<?php fuss();
