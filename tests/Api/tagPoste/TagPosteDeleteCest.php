<?php

declare(strict_types=1);

namespace App\Tests\Api\tagPoste;

use App\Factory\EntrepriseFactory;
use App\Factory\PosteFactory;
use App\Factory\TagFactory;
use App\Factory\TagPosteFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class TagPosteDeleteCest
{
    public function anonymousUserForbiddenToDeleteTagPoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        TagFactory::createOne();
        TagPosteFactory::createOne();
        $I->sendDelete('/api/tag_postes/1');
        $I->seeCurrentRouteIs('app_login');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserForbiddenToDeleteTagPoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        TagFactory::createOne();
        TagPosteFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendDelete('/api/tag_postes/1');
        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminCanPatchTagPoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        TagFactory::createOne();
        TagPosteFactory::createOne();
        $user = UserFactory::createOne(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($user->object());
        $I->sendDelete('/api/tag_postes/1');
        $I->seeResponseCodeIsSuccessful();
    }
}
