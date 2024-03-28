<?php

declare(strict_types=1);

namespace App\Tests\Api\posteEtudiant;

use App\Factory\EntrepriseFactory;
use App\Factory\PosteEtudiantFactory;
use App\Factory\PosteFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

class PosteEtudDeleteCest
{
    public function anonymousUserForbiddenToDeletePosteEtudiant(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        UserFactory::createOne();
        PosteEtudiantFactory::createOne();
        $I->sendDelete('/api/poste_etudiants/1');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserCanToDeletePosteEtudiant(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $user = UserFactory::createOne();
        PosteEtudiantFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendDelete('/api/poste_etudiants/1');
        $I->seeResponseCodeIsSuccessful();
    }
}
