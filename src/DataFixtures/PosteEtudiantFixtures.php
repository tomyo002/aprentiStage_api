<?php

namespace App\DataFixtures;

use App\Factory\PosteEtudiantFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class PosteEtudiantFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        PosteEtudiantFactory::createMany(10);
    }

    public function getDependencies()
    {
        return [
            PosteFixtures::class,
            UserFixtures::class,
        ];
    }
}
