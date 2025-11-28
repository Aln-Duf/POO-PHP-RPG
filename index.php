<?php

require_once('.\vendor\autoload');

use RPG\Races\Elfe;
use RPG\Races\Humain;
use RPG\Races\Nain;

$race = new Elfe();
$race2 = new Humain();
$race3 = new Nain();

echo $race->getNom() . "\n";
echo $race->getDescription() . "\n";
echo $race->utiliserCapacite() . "\n";

echo $race2->getNom() . "\n";
echo $race2->getDescription() . "\n";
echo $race2->utiliserCapacite() . "\n";

echo $race3->getNom() . "\n";
echo $race3->getDescription() . "\n";
echo $race3->utiliserCapacite() . "\n";