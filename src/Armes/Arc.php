<?php

namespace RPG\Armes;

use RPG\Armes\Arme;

class Arc extends Arme {
    public function __construct() {
        $this->nom = "Arc";
        $this->type = "tétanisant";
        $this->degatsMin = 15;
        $this->degatsMax = 20;
        $this->vitesse = 1.4;
    }

    public function attaquer(): string {

        $degats = rand($this->degatsMin, $this->degatsMax);

        return "La hache frappe l'ennemi et inflige $degats dégâts!";
    }
}
