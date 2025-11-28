<?php

namespace RPG\Interfaces;

interface RaceInterface {
    public function getNom(): string;
    public function getDescription(): string;
    public function getBonusStats(): array;
    public function getCapaciteSpeciale(): string;
    public function utiliserCapacite(): string;
}