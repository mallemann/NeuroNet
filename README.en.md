🇩🇪 [Deutsch](README.md) | 🇬🇧 **English**

# NeuroNet 2.1

![NeuroNet: training and testing the network](TopIMG.jpg)

**Understand AI from the ground up.** NeuroNet is a neural network small enough to grasp completely:
two inputs, two hidden neurons, one output, nine numbers in total (weights and bias values).
It learns **XOR, AND, addition and multiplication**. You watch the numbers settle during
training and can follow every step of the calculation.

Nobody programs the solution: the same network learns all four tasks, from examples alone.
Large AI models, too, consist at their core of weights that are adjusted step by step during training,
only there are billions of them.

**Read the code:** The whole network is in [`assets/netz.js`](assets/netz.js), about 80 lines of
JavaScript without libraries. `berechne()` ("calculate") runs the network forward, `trainiereEpoche()`
("train epoch") is the learning. Comments and interface are in German. The app also shows both
functions itself (page «Links und Erklärungen», section «Der Code»).

Online: https://masdrive.ch/neuronet/ (German)

Next step: [NeuroNet2](https://masdrive.ch/neuronet2/) learns the four basic arithmetic operations with the
numbers 1 to 100, using one or two hidden layers (German).

Version 2.0 (December 2026) replaces the former ASP.NET WebForms app (VB.NET). PHP only serves
the pages, **training runs in the browser** (JavaScript, web worker) and puts no load on the server.

## Features

- Four tasks, 1 to 1,000,000 training epochs
- Weights and error curve (logarithmic scale) live during training, which can be cancelled at any time
- Test with your own inputs, including the calculation for each neuron
- Weights and bias values can be changed by hand
- Page with explanations: XOR problem, calculation steps, sigmoid function and the network's code,
  read directly from `netz.js`

## Learning method

Backpropagation after each example, learning rate 0.1, sigmoid in both layers. Weights and
bias values start as random numbers between 0 and 1. For addition and multiplication,
100 examples each are generated from random numbers.

With XOR, training sometimes gets stuck in a local minimum. The app reports this; a fresh
attempt helps.

## Files

| File | Content |
|---|---|
| `index.php` | The page |
| `erklaerungen.php` | Links and explanations |
| `includes/start.php` | Maintenance mode, page header and footer |
| `assets/netz.js` | The neural network: calculation and training |
| `assets/training.js` | Background training (web worker) |
| `assets/app.js` | Controls, network diagram and error curve |
| `assets/app.css` | Styling |
| `assets/icons/`, `manifest.webmanifest` | Home screen icon (iPhone/Android) |
| `web.config` | Access protection for IIS |

No configuration, no data, no login, no third-party libraries.

## Operation

Any web server with PHP 8 will do. For maintenance, rename `_app_offline.htm` to `app_offline.htm`.
The visitor statistics (`tracker.js` in `includes/start.php`) belong to masdrive.ch; remove that line
if you run the app yourself.

## License

[MIT](LICENSE)

## Local testing

In the project folder:

```
php -S localhost:8167
```
