<?php

declare(strict_types=1);

namespace App\Tests\Api\posteEtudiant;

use App\Entity\PosteEtudiant;
use App\Factory\EntrepriseFactory;
use App\Factory\PosteEtudiantFactory;
use App\Factory\PosteFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

class PosteEtudPatchCest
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

    public function anonymousUserForbiddenToPatchPosteEtudiant(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        UserFactory::createOne();
        PosteEtudiantFactory::createOne();
        $I->sendPatch('/api/poste_etudiants/1');
        $I->seeCurrentRouteIs('app_login');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserCanToPatchPosteEtudiant(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $user = UserFactory::createOne();
        PosteEtudiantFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendPatch('/api/poste_etudiants/1');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(PosteEtudiant::class, '/api/poste_etudiants/1');
        $I->seeResponseIsAnItem(self::expectedProperties());
    }
}
