<?php

namespace App\DataFixtures;

use App\Factory\TagPosteFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class TagPosteFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        TagPosteFactory::createMany(20);
    }

    public function getDependencies(): array
    {
        return [
            TagFixtures::class,
            PosteFixtures::class,
        ];
    }
}
