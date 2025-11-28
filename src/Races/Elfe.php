<?php

namespace RPG\Races;

class Elfe extends Race {
    public function __construct() {
        $this->nom = "Elfe";
        $this->description = "Je suis un super elfe sympa.";
        $this->bonusStats = ["HP" => 30, "Intelligence" => 3];
        $this->capaciteSpeciale = "Double jump";
    }

    public function utiliserCapacite(): string {
        return "L'elfe utilise son double jump !";
    }
}