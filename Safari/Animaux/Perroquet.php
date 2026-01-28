<?php

namespace Safari\Animaux;

class Perroquet extends Animal
{
    public function crier(): void
    {
        echo "Coco veut un gâteau ! (" . $this->getNom() . " siffle)" . PHP_EOL;
    }

    public function voler(): void
    {
        echo $this->getNom() . " s'envole." . PHP_EOL;
    }
}
