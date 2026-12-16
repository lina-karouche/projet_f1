<?php

namespace App\Service;

use App\Entity\Pilote;

class SuspensionService
{
    public function verifierSuspension(Pilote $pilote): void
    {
        if ($pilote->getPoints() < 1) {
            $pilote->setStatut('suspendu');
        }
    }
}
