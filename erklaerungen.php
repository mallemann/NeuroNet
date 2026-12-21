<?php
require __DIR__ . '/includes/start.php';

kopf('NeuroNet · Das XOR-Problem und die Rechenschritte erklärt',
    'Warum ein neuronales Netz für XOR eine versteckte Schicht braucht: Gewichte, Bias, Sigmoidfunktion und alle Rechenschritte erklärt.', 'erklaerungen.php');

$sigmoid = fn(float $x): float => 1 / (1 + exp(-$x));

// Sigmoidkurve für x von -6 bis 6
$punkte = [];
for ($x = -6.0; $x <= 6.001; $x += 0.25) {
    $punkte[] = round(40 + ($x + 6) / 12 * 400, 1) . ',' . round(140 - 120 * $sigmoid($x), 1);
}

/**
 * Ausschnitt aus assets/netz.js: die Funktion bzw. Konstante $name samt Kommentar darüber.
 * Gelesen wird die echte Datei, damit Anzeige und ausgeführter Code nie auseinanderlaufen.
 */
function codeteil(string $quelle, string $name): ?string
{
    if (!preg_match('/^((?:  \/\*\*[^\n]*\n)?)  (const ' . $name . ' = [^\n]*\n|function ' . $name . '\(.*?\n  \}\n)/ms', $quelle, $m)) {
        return null;
    }
    return preg_replace('/^  /m', '', rtrim($m[1] . $m[2]));
}

/** Code als HTML, Kommentare abgesetzt. */
function code_html(string $code): string
{
    return preg_replace('/(\/\*\*.*?\*\/|\/\/[^\n]*)/s', '<span class="kommentar">$1</span>', h($code));
}

$quelle = str_replace("\r\n", "\n", (string)@file_get_contents(__DIR__ . '/assets/netz.js'));
$code = [
    ['sigmoid', 'Die Aktivierungsfunktion', 'Eine Zeile: Sie macht aus jeder Zahl einen Wert zwischen 0 und 1.'],
    ['berechne', 'Das Netz rechnet', 'Jedes Neuron multipliziert die Werte davor mit seinen Gewichten, zählt sie zusammen, addiert den Bias und schickt das Ergebnis durch die Sigmoidfunktion. Mehr passiert beim Rechnen nicht.'],
    ['trainiereEpoche', 'Das Netz lernt', 'Für jedes Beispiel rechnet die Funktion zuerst wie oben, vergleicht die Ausgabe mit dem erwarteten Wert und schiebt jedes Gewicht ein kleines Stück in die Richtung, die den Fehler verkleinert (Backpropagation). Eine Epoche ist ein Durchgang durch alle Beispiele; das Training wiederholt das zehntausende Male.'],
];

// Lösung des XOR-Problems: Neuron 1 rechnet ODER, Neuron 2 NICHT-UND, die Ausgabe UND.
$xor = [];
foreach ([[0, 0], [0, 1], [1, 0], [1, 1]] as [$a, $b]) {
    $n1 = $sigmoid(20 * $a + 20 * $b - 10);
    $n2 = $sigmoid(-20 * $a - 20 * $b + 30);
    $xor[] = [$a, $b, round($n1), round($n2), round($sigmoid(20 * $n1 + 20 * $n2 - 30))];
}
?>
  <header class="kopf">
    <div>
      <h1><span class="akzent">◈</span> Links und Erklärungen</h1>
      <div class="sub">Hintergrund, Berechnungsschritte und der Code</div>
    </div>
    <a class="knopf zweit" href="./">← Zurück zum Netz</a>
  </header>

  <section class="panel">
    <h2>Weiterführende Links</h2>
    <div class="links">
      <a class="knopf zweit" href="https://masdrive.ch/neuronet2/" target="_blank" rel="noopener">Weiter zu NeuroNet2 ↗</a>
      <a class="knopf zweit" href="https://github.com/mallemann/NeuroNet" target="_blank" rel="noopener">Repo auf GitHub ↗</a>
      <a class="knopf zweit" href="https://de.wikipedia.org/wiki/K%C3%BCnstliches_neuronales_Netz" target="_blank" rel="noopener">Wikipedia ↗</a>
      <a class="knopf zweit" href="https://www.youtube.com/watch?v=kNPGXgzxoHw" target="_blank" rel="noopener">Video ↗</a>
      <a class="knopf zweit" href="https://www.ibm.com/de-de/topics/neural-networks" target="_blank" rel="noopener">IBM-Artikel ↗</a>
    </div>
  </section>

  <section class="panel">
    <h2>Das XOR-Problem</h2>
    <div class="text">
      <p>Das XOR-Problem lässt sich nicht mit linearer Regression lösen, weil seine Datenpunkte nicht linear trennbar sind: Keine einzelne Gerade trennt die Punkte mit Ausgabe 1 von denen mit Ausgabe 0. Es braucht zwei Geraden, also zwei versteckte Neuronen. Darum ist XOR der Klassiker für ein erstes neuronales Netz.</p>
    </div>
    <div class="bilder">
      <svg class="skizze" viewBox="0 0 280 250" role="img" aria-label="Die vier XOR-Punkte im Koordinatensystem. Zwei parallele Geraden schliessen die Punkte mit Ausgabe 1 ein.">
        <path class="s" d="M60 15V200H265"/>
        <text x="260" y="220">A</text><text x="35" y="20">B</text>
        <text class="m" x="60" y="228">0</text><text class="m" x="200" y="228">1</text>
        <text x="28" y="200">0</text><text x="28" y="60">1</text>
        <path class="s1" d="M42 112L148 218"/>
        <path class="s2" d="M112 42L218 148"/>
        <circle class="flaeche s" cx="60" cy="200" r="13"/><text class="m" x="60" y="200">0</text>
        <circle class="flaeche s" cx="200" cy="60" r="13"/><text class="m" x="200" y="60">0</text>
        <circle class="flaeche s" cx="60" cy="60" r="13"/><text class="m" x="60" y="60">1</text>
        <circle class="flaeche s" cx="200" cy="200" r="13"/><text class="m" x="200" y="200">1</text>
        <text class="c1" x="88" y="184">n1</text><text class="c2" x="168" y="122">n2</text>
      </svg>
      <svg class="skizze" viewBox="0 0 460 260" role="img" aria-label="Netz mit Gewichten, die das XOR-Problem lösen: Neuron 1 mit 20, 20 und Bias minus 10, Neuron 2 mit minus 20, minus 20 und Bias 30, Ausgabe mit 20, 20 und Bias minus 30.">
        <path class="s1" d="M50 75H230M50 185L230 75"/><path class="s2" d="M50 75L230 185M50 185H230"/>
        <path class="s" d="M230 75L400 130M230 185L400 130"/>
        <circle class="flaeche s" cx="50" cy="75" r="26"/><text class="m" x="50" y="75">A</text>
        <circle class="flaeche s" cx="50" cy="185" r="26"/><text class="m" x="50" y="185">B</text>
        <circle class="flaeche s1" cx="230" cy="75" r="26"/><text class="m" x="230" y="75">n1</text>
        <circle class="flaeche s2" cx="230" cy="185" r="26"/><text class="m" x="230" y="185">n2</text>
        <circle class="flaeche s" cx="400" cy="130" r="30"/><text class="m" x="400" y="130">Aus</text>
        <text class="m c1" x="140" y="60">20</text><text class="m c1" x="192" y="116">20</text>
        <text class="m c2" x="192" y="146">−20</text><text class="m c2" x="140" y="201">−20</text>
        <text class="m" x="318" y="86">20</text><text class="m" x="318" y="176">20</text>
        <text class="m c1" x="230" y="32">Bias −10</text><text class="m c2" x="230" y="230">Bias 30</text><text class="m" x="400" y="82">Bias −30</text>
      </svg>
    </div>
    <div class="breit">
      <table>
        <thead><tr><th>A</th><th>B</th><th>n1 = σ(20·A + 20·B − 10)</th><th>n2 = σ(−20·A − 20·B + 30)</th><th>Ausgabe = σ(20·n1 + 20·n2 − 30)</th></tr></thead>
        <tbody><?php foreach ($xor as $z): ?><tr><td><?= $z[0] ?></td><td><?= $z[1] ?></td><td>≈ <?= $z[2] ?></td><td>≈ <?= $z[3] ?></td><td>≈ <?= $z[4] ?></td></tr><?php endforeach; ?></tbody>
      </table>
    </div>
    <div class="text">
      <p>Diese Gewichte und Bias-Werte sind von Hand gewählt. Die Werte aus dem Training weichen davon ab, denn es gibt viele Kombinationen, die das Problem lösen. Das Training endet nach der gewählten Anzahl Epochen und verwendet die Werte, die es bis dahin gefunden hat.</p>
      <p>Für AND, Addition und Multiplikation wird dasselbe Netz verwendet, aber mit anderen Trainingsdaten.</p>
    </div>
  </section>

  <section class="panel">
    <h2>Berechnungsschritte</h2>
    <div class="text">
      <h3>1. Versteckte Schicht</h3>
      <p class="formel">n1 = σ ( ga1 · A + gb1 · B + b1 )</p>
      <p class="formel">n2 = σ ( ga2 · A + gb2 · B + b2 )</p>
      <h3>2. Ausgabeschicht</h3>
      <p class="formel">Ausgabe = σ ( g1a · n1 + g2a · n2 + ba )</p>
      <h3>Die Sigmoidfunktion σ</h3>
      <p>σ ist die Aktivierungsfunktion. Sie wandelt jede Zahl in einen Wert zwischen 0 und 1 um:</p>
      <p class="formel">σ(x) = 1 / (1 + e⁻ˣ)</p>
      <svg class="skizze" viewBox="0 0 480 175" style="max-width:480px" role="img" aria-label="Verlauf der Sigmoidfunktion von 0 nach 1">
        <path class="s" d="M40 140H440M240 10V140"/>
        <polyline class="s1" points="<?= implode(' ', $punkte) ?>"/>
        <text x="222" y="20">1</text><text class="m" x="240" y="158">0</text><text class="m" x="40" y="158">−6</text><text class="m" x="440" y="158">6</text>
      </svg>
    </div>
  </section>

  <section class="panel" id="code">
    <h2>Der Code <small>JavaScript, direkt aus der Datei, die das Netz rechnet</small></h2>
    <div class="text">
      <p>Das ganze Netz steht in einer einzigen Datei ohne Bibliotheken. Hier die drei Teile, auf die es ankommt. Die Gewichte heissen wie in der Grafik: <code>ga1</code> ist das Gewicht von Eingabe A zu Neuron 1, <code>b1</code> der Bias von Neuron 1.</p>
    </div>
    <div class="links code-links">
      <a class="knopf zweit" href="https://github.com/mallemann/NeuroNet" target="_blank" rel="noopener">Repo auf GitHub ↗</a>
    </div>
    <?php foreach ($code as [$name, $titel, $text]): $teil = codeteil($quelle, $name); if ($teil === null) { continue; } ?>
      <h3 class="code-titel"><?= h($titel) ?> <code><?= h($name) ?></code></h3>
      <p class="code-text"><?= h($text) ?></p>
      <pre class="quellcode"><code><?= code_html($teil) ?></code></pre>
    <?php endforeach; ?>
    <p class="code-text"><a href="https://github.com/mallemann/NeuroNet/blob/master/assets/netz.js" target="_blank" rel="noopener">Ganze Datei netz.js auf GitHub ↗</a></p>
  </section>
<?php fuss();
