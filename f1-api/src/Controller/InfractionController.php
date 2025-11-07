<?php

namespace App\Controller;

use App\Entity\Infraction;
use App\Entity\Pilote;
use App\Repository\PiloteRepository;
use App\Repository\EcurieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use App\Service\InfractionService;



#[Route('/api')]
class InfractionController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private SerializerInterface $serializer,
        private LoggerInterface $logger,
        private ValidatorInterface $validator,
        private InfractionService $infractionService
    ) {}

    #[Route('/infractions', name: 'liste_infractions', methods: ['GET'])]
    public function listerInfractions(Request $request): JsonResponse
    {
        try {
            $piloteId = $request->query->get('pilote');
            $ecurieId = $request->query->get('ecurie');
            $date = $request->query->get('date');

            $qb = $this->entityManager->getRepository(Infraction::class)->createQueryBuilder('i')
                ->join('i.pilote', 'p')
                ->join('p.ecurie', 'e')
                ->addSelect('p', 'e');

            if ($piloteId) {
                if (!is_numeric($piloteId)) {
                    return new JsonResponse(['error' => 'Le paramètre "pilote" doit être numérique'], Response::HTTP_BAD_REQUEST);
                }
                $qb->andWhere('p.id = :piloteId')->setParameter('piloteId', $piloteId);
            }

            if ($ecurieId) {
                if (!is_numeric($ecurieId)) {
                    return new JsonResponse(['error' => 'Le paramètre "ecurie" doit être numérique'], Response::HTTP_BAD_REQUEST);
                }
                $qb->andWhere('e.id = :ecurieId')->setParameter('ecurieId', $ecurieId);
            }

            if ($date) {
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                    return new JsonResponse(['error' => 'Format de date invalide (YYYY-MM-DD attendu)'], Response::HTTP_BAD_REQUEST);
                }
                $dateObj = new \DateTime($date);
                $start = (clone $dateObj)->setTime(0, 0, 0);
                $end = (clone $dateObj)->setTime(23, 59, 59);
                $qb->andWhere('i.date_infraction BETWEEN :start AND :end')
                    ->setParameter('start', $start)
                    ->setParameter('end', $end);
            }

            $infractions = $qb->orderBy('i.date_infraction', 'DESC')->getQuery()->getResult();

            $json = $this->serializer->serialize($infractions, 'json', ['groups' => 'infraction:read']);
            return new JsonResponse(json_decode($json, true), Response::HTTP_OK);

        } catch (\Exception $e) {
            $this->logger->error("Erreur lors du chargement des infractions", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return new JsonResponse(['error' => 'Erreur serveur'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/pilote/{id}/penaliser', name: 'penaliser_pilote', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function penaliser(
        int $id,
        Request $request,
        PiloteRepository $piloteRepository
    ): JsonResponse {
        try {
            $pilote = $piloteRepository->find($id);
            if (!$pilote) {
                return new JsonResponse(['error' => 'Pilote non trouvé'], Response::HTTP_NOT_FOUND);
            }

            $data = json_decode($request->getContent(), true);
            if (!$data) {
                return new JsonResponse(['error' => 'Corps JSON invalide'], Response::HTTP_BAD_REQUEST);
            }

            $penalite = isset($data['penalite']) && is_numeric($data['penalite'])
                ? (int)$data['penalite'] : 3;

            $nomCourse = $data['nom_course'] ?? 'Course inconnue';
            $description = $data['description'] ?? 'Infraction non spécifiée';

            $infraction = new Infraction();
            $infraction->setPilote($pilote);
            $infraction->setNomCourse($nomCourse);
            $infraction->setDescription($description);
            $infraction->setPenalite($penalite);
            $infraction->setDateInfraction(new \DateTime());

            $errors = $this->validator->validate($infraction);
            if (count($errors) > 0) {
                $messages = [];
                foreach ($errors as $error) {
                    $messages[] = $error->getMessage();
                }
                return new JsonResponse(['errors' => $messages], Response::HTTP_BAD_REQUEST);
            }

            $nouveauxPoints = max(0, $pilote->getPoints() - $penalite);
            $pilote->setPoints($nouveauxPoints);

            $this->entityManager->persist($infraction);
            $this->entityManager->flush();
            $this->infractionService->suspendrePilote($infraction);

            $this->logger->info("Infraction créée par un admin", [
                'admin' => $this->getUser()->getUserIdentifier(),
                'pilote' => $pilote->getId(),
                'points_restant' => $pilote->getPoints()
            ]);

            $json = $this->serializer->serialize($infraction, 'json', ['groups' => 'infraction:read']);
            return new JsonResponse(json_decode($json, true), Response::HTTP_CREATED);

        } catch (\Exception $e) {
            $this->logger->error("Erreur lors de la création d'une infraction", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return new JsonResponse(['error' => 'Erreur serveur'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
