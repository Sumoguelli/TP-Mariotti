<?php

namespace Safari\Animaux;

class Animal
{
    protected string $nom;
    protected float $poids;
    protected bool $estMalade = false;

    public function __construct(string $nom, float $poids)
    {
        $this->nom = $nom;
        $this->poids = $poids;
    }

    public function manger(): void
    {
        echo "L'animal mange." . PHP_EOL;
    }

    public function tomberMalade(): void
    {
        $this->estMalade = true;
        echo $this->nom . " est malade " . PHP_EOL;
    }

    public function seSoigner(): void
    {
        $this->estMalade = false;
        echo $this->nom . " est soigné " . PHP_EOL;
    }


    public function estMalade(): bool
    {
        return $this->estMalade;
    }

    public function crier(): void
    {
        echo "L'animal fait un bruit." . PHP_EOL;
    }

    public function getNom(): string
    {
        return $this->nom;
    }
}
