<?php

namespace App\Factory;

use App\Entity\PosteEtudiant;
use App\Repository\PosteEtudiantRepository;
use Zenstruck\Foundry\ModelFactory;
use Zenstruck\Foundry\Proxy;
use Zenstruck\Foundry\RepositoryProxy;

/**
 * @extends ModelFactory<PosteEtudiant>
 *
 * @method        PosteEtudiant|Proxy                     create(array|callable $attributes = [])
 * @method static PosteEtudiant|Proxy                     createOne(array $attributes = [])
 * @method static PosteEtudiant|Proxy                     find(object|array|mixed $criteria)
 * @method static PosteEtudiant|Proxy                     findOrCreate(array $attributes)
 * @method static PosteEtudiant|Proxy                     first(string $sortedField = 'id')
 * @method static PosteEtudiant|Proxy                     last(string $sortedField = 'id')
 * @method static PosteEtudiant|Proxy                     random(array $attributes = [])
 * @method static PosteEtudiant|Proxy                     randomOrCreate(array $attributes = [])
 * @method static PosteEtudiantRepository|RepositoryProxy repository()
 * @method static PosteEtudiant[]|Proxy[]                 all()
 * @method static PosteEtudiant[]|Proxy[]                 createMany(int $number, array|callable $attributes = [])
 * @method static PosteEtudiant[]|Proxy[]                 createSequence(iterable|callable $sequence)
 * @method static PosteEtudiant[]|Proxy[]                 findBy(array $attributes)
 * @method static PosteEtudiant[]|Proxy[]                 randomRange(int $min, int $max, array $attributes = [])
 * @method static PosteEtudiant[]|Proxy[]                 randomSet(int $number, array $attributes = [])
 */
final class PosteEtudiantFactory extends ModelFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    protected function getDefaults(): array
    {
        return [
            'cv' => file_get_contents(__DIR__.'/../../public/images/model-cv.jpg'),
            'postes' => PosteFactory::random(),
            'students' => UserFactory::random(),
            'statut' => 0,
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    protected function initialize(): self
    {
        return $this
            // ->afterInstantiate(function(PosteEtudiantFixtures $posteEtudiant): void {})
        ;
    }

    protected static function getClass(): string
    {
        return PosteEtudiant::class;
    }
}
