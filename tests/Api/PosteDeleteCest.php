<?php

declare(strict_types=1);

namespace App\Tests\Api;

use App\Factory\EntrepriseFactory;
use App\Factory\PosteFactory;
use App\Factory\TagFactory;
use App\Factory\TagPosteFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class PosteDeleteCest
{
    public function anonymousUserForbiddenToDeletePoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $I->sendDelete('/api/postes/1');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserForbiddenToDeletePoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendDelete('/api/postes/1');
        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminCanDeletePoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $user = UserFactory::createOne(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($user->object());
        $I->sendDelete('/api/postes/1');
        $I->seeResponseCodeIsSuccessful();
    }
}
