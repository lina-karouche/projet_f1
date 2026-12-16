<?php

namespace App\DataFixtures;

use App\Entity\Infraction;
use App\Repository\EcurieRepository;
use App\Repository\PiloteRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class InfractionFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(
        private PiloteRepository $piloteRepository,
        private EcurieRepository $ecurieRepository,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $verstappen = $this->piloteRepository->findOneBy(['nom' => 'Verstappen']);
        $leclerc = $this->piloteRepository->findOneBy(['nom' => 'Leclerc']);
        $sainz = $this->piloteRepository->findOneBy(['nom' => 'Sainz']);
        $ferrari = $this->ecurieRepository->findOneBy(['nom' => 'Ferrari']);
        $redBull = $this->ecurieRepository->findOneBy(['nom' => 'Red Bull Racing']);

        $infractions = [
            ['Monaco', 'Exces de vitesse dans les stands', '2024-05-26', null, 2, $verstappen, null],
            ['Silverstone', 'Non respect des limites de piste', '2024-07-07', null, 1, $leclerc, null],
            ['Monza', 'Depassement du plafond budgetaire', '2024-09-01', 50000, null, null, $ferrari],
            ['Spa', 'Comportement dangereux en piste', '2024-08-25', 10000, 2, $sainz, null],
            ['Bahrein', 'Piece technique non conforme', '2024-03-02', 25000, null, null, $redBull],
        ];

        foreach ($infractions as [$course, $description, $date, $amende, $points, $pilote, $ecurie]) {
            $infraction = new Infraction();
            $infraction->setNomCourse($course);
            $infraction->setDescription($description);
            $infraction->setDate(new \DateTime($date));
            $infraction->setMontantAmende($amende);
            $infraction->setPointsPenalite($points);
            $infraction->setPilote($pilote);
            $infraction->setEcurie($ecurie);
            $manager->persist($infraction);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [Fixtures::class];
    }
}
