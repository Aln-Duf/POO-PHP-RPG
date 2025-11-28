<?php

namespace RPG\Armes;

use RPG\Armes\Arme;

class Hache extends Arme {
    public function __construct() {
        $this->nom = "Hache";
        $this->type = "Sanglante";
        $this->degatsMin = 10;
        $this->degatsMax = 15;
        $this->vitesse = 1.3;
    }

    public function attaquer(): string {

        $degats = rand($this->degatsMin, $this->degatsMax);

        return "La hache frappe l'ennemi et inflige $degats dégâts!";
    }
}
