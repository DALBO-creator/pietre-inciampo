<?php

require '../vendor/autoload.php';

use League\Plates\Engine;
use Model\GlossarioRepository;

$template = new Engine('../templates', 'tpl');

echo $template->render('glossario', [
    'titolo' => 'Glossario',
    'termini' => GlossarioRepository::getTermini(),
]);
