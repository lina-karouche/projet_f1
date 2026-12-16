<?php

namespace App\DataFixtures;

use App\Entity\Ecurie;
use App\Entity\Moteur;
use App\Entity\Pilote;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class Fixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $donnees = [
            [
                'ecurie' => 'Ferrari',
                'moteur' => 'Ferrari',
                'pilotes' => [
                    ['Charles', 'Leclerc', true, '2019-01-01'],
                    ['Carlos', 'Sainz', true, '2015-01-01'],
                    ['Oliver', 'Bearman', false, '2024-01-01'],
                ],
            ],
            [
                'ecurie' => 'Mercedes',
                'moteur' => 'Mercedes',
                'pilotes' => [
                    ['Lewis', 'Hamilton', true, '2007-01-01'],
                    ['George', 'Russell', true, '2019-01-01'],
                    ['Mick', 'Schumacher', false, '2021-01-01'],
                ],
            ],
            [
                'ecurie' => 'Red Bull Racing',
                'moteur' => 'Honda',
                'pilotes' => [
                    ['Max', 'Verstappen', true, '2015-01-01'],
                    ['Sergio', 'Perez', true, '2011-01-01'],
                    ['Liam', 'Lawson', false, '2023-01-01'],
                ],
            ],
            [
                'ecurie' => 'McLaren',
                'moteur' => 'Mercedes',
                'pilotes' => [
                    ['Lando', 'Norris', true, '2019-01-01'],
                    ['Oscar', 'Piastri', true, '2023-01-01'],
                    ['Pato', 'OWard', false, '2024-01-01'],
                ],
            ],
            [
                'ecurie' => 'Alpine',
                'moteur' => 'Renault',
                'pilotes' => [
                    ['Pierre', 'Gasly', true, '2017-01-01'],
                    ['Esteban', 'Ocon', true, '2016-01-01'],
                    ['Jack', 'Doohan', false, '2024-01-01'],
                ],
            ],
        ];

        foreach ($donnees as $equipe) {
            $moteur = new Moteur();
            $moteur->setMarque($equipe['moteur']);
            $manager->persist($moteur);

            $ecurie = new Ecurie();
            $ecurie->setNom($equipe['ecurie']);
            $ecurie->setMoteur($moteur);
            $manager->persist($ecurie);

            foreach ($equipe['pilotes'] as [$prenom, $nom, $titulaire, $dateDebut]) {
                $pilote = new Pilote();
                $pilote->setPrenom($prenom);
                $pilote->setNom($nom);
                $pilote->setTitulaire($titulaire);
                $pilote->setDateDebutF1(new \DateTime($dateDebut));
                $pilote->setEcurie($ecurie);
                $manager->persist($pilote);
            }
        }

        $manager->flush();
    }
}
