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

class TagPostePostCest
{
    public function anonymousUserForbiddenToPatchTagPoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        TagFactory::createOne();
        TagPosteFactory::createOne();
        $I->sendPost('/api/tag_postes');
        $I->seeCurrentRouteIs('app_login');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserForbiddenToPatchTagPoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        TagFactory::createOne();
        TagPosteFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendPost('/api/tag_postes');
        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function tagPosteUnicityTest(ApiTester $I)
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        TagFactory::createOne();
        $user = UserFactory::createOne(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($user->object());
        $data = [
            'poste' => '/api/postes/1',
            'tag' => '/api/tags/1',
            'value' => 5,
        ];
        $I->sendPost('/api/tag_postes', $data);

        $I->seeResponseCodeIsSuccessful();

        $I->sendPost('/api/tag_postes', $data);

        $I->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
    }
}
