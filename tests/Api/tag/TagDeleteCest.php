<?php

declare(strict_types=1);

namespace App\Tests\Api\tag;

use App\Factory\TagFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class TagDeleteCest
{
    public function anonymousUserForbiddenToDeleteTag(ApiTester $I): void
    {
        TagFactory::createOne();
        $I->sendDelete('/api/tags/1');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserForbiddenToDeleteTag(ApiTester $I): void
    {
        TagFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendDelete('/api/tags/1');
        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminCanDeleteTag(ApiTester $I): void
    {
        TagFactory::createOne();
        $user = UserFactory::createOne(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($user->object());
        $I->sendDelete('/api/tags/1');
        $I->seeResponseCodeIsSuccessful();
    }
}
