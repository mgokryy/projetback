<?php

namespace App\DataFixtures;

use App\Entity\Pilote;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class PiloteFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $ecurieRepo = $manager->getRepository(\App\Entity\Ecurie::class);

        $ecurieFerrari  = $ecurieRepo->findOneBy(['nom' => 'Ferrari']);
        $ecurieMercedes = $ecurieRepo->findOneBy(['nom' => 'Mercedes']);
        $ecurieMcLaren  = $ecurieRepo->findOneBy(['nom' => 'McLaren']);

        $pilotesData = [
            ['prenom' => 'Lewis',  'nom' => 'Hamilton',  'ecurie' => $ecurieMercedes, 'points' => 12, 'statut' => 'actif', 'debutF1' => '2007-03-18'],
            ['prenom' => 'George', 'nom' => 'Russell',   'ecurie' => $ecurieMercedes, 'points' => 12, 'statut' => 'actif', 'debutF1' => '2019-03-17'],
            ['prenom' => 'Charles','nom' => 'Leclerc',   'ecurie' => $ecurieFerrari,  'points' => 11, 'statut' => 'actif', 'debutF1' => '2018-03-25'],
            ['prenom' => 'Carlos', 'nom' => 'Sainz',     'ecurie' => $ecurieFerrari,  'points' => 12, 'statut' => 'actif', 'debutF1' => '2015-03-15'],
            ['prenom' => 'Lando',  'nom' => 'Norris',    'ecurie' => $ecurieMcLaren,  'points' => 10, 'statut' => 'actif', 'debutF1' => '2019-03-17'],
            ['prenom' => 'Oscar',  'nom' => 'Piastri',   'ecurie' => $ecurieMcLaren,  'points' => 12, 'statut' => 'actif', 'debutF1' => '2023-03-05'],
        ];

        foreach ($pilotesData as $data) {
            $pilote = new Pilote();
            $pilote->setPrenom($data['prenom']);
            $pilote->setNom($data['nom']);
            $pilote->setEcurie($data['ecurie']);
            $pilote->setPoints($data['points']);
            $pilote->setStatut($data['statut']);
            $pilote->setDateStarted(new \DateTime($data['debutF1']));
            $manager->persist($pilote);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            EcurieFixtures::class,
        ];
    }
}