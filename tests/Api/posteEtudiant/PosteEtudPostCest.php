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

}
