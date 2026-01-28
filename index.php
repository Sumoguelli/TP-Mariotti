<?php

spl_autoload_register(function (string $classe): void {
    $classe = str_replace("\\", "/", $classe);
    require_once $classe . ".php";
});

use Safari\Animaux\Lion;
use Safari\Animaux\Perroquet;
use Safari\Parc\Enclos;

$enclos = new Enclos(3);

$lion = new Lion("Simba", 150);
$rio = new Perroquet("Rio", 2);
$jago = new Perroquet("Jago", 3);
$bonus = new Perroquet("Trop", 1);

$enclos->ajouterAnimal($lion);
$enclos->ajouterAnimal($rio);
$enclos->ajouterAnimal($jago);
$enclos->ajouterAnimal($bonus);

echo PHP_EOL;

$enclos->visiteGuidee();

$lion->tomberMalade();
$lion->seSoigner();
