<?php

declare(strict_types=1);

namespace App\Tests\Api\tag;

use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class TagPostCest
{
    public function anonymousUserForbiddenToPostTag(ApiTester $I): void
    {
        $I->sendPost('/api/tags');
        $I->seeCurrentRouteIs('app_login');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserForbiddenToPostTag(ApiTester $I): void
    {
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendPost('/api/tags');
        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminCanPostTag(ApiTester $I): void
    {
        $user = UserFactory::createOne(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($user->object());
        $data = [
            'name' => 'php',
            'description' => 'test',
        ];
        $I->sendPost('/api/tags', $data);
        $I->seeResponseCodeIsSuccessful();
    }
}
