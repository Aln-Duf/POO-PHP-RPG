<?php 
    namespace RPG\Interfaces;
interface ArmesInterface {

    public function getNom(): string;

    public function getDescription(): string;

    public function getType(): string;

    public function getDegatsMin(): int;

    public function getDegatsMax(): int;

    public function getVitesse(): int;

    public function attaquer(): string;
    
}