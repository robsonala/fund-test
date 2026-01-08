<?php

namespace App\DataFixtures;

use App\Entity\FundsSync;
use DateTime;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class FundsFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $codes = ['BYW8RV9', 'BYW8RX1', 'BYW8VG2', 'BN0S2V9'];

        foreach ($codes as $code) {
            $fund = new FundsSync();
            $fund->setCode($code);
            $fund->setLastSync(new DateTime('1970-01-01 00:00:00'));

            $manager->persist($fund);
        }

        $manager->flush();
    }
}
