<?php

namespace App\DataFixtures;

use App\Entity\Infraction;
use App\Entity\Pilote;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class InfractionFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $piloteRepo = $manager->getRepository(Pilote::class);

        $leclerc = $piloteRepo->findOneBy(['nom' => 'Leclerc']);
        $hamilton = $piloteRepo->findOneBy(['nom' => 'Hamilton']);
        $norris = $piloteRepo->findOneBy(['nom' => 'Norris']);

        $infractionsData = [
            [
                'nom_course' => 'Grand Prix de Monaco',
                'description' => 'Dépassement sous drapeau jaune',
                'penalite' => 5,
                'date' => new \DateTime('2024-05-26'),
                'pilote' => $leclerc,
            ],
            [
                'nom_course' => 'Grand Prix de Belgique',
                'description' => 'Collision évitable au virage 1',
                'penalite' => 10,
                'date' => new \DateTime('2024-08-25'),
                'pilote' => $hamilton,
            ],
            [
                'nom_course' => 'Grand Prix d’Italie',
                'description' => 'Excès de vitesse dans la voie des stands',
                'penalite' => 3,
                'date' => new \DateTime('2024-09-08'),
                'pilote' => $norris,
            ],
        ];

        foreach ($infractionsData as $data) {
            $infraction = new Infraction();
            $infraction->setNomCourse($data['nom_course']);
            $infraction->setDescription($data['description']);
            $infraction->setPenalite($data['penalite']);
            $infraction->setDateInfraction($data['date']);
            $infraction->setPilote($data['pilote']);

            $manager->persist($infraction);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            PiloteFixtures::class,
        ];
    }
}
