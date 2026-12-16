<?php

namespace App\Controller;

use App\Entity\Infraction;
use App\Repository\EcurieRepository;
use App\Repository\InfractionRepository;
use App\Repository\PiloteRepository;
use App\Service\SuspensionService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class InfractionController extends AbstractController
{
    #[Route('/api/infractions', methods: ['POST'])]
    public function creer(
        Request $request,
        PiloteRepository $piloteRepository,
        EcurieRepository $ecurieRepository,
        EntityManagerInterface $em,
        ValidatorInterface $validator,
        LoggerInterface $logger,
        SuspensionService $suspensionService,
    ): JsonResponse {
        if (!$this->isGranted('ROLE_ADMIN')) {
            return $this->erreur($logger, 'Seul un administrateur peut distribuer une infraction', 403);
        }

        $donnees = json_decode($request->getContent(), true) ?? [];

        $piloteId = $donnees['piloteId'] ?? null;
        $ecurieId = $donnees['ecurieId'] ?? null;

        if ((!$piloteId && !$ecurieId) || ($piloteId && $ecurieId)) {
            return $this->erreur($logger, 'Il faut cibler soit un pilote, soit une écurie (pas les deux, pas aucun)', 400);
        }

        $montantAmende = $donnees['montantAmende'] ?? null;
        $pointsPenalite = $donnees['pointsPenalite'] ?? null;

        if (!$montantAmende && !$pointsPenalite) {
            return $this->erreur($logger, 'Il faut au moins une amende ou une pénalité', 400);
        }

        $pilote = null;
        if ($piloteId) {
            if (!ctype_digit((string) $piloteId)) {
                return $this->erreur($logger, 'piloteId doit être un entier', 400);
            }
            $pilote = $piloteRepository->find($piloteId);
            if (!$pilote) {
                return $this->erreur($logger, 'Pilote introuvable', 404);
            }
        }

        $ecurie = null;
        if ($ecurieId) {
            if (!ctype_digit((string) $ecurieId)) {
                return $this->erreur($logger, 'ecurieId doit être un entier', 400);
            }
            $ecurie = $ecurieRepository->find($ecurieId);
            if (!$ecurie) {
                return $this->erreur($logger, 'Écurie introuvable', 404);
            }
        }

        if ($pilote && $pointsPenalite && $pilote->getPoints() - $pointsPenalite < 0) {
            return $this->erreur($logger, "Impossible de dépasser 12 points d'infraction au total pour ce pilote", 400);
        }

        $infraction = new Infraction();
        $infraction->setNomCourse($donnees['nomCourse'] ?? '');
        $infraction->setDescription($donnees['description'] ?? '');
        $infraction->setDate(isset($donnees['date']) ? new \DateTime($donnees['date']) : new \DateTime());
        $infraction->setMontantAmende($montantAmende);
        $infraction->setPointsPenalite($pointsPenalite);
        $infraction->setPilote($pilote);
        $infraction->setEcurie($ecurie);

        $erreurs = $validator->validate($infraction);
        if (count($erreurs) > 0) {
            $messages = [];
            foreach ($erreurs as $erreur) {
                $messages[] = $erreur->getMessage();
            }

            return $this->erreur($logger, implode(' ', $messages), 400);
        }

        if ($pilote && $pointsPenalite) {
            $pilote->setPoints($pilote->getPoints() - $pointsPenalite);
            $suspensionService->verifierSuspension($pilote);
        }

        $em->persist($infraction);
        $em->flush();

        return $this->json([
            'id' => $infraction->getId(),
            'nomCourse' => $infraction->getNomCourse(),
            'description' => $infraction->getDescription(),
            'date' => $infraction->getDate()->format('Y-m-d'),
            'montantAmende' => $infraction->getMontantAmende(),
            'pointsPenalite' => $infraction->getPointsPenalite(),
            'pilote' => $pilote?->getId(),
            'ecurie' => $ecurie?->getId(),
        ], 201);
    }

    #[Route('/api/infractions', methods: ['GET'])]
    public function liste(Request $request, InfractionRepository $infractionRepository, LoggerInterface $logger): JsonResponse
    {
        $ecurieId = $request->query->get('ecurieId');
        $piloteId = $request->query->get('piloteId');
        $date = $request->query->get('date');

        if ($ecurieId !== null && !ctype_digit($ecurieId)) {
            return $this->erreur($logger, 'ecurieId doit être un entier', 400);
        }
        if ($piloteId !== null && !ctype_digit($piloteId)) {
            return $this->erreur($logger, 'piloteId doit être un entier', 400);
        }
        if ($date !== null && !\DateTime::createFromFormat('Y-m-d', $date)) {
            return $this->erreur($logger, 'date doit être au format AAAA-MM-JJ', 400);
        }

        $qb = $infractionRepository->createQueryBuilder('i');

        if ($ecurieId !== null) {
            $qb->andWhere('i.ecurie = :ecurieId')->setParameter('ecurieId', $ecurieId);
        }
        if ($piloteId !== null) {
            $qb->andWhere('i.pilote = :piloteId')->setParameter('piloteId', $piloteId);
        }
        if ($date !== null) {
            $qb->andWhere('i.date = :date')->setParameter('date', $date);
        }

        $infractions = $qb->getQuery()->getResult();

        return $this->json(array_map(fn (Infraction $infraction) => [
            'id' => $infraction->getId(),
            'nomCourse' => $infraction->getNomCourse(),
            'description' => $infraction->getDescription(),
            'date' => $infraction->getDate()->format('Y-m-d'),
            'montantAmende' => $infraction->getMontantAmende(),
            'pointsPenalite' => $infraction->getPointsPenalite(),
            'pilote' => $infraction->getPilote()?->getId(),
            'ecurie' => $infraction->getEcurie()?->getId(),
        ], $infractions));
    }

    private function erreur(LoggerInterface $logger, string $message, int $code): JsonResponse
    {
        $logger->warning($message, ['code' => $code]);

        return $this->json(['error' => $message], $code);
    }
}
