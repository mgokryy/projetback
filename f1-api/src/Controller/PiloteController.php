<?php

namespace App\Controller;

use App\Entity\Ecurie;
use App\Entity\Pilote;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/ecuries')]
class PiloteController extends AbstractController
{
    #[Route('/{id}/pilotes', name: 'edit_ecurie_pilotes', methods: ['PATCH', 'PUT'])]
    public function editEcuriePilotes(
        Request $request,
        EntityManagerInterface $entityManager,
        int $id
    ): Response {
        $ecurie = $entityManager->getRepository(Ecurie::class)->find($id);
        if (!$ecurie) {
            return new JsonResponse(['error' => 'Écurie non trouvée'], Response::HTTP_NOT_FOUND);
        }

        $content = json_decode($request->getContent(), true);
        if (!isset($content['pilotes']) || !is_array($content['pilotes'])) {
            return new JsonResponse(['error' => 'Format invalide. "pilotes" doit être un tableau d’ID.'], Response::HTTP_BAD_REQUEST);
        }

        // 🔹 On ne met plus les anciennes écuries à null
        foreach ($content['pilotes'] as $piloteId) {
            $pilote = $entityManager->getRepository(Pilote::class)->find($piloteId);
            if (!$pilote) {
                return new JsonResponse(['error' => "Pilote avec l'ID $piloteId introuvable"], Response::HTTP_NOT_FOUND);
            }

            $pilote->setEcurie($ecurie);
            $entityManager->persist($pilote);
        }

        $entityManager->flush();

        return new JsonResponse([
            'message' => 'Les pilotes de l’écurie ont été mis à jour.',
            'ecurie' => [
                'id' => $ecurie->getId(),
                'nom' => $ecurie->getNom(),
                'pilotes' => array_map(function (Pilote $pilote) {
                    return [
                        'id' => $pilote->getId(),
                        'prenom' => $pilote->getPrenom(),
                        'nom' => $pilote->getNom(),
                        'statut' => $pilote->getStatut(),
                        'points' => $pilote->getPoints(),
                    ];
                }, $ecurie->getPilotes()->toArray())
            ]
        ], Response::HTTP_OK);
    }

}