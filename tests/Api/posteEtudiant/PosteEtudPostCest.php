<?php

declare(strict_types=1);

namespace App\Tests\Api\posteEtudiant;

use App\Factory\EntrepriseFactory;
use App\Factory\PosteFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

class PosteEtudPostCest
{
    public function anonymousUserForbiddenToPostPosteEtudiant(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $I->sendPost('/api/poste_etudiants');
        $I->seeCurrentRouteIs('app_login');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserCanToPostPosteEtudiant(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        $data = [
            'students' => '/api/users/1',
            'postes' => '/api/postes/1',
            'statut' => '0',
        ];
        $I->sendPost('/api/poste_etudiants', $data);
        $I->seeResponseCodeIsSuccessful();
    }
}
