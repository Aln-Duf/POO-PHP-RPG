<?php

namespace RPG\Races;

class Humain extends Race {
    public function __construct() {
        $this->nom = "Humain";
        $this->description = "Je suis un super humain sympa.";
        $this->bonusStats = ["HP" => 20, "Intelligence" => 2];
        $this->capaciteSpeciale = "Rafale de coup de poings";
    }

    public function utiliserCapacite(): string {
        return "L'humain utilise la rafale de coup de poings !";
    }
}