<?php

require '../vendor/autoload.php';

use League\Plates\Engine;
use Model\PersonaRepository;

$template = new Engine('../templates', 'tpl');

echo $template->render('home', [
    'titolo' => "Pietre d'inciampo a Brescia",
    'punti' => PersonaRepository::getPunti(PersonaRepository::getPersone()),
]);
