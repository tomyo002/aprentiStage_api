<?php

declare(strict_types=1);

namespace App\Tests\Api\entreprise;

use App\Factory\EntrepriseFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class EntreprisePostCest
{
    public function anonymousUserForbiddenToPostEntreprise(ApiTester $I): void
    {
        $I->sendPost('/api/entreprises');
        $I->seeCurrentRouteIs('app_login');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserForbiddenToPostEntreprise(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendPost('/api/entreprises');
        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminCanPostEntreprise(ApiTester $I): void
    {
        $user = UserFactory::createOne(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($user->object());
        $data = [
            'name' => 'string',
            'address' => 'string',
        ];
        $I->sendPost('/api/entreprises', $data);
        $I->seeResponseCodeIsSuccessful();
    }
}
