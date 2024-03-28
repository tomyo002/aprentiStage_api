<?php

namespace App\Factory;

use App\Entity\TagPoste;
use App\Repository\TagPosteRepository;
use Zenstruck\Foundry\ModelFactory;
use Zenstruck\Foundry\Proxy;
use Zenstruck\Foundry\RepositoryProxy;

/**
 * @extends ModelFactory<TagPoste>
 *
 * @method        TagPoste|Proxy                     create(array|callable $attributes = [])
 * @method static TagPoste|Proxy                     createOne(array $attributes = [])
 * @method static TagPoste|Proxy                     find(object|array|mixed $criteria)
 * @method static TagPoste|Proxy                     findOrCreate(array $attributes)
 * @method static TagPoste|Proxy                     first(string $sortedField = 'id')
 * @method static TagPoste|Proxy                     last(string $sortedField = 'id')
 * @method static TagPoste|Proxy                     random(array $attributes = [])
 * @method static TagPoste|Proxy                     randomOrCreate(array $attributes = [])
 * @method static TagPosteRepository|RepositoryProxy repository()
 * @method static TagPoste[]|Proxy[]                 all()
 * @method static TagPoste[]|Proxy[]                 createMany(int $number, array|callable $attributes = [])
 * @method static TagPoste[]|Proxy[]                 createSequence(iterable|callable $sequence)
 * @method static TagPoste[]|Proxy[]                 findBy(array $attributes)
 * @method static TagPoste[]|Proxy[]                 randomRange(int $min, int $max, array $attributes = [])
 * @method static TagPoste[]|Proxy[]                 randomSet(int $number, array $attributes = [])
 */
final class TagPosteFactory extends ModelFactory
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
            'poste' => PosteFactory::random(),
            'tag' => TagFactory::random(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    protected function initialize(): self
    {
        return $this
            // ->afterInstantiate(function(TagPoste $tagPoste): void {})
        ;
    }

    protected static function getClass(): string
    {
        return TagPoste::class;
    }
}
