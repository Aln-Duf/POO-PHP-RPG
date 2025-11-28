<?php

namespace RPG\Armes;

use RPG\Armes\Arme;

class Epee extends Arme {
    public function __construct() {
        $this->nom = "Épée";
        $this->type = "tranchant";
        $this->degatsMin = 5;
        $this->degatsMax = 10;
        $this->vitesse = 1.2;
    }

    public function attaquer(): string {

        $degats = rand($this->degatsMin, $this->degatsMax);

        return "L'épée frappe l'ennemi et inflige $degats dégâts!";
    }
}
