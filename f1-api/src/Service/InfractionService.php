<?php

namespace App\Service;

use App\Entity\Infraction;
use App\Entity\Pilote;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class InfractionService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private LoggerInterface $logger
    ) {
    }

    public function suspendrePilote(Infraction $infraction): void
    {
        $pilote = $infraction->getPilote();
        
        if (!$pilote) {
            return;
        }

        if ($infraction->getPenalite() !== null && $infraction->getPenalite() > 0) {
            $nouveauxPoints = $pilote->getPoints() - $infraction->getPenalite();
            $pilote->setPoints(max(0, $nouveauxPoints));

            if ($nouveauxPoints < 1) {
                $ancienStatut = $pilote->getStatut();
                $pilote->setStatut('suspendu');
                
                $this->logger->warning("Pilote suspendu (points < 1)", [
                    'pilote_id' => $pilote->getId(),
                    'nom_complet' => $pilote->getPrenom() . ' ' . $pilote->getNom(),
                    'ancien_statut' => $ancienStatut,
                    'nouveau_statut' => 'suspendu',
                    'points_restants' => $pilote->getPoints(),
                    'infraction_id' => $infraction->getId()
                ]);
            }

            $this->entityManager->flush();
        }
    }
}