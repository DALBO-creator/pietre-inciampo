<?php
$corrente = basename($_SERVER['SCRIPT_NAME']);
$voci = ['index.php' => 'Home', 'persone.php' => 'Persone', 'glossario.php' => 'Glossario'];
?>
<!DOCTYPE html>
<html lang="it" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Alegreya:wght@500;700&family=Alegreya+Sans:wght@400;500;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title><?= $this->e($titolo) ?></title>
</head>
<body>

<header>
    <div class="barra">
        <a class="marchio" href="index.php"><span class="tassello" aria-hidden="true"></span>Pietre d'inciampo</a>
        <nav aria-label="Menu principale">
            <ul>
                <?php foreach ($voci as $file => $nome): ?>
                    <li><a href="<?= $file ?>"<?= $corrente === $file ? ' aria-current="page"' : '' ?>><?= $nome ?></a></li>
                <?php endforeach ?>
            </ul>
        </nav>
    </div>
</header>

<main>
    <?php if (empty($senzaTitolo)): ?>
        <h1><?= $this->e($titolo) ?></h1>
    <?php endif ?>
    <?= $this->section('content') ?>
</main>

<footer>
    <p>Pietre d'inciampo a Brescia: un nome, una storia, per non dimenticare.</p>
</footer>
</body>
</html>
