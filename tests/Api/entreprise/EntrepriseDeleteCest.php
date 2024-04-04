<?php

declare(strict_types=1);

namespace App\Tests\Api\entreprise;

use App\Factory\EntrepriseFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class EntrepriseDeleteCest
{
    public function anonymousUserForbiddenToDeleteEntreprise(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        $I->sendDelete('/api/entreprises/1');
        $I->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function authenticatedUserForbiddenToDeleteEntreprise(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendDelete('/api/entreprises/1');
        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminCanDeleteEntreprise(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        $user = UserFactory::createOne(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($user->object());
        $I->sendDelete('/api/entreprises/1');
        $I->seeResponseCodeIsSuccessful();
    }
}
