<?php

namespace Safari\Animaux;

class Lion extends Animal
{
    public int $niveauAgressivite;

    public function __construct(string $nom, float $poids, int $niveauAgressivite = 5)
    {
        parent::__construct($nom, $poids);
        $this->niveauAgressivite = $niveauAgressivite;
    }

    public function crier(): void
    {
        echo "ROAAAAR ! " . $this->getNom() . " rugit férocement." . PHP_EOL;
    }

    public function chasser(): void
    {
        echo $this->getNom() . " part en chasse." . PHP_EOL;
    }
}
