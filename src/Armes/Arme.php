<?php

namespace RPG\Armes;

use RPG\Interfaces\ArmesInterface;

abstract class Arme implements ArmesInterface {
    protected string $nom;
    protected string $description;
    protected string $type;
    protected int $degatsMin;
    
    protected int $degatsMax;

    protected int $vitesse;

    protected string $attaquer;

    public function getNom(): string {
        return $this->nom;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function getType(): string {
        return $this->type;
    }

    public function getdegatsMin(): int {
        return $this->degatsMin;
    }

        public function getDegatsMax(): int {
        return $this->degatsMax;
    }

    public function getVitesse(): int {
        return $this->vitesse;
    }

    

    abstract public function attaquer(): string;
}
