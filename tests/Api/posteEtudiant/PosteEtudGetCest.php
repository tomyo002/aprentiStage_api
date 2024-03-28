<?php

declare(strict_types=1);

namespace App\Tests\Api\posteEtudiant;

use App\Entity\PosteEtudiant;
use App\Factory\EntrepriseFactory;
use App\Factory\PosteEtudiantFactory;
use App\Factory\PosteFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

class PosteEtudGetCest
{
    protected static function expectedProperties(): array
    {
        return [
            'id' => 'integer',
            'students' => 'string',
            'postes' => 'string',
            'statut' => 'string',
        ];
    }

    public function getPostesEtudiant(ApiTester $I): void
    {
        EntrepriseFactory::createMany(5);
        PosteFactory::createMany(5);
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        PosteEtudiantFactory::createOne();
        $I->sendGet('/api/poste_etudiants');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
    }

    public function getPosteEtudiantById(ApiTester $I): void
    {
        EntrepriseFactory::createMany(5);
        PosteFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        PosteEtudiantFactory::createOne();
        $I->sendGet('/api/poste_etudiants/1');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(PosteEtudiant::class, '/api/poste_etudiants/1');
        $I->seeResponseIsAnItem(self::expectedProperties());
    }
}
