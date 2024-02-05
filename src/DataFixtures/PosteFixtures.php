<?php

namespace App\DataFixtures;

use App\Factory\PosteFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PosteFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        PosteFactory::createMany(30, function () {
            $file_content = file_get_contents(__DIR__.'/data/posts_descriptions.json');
            $data = json_decode($file_content, true);

            return [
                'description' => $data[random_int(0, count($data) - 1)]['description'],
            ];
        });
    }
}
