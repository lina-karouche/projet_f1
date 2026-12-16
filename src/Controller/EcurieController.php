<?php

namespace App\Controller;

use App\Repository\EcurieRepository;
use App\Repository\PiloteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class EcurieController extends AbstractController
{
    #[Route('/api/ecuries/{ecurieId}/pilotes/{piloteId}', methods: ['PUT'])]
    public function modifierPilote(
        string $ecurieId,
        string $piloteId,
        Request $request,
        EcurieRepository $ecurieRepository,
        PiloteRepository $piloteRepository,
        EntityManagerInterface $em,
        ValidatorInterface $validator,
        LoggerInterface $logger,
    ): JsonResponse {
        if (!ctype_digit($ecurieId) || !ctype_digit($piloteId)) {
            return $this->erreur($logger, 'ecurieId et piloteId doivent être des entiers', 400);
        }

        $ecurie = $ecurieRepository->find($ecurieId);
        if (!$ecurie) {
            return $this->erreur($logger, 'Écurie introuvable', 404);
        }

        $pilote = $piloteRepository->find($piloteId);
        if (!$pilote || $pilote->getEcurie()->getId() !== $ecurie->getId()) {
            return $this->erreur($logger, 'Pilote introuvable dans cette écurie', 404);
        }

        $donnees = json_decode($request->getContent(), true) ?? [];

        if (array_key_exists('prenom', $donnees)) {
            $pilote->setPrenom($donnees['prenom']);
        }
        if (array_key_exists('nom', $donnees)) {
            $pilote->setNom($donnees['nom']);
        }
        if (array_key_exists('points', $donnees)) {
            $pilote->setPoints((int) $donnees['points']);
        }
        if (array_key_exists('dateDebutF1', $donnees)) {
            $pilote->setDateDebutF1(new \DateTime($donnees['dateDebutF1']));
        }
        if (array_key_exists('titulaire', $donnees)) {
            if ($donnees['titulaire'] && !$pilote->isTitulaire()) {
                $titulaires = $ecurie->getPilotes()->filter(fn ($p) => $p->isTitulaire());
                if (count($titulaires) >= 2) {
                    return $this->erreur($logger, 'Une écurie ne peut pas avoir plus de 2 pilotes titulaires', 400);
                }
            }
            $pilote->setTitulaire((bool) $donnees['titulaire']);
        }

        $erreurs = $validator->validate($pilote);
        if (count($erreurs) > 0) {
            $messages = [];
            foreach ($erreurs as $erreur) {
                $messages[] = $erreur->getMessage();
            }

            return $this->erreur($logger, implode(' ', $messages), 400);
        }

        $em->flush();

        return $this->json([
            'id' => $pilote->getId(),
            'prenom' => $pilote->getPrenom(),
            'nom' => $pilote->getNom(),
            'points' => $pilote->getPoints(),
            'dateDebutF1' => $pilote->getDateDebutF1()->format('Y-m-d'),
            'titulaire' => $pilote->isTitulaire(),
            'statut' => $pilote->getStatut(),
        ]);
    }

    private function erreur(LoggerInterface $logger, string $message, int $code): JsonResponse
    {
        $logger->warning($message, ['code' => $code]);

        return $this->json(['error' => $message], $code);
    }
}
