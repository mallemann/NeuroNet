🇩🇪 [Deutsch](README.md) | 🇬🇧 **English**

# NeuroNet 2.0

![NeuroNet: training and testing the network](TopIMG.jpg)

A simple neural network to play with: two inputs, two hidden neurons, one output.
It learns **XOR, AND, addition and multiplication** and shows all weights and intermediate values.

Online: https://masdrive.ch/neuronet/ (German)

Version 2.0 (December 2026) replaces the former ASP.NET WebForms app (VB.NET). PHP only serves
the pages, **training runs in the browser** (JavaScript, web worker) and puts no load on the server.

## Features

- Four tasks, 1 to 1,000,000 training epochs
- Weights and error curve live during training, which can be cancelled at any time
- Test with your own inputs, including the calculation for each neuron
- Weights and bias values can be changed by hand
- Page with explanations: XOR problem, calculation steps, sigmoid function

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
| `web.config` | Access protection for IIS |

No configuration, no data, no login, no third-party libraries.

## Operation

Any web server with PHP 8 will do. For maintenance, rename `_app_offline.htm` to `app_offline.htm`.
The visitor statistics (`tracker.js` in `includes/start.php`) belong to masdrive.ch; remove that line
if you run the app yourself.

## Local testing

In the project folder:

```
php -S localhost:8167
```
