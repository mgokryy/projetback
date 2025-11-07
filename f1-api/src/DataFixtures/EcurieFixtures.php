<?php

namespace App\DataFixtures;

use App\Entity\Ecurie;
use App\Entity\Moteur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class EcurieFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $moteurFerrari = $manager->getRepository(Moteur::class)->findOneBy(['marque' => 'Ferrari']);
        $moteurMercedes = $manager->getRepository(Moteur::class)->findOneBy(['marque' => 'Mercedes']);

        $ecuriesData = [
            ['nom' => 'Ferrari', 'moteur' => $moteurFerrari],
            ['nom' => 'Mercedes', 'moteur' => $moteurMercedes],
            ['nom' => 'McLaren', 'moteur' => $moteurMercedes],
        ];

        foreach ($ecuriesData as $data) {
            $ecurie = new Ecurie();
            $ecurie->setNom($data['nom']);
            $ecurie->setMoteur($data['moteur']);
            $manager->persist($ecurie);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            MoteurFixtures::class,
        ];
    }
}
