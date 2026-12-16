<?php

namespace App\Controller;

use App\Repository\PiloteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class PiloteController extends AbstractController
{
    #[Route('/api/pilotes/titulaires', methods: ['GET'])]
    public function titulaires(PiloteRepository $piloteRepository): JsonResponse
    {
        $pilotes = $piloteRepository->findBy(['titulaire' => true]);

        return $this->json(array_map(fn ($pilote) => [
            'id' => $pilote->getId(),
            'prenom' => $pilote->getPrenom(),
            'nom' => $pilote->getNom(),
            'points' => $pilote->getPoints(),
            'dateDebutF1' => $pilote->getDateDebutF1()->format('Y-m-d'),
            'statut' => $pilote->getStatut(),
            'ecurie' => [
                'id' => $pilote->getEcurie()->getId(),
                'nom' => $pilote->getEcurie()->getNom(),
            ],
        ], $pilotes));
    }
}
