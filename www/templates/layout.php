<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Pietre d\'inciampo') ?> - Pietre d'inciampo</title>
    <link rel="stylesheet" href="<?= $this->url('/css/style.css') ?>">
</head>
<body>
<header class="testata">
    <a class="logo" href="<?= $this->url('/') ?>">Pietre d'inciampo</a>
    <nav class="menu">
        <a href="<?= $this->url('/') ?>">Home</a>
        <a href="<?= $this->url('/persone') ?>">Persone</a>
        <a href="<?= $this->url('/glossario') ?>">Glossario</a>
        <a href="<?= $this->url('/admin') ?>">Area riservata</a>
    </nav>
</header>

<main class="contenuto">
    <?= $this->section('content') ?>
</main>

<footer class="piede">
    Progetto didattico sulla memoria dei deportati bresciani.
    Fonte: <a href="https://www.deportatibrescia.it/">deportatibrescia.it</a>
</footer>

<?= $this->section('scripts') ?>
</body>
</html>
