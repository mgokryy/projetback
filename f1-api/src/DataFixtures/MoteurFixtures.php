<?php

namespace App\DataFixtures;

use App\Entity\Moteur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class MoteurFixtures extends Fixture
{
    // ALTER TABLE Moteur AUTO_INCREMENT=1;

    public function load(ObjectManager $manager): void
    {
        $moteurs = ['Ferrari',
            'Mercedes'];

        foreach($moteurs as $value) {
            $moteurObj = new Moteur();
            $moteurObj->setMarque($value);
            $manager->persist($moteurObj);
        }

        $manager->flush();
    }
}