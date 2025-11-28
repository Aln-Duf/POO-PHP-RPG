<?php

namespace RPG\Races;

class Nain extends Race {
    public function __construct() {
        $this->nom = "Nain";
        $this->description = "Je suis un super humain nain.";
        $this->bonusStats = ["HP" => 10, "Intelligence" => 1];
        $this->capaciteSpeciale = "Rafale de coup de pied";
    }

    public function utiliserCapacite(): string {
        return "Le nain utilise la rafale de coup de pied";
    }
}