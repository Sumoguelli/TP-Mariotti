<?php

namespace Safari\Parc;

use Safari\Animaux\Animal;

class Enclos
{
    private array $animaux = [];
    private int $capaciteMax;
    private string $proprete = "Propre";

    private const ERREUR_ENCLOS_PLEIN = "Erreur : Enclos plein !";
    private const MESSAGE_BIENVENUE = "Bienvenue à ";

    public function __construct(int $capaciteMax)
    {
        $this->capaciteMax = $capaciteMax;
    }

    public function ajouterAnimal(Animal $nouvelAnimal): void
    {
        if (count($this->animaux) >= $this->capaciteMax) {
            echo self::ERREUR_ENCLOS_PLEIN . PHP_EOL;
            return;
        }

        $this->animaux[] = $nouvelAnimal;
        echo self::MESSAGE_BIENVENUE . $nouvelAnimal->getNom() . " !" . PHP_EOL;
    }

    public function entretenir(): void
    {
        echo "Nettoyage en cours..." . PHP_EOL;
        $this->proprete = "Propre";
    }

    public function visiteGuidee(): void
    {
        echo "Voici les animaux de l'enclos :" . PHP_EOL;

        foreach ($this->animaux as $animal) {
            $animal->crier();
        }
    }
}
