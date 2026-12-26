<?php

declare(strict_types=1);

namespace Arrayy\tests\Collection;

use Arrayy\Arrayy;
use Arrayy\ArrayyIterator;
use Arrayy\Collection\Collection;
use Arrayy\Type\DetectFirstValueTypeCollection;
use Arrayy\Type\InstanceCollection;
use Arrayy\Type\InstancesCollection;
use Arrayy\Type\IntArrayCollection;
use Arrayy\Type\StringCollection;
use PHPUnit\Framework\TestCase;

/**
 * Collections that get their type when they are created, and not from "getType()" of an own class.
 *
 * @internal
 */
final class TypeAtRuntimeTest extends TestCase
{
    /**
     * @return array<string, array{0: \Closure(Collection<array-key,mixed>): Arrayy, 1: array<mixed>}>
     */
    public static function methodProvider(): array
    {
        return [
            'filter'                 => [static fn ($c) => $c->filter(static fn ($v) => $v > 1), [1 => 2, 2 => 3]],
            'filter without a match' => [static fn ($c) => $c->filter(static fn ($v) => $v > 5), []],
            'map'                    => [static fn ($c) => $c->map(static fn ($v) => $v * 2), [2, 4, 6]],
            'filter and map'         => [static fn ($c) => $c->filter(static fn ($v) => $v > 1)->map(static fn ($v) => $v * 2), [1 => 4, 2 => 6]],
            'reject'                 => [static fn ($c) => $c->reject(static fn ($v) => $v > 1), [1]],
            'slice'                  => [static fn ($c) => $c->slice(1), [2, 3]],
            'getValues'              => [static fn ($c) => $c->getValues(), [1, 2, 3]],
            'stripEmpty'             => [static fn ($c) => $c->stripEmpty(), [1, 2, 3]],
            'reduce_dimension'       => [static fn ($c) => $c->reduce_dimension(), [1, 2, 3]],
            'mergeAppendNewIndex'    => [static fn ($c) => $c->mergeAppendNewIndex([4]), [1, 2, 3, 4]],
            'partition'              => [static fn ($c) => $c->partition(static fn ($v) => $v > 1)[0], [1 => 2, 2 => 3]],
            'appendToEachKey'        => [static fn ($c) => $c->appendToEachKey('k'), ['k0' => 1, 'k1' => 2, 'k2' => 3]],
        ];
    }

    /**
     * @dataProvider methodProvider
     *
     * @param \Closure(Collection<array-key,mixed>): Arrayy $method
     * @param array<mixed>                                  $expected
     */
    public function testResultKeepsTheType(\Closure $method, array $expected): void
    {
        foreach ([Collection::construct('int', [1, 2, 3]), new DetectFirstValueTypeCollection([1, 2, 3])] as $collection) {
            $result = $method($collection);

            static::assertInstanceOf(\get_class($collection), $result);
            static::assertSame($expected, $result->getArray());

            $result->add(9);
            static::assertSame(9, $result->last());
            static::assertSame([1, 2, 3], $collection->getArray());

            try {
                $result->add('text');
                static::fail('A text was added to a collection of numbers.');
            } catch (\TypeError $e) {
                static::assertStringContainsString('expected to be of type {int', $e->getMessage());
            }
        }
    }

    public function testInstanceCollections(): void
    {
        $first = new \ArrayObject([1]);
        $second = new \ArrayObject([2]);
        $collections = [
            new InstanceCollection([$first, $second], null, null, \ArrayObject::class),
            InstanceCollection::construct(\ArrayObject::class, [$first, $second]),
            new InstancesCollection([$first, $second], null, null, [\ArrayObject::class, \ArrayIterator::class]),
            InstancesCollection::construct([\ArrayObject::class, \ArrayIterator::class], [$first, $second]),
        ];

        foreach ($collections as $collection) {
            $result = $collection->filter(static fn ($object) => $object !== $first)->map(static fn ($object) => $object);
            static::assertInstanceOf(\get_class($collection), $result);
            static::assertSame([1 => $second], $result->getArray());
            static::assertSame([1 => $second, 2 => $first], $result->add($first)->getArray());

            try {
                $result->add(new \stdClass());
                static::fail('An object of another class was added.');
            } catch (\TypeError $e) {
                static::assertStringContainsString('expected to be of type {ArrayObject', $e->getMessage());
            }
        }
    }

    /**
     * @return array<string, array{0: \Closure(Arrayy): Arrayy}>
     */
    public static function partsProvider(): array
    {
        return [
            'chunk'            => [static fn ($c) => $c->chunk(2)],
            'chunk, not lazy'  => [static fn ($c) => $c->chunk(2)->getValues()],
            'chunk and filter' => [static fn ($c) => $c->chunk(2)->filter(static fn () => true)],
            'split'            => [static fn ($c) => $c->split(2)],
            'group'            => [static fn ($c) => $c->group(static fn ($object) => \count($object) > 1 ? 1 : 0)],
        ];
    }

    /**
     * @dataProvider partsProvider
     *
     * @param \Closure(Arrayy): Arrayy $method
     */
    public function testForeachKeepsTheTypeOfTheParts(\Closure $method): void
    {
        $objects = [new \ArrayObject([1]), new \ArrayObject([2]), new \ArrayObject([3, 4])];
        $collections = [
            Collection::construct(\ArrayObject::class, $objects),
            InstanceCollection::construct(\ArrayObject::class, $objects),
            InstancesCollection::construct([\ArrayObject::class, \ArrayIterator::class], $objects),
            new DetectFirstValueTypeCollection($objects),
        ];

        foreach ($collections as $collection) {
            $parts = $method($collection);

            foreach ([$parts, $parts->getIterator(), $parts->getBackwardsGenerator()] as $iterable) {
                $all = [];
                foreach ($iterable as $part) {
                    static::assertInstanceOf(\get_class($collection), $part);
                    $all[] = $part->getArray();
                    static::assertSame($objects[0], $part->add($objects[0])->last());

                    try {
                        $part->add(new \stdClass());
                        static::fail('An object of another class was added.');
                    } catch (\TypeError $e) {
                        static::assertStringContainsString('expected to be of type {ArrayObject', $e->getMessage());
                    }
                }

                static::assertCount(2, $all);
                static::assertCount(3, \array_merge(...$all));
            }
        }
    }

    public function testIteratorKeepsTheType(): void
    {
        $parts = Collection::construct('int', [1, 2, 3])->chunk(2)->getValues();

        foreach ([$parts->getIterator(), \unserialize(\serialize($parts->getIterator()))] as $iterator) {
            static::assertInstanceOf(ArrayyIterator::class, $iterator);
            static::assertSame([1, 2, 4], $iterator->offsetGet(0)->add(4)->getArray());
            static::assertSame([[1, 2], [3]], \array_map(static fn ($part) => $part->getArray(), \iterator_to_array($iterator)));
        }
    }

    public function testDetectFirstValueTypeCollection(): void
    {
        $collection = new DetectFirstValueTypeCollection([1, 2]);

        // The type comes from the first value of the result ...
        $names = $collection->map(static fn ($value) => 'number ' . $value);
        static::assertSame(['number 1', 'number 2', 'x'], $names->add('x')->getArray());

        // ... and an empty result has the type from before.
        static::assertSame([3], $collection->filter(static fn () => false)->add(3)->getArray());
        static::assertSame([3], $collection->filter(static fn () => false)->invoke('strval')->add(3)->getArray());
    }

    public function testDataFromAnIterator(): void
    {
        $create = static function (array $entries): \Generator {
            foreach ($entries as [$key, $value]) {
                yield $key => $value;
            }
        };
        $entries = [['a', 1], ['b', 2], [null, 3], ['c', 4]];

        static::assertSame([1, 2], Collection::construct('int', $create([[0, 1], [1, 2]]))->getArray());
        static::assertSame([1, 2], Collection::construct('int', new \ArrayIterator([1, 2]))->getArray());
        static::assertSame(['a' => 1, 'b' => 2, 'c' => 4], Collection::construct('int', new \NoRewindIterator($create($entries)))->getArray());

        // The same key again, also as a part of a path.
        $entries = [['a.b', 1], ['a', ['b' => 2]], ['a.b', 3], ['c', 4], ['c', 5]];
        static::assertSame(['a' => ['b' => 3], 'c' => 5], (new Arrayy(new \NoRewindIterator($create($entries))))->getArray());

        $subclass = new class(new \NoRewindIterator($create([['a.b', 1], ['a/b', 2], ['a/b', 3]]))) extends Arrayy {
            protected $pathSeparator = '/';
        };
        static::assertSame(['a.b' => 1, 'a' => ['b' => 3]], $subclass->getArray());

        foreach ([$create([[0, 1], [1, 'x']]), new \ArrayIterator([1, 'x'])] as $data) {
            try {
                Collection::construct('int', $data);
                static::fail('A text was added to a collection of numbers.');
            } catch (\TypeError $e) {
                static::assertStringContainsString('expected to be of type {int}', $e->getMessage());
            }
        }

        $this->expectException(\TypeError::class);
        static::assertCount(0, new StringCollection(new \NoRewindIterator($create([['a.b', 1]]))));
    }

    public function testFilterByInACollectionOfArrays(): void
    {
        $data = [['name' => 'a', 'tags' => ['x' => 1]], ['name' => 'b', 'tags' => ['x' => 2]]];

        static::assertSame([$data[1]], Collection::construct('array', $data)->filterBy('name', 'b')->getArray());
        static::assertSame([['x' => 2]], (new IntArrayCollection([['x' => 1], ['x' => 2]]))->filterBy('x', 2)->getArray());
    }

    public function testExchangeArray(): void
    {
        $collection = Collection::construct('int', [1]);
        static::assertSame([2, 3], $collection->exchangeArray(new \ArrayIterator([2, 3])));
        static::assertSame([4], $collection->exchangeArray((static function () {
            yield 4;
        })()));

        $this->expectException(\TypeError::class);
        $collection->exchangeArray(new \ArrayIterator(['text']));
    }

    /**
     * The last parameter of an own constructor can be something else than the type.
     */
    public function testOwnConstructorAndOwnCreate(): void
    {
        $withLabel = new class([1, 2, 3]) extends Collection {
            /** @var mixed */
            public $label;

            /**
             * @param mixed $data
             * @param mixed $label
             */
            public function __construct($data = [], ?string $iteratorClass = null, ?bool $check = null, $label = 'numbers')
            {
                $this->label = $label;
                parent::__construct($data, $iteratorClass, $check, self::convertIntoTypeCheckArray('int'));
            }
        };
        $result = $withLabel->filter(static fn ($value) => $value > 1);
        static::assertSame('numbers', $result->label);
        static::assertSame([1 => 2, 2 => 3, 3 => 4], $result->add(4)->getArray());

        $class = new class() extends Collection {
            /** @var string */
            public $createdBy = '';

            public static function create($data = [], string $iteratorClass = ArrayyIterator::class, bool $checkPropertiesInConstructor = true)
            {
                $return = parent::create($data, $iteratorClass, $checkPropertiesInConstructor);
                $return->createdBy = 'own create()';

                return $return;
            }
        };
        static::assertSame('own create()', $class::construct('int', [1, 2])->filter()->createdBy);
    }

    public function testOwnClassThatExtendsCollection(): void
    {
        $collection = new StdBaseClassCollection([new \stdClass(), new \stdClass()]);
        $result = $collection->filter(static fn () => false);

        static::assertInstanceOf(StdBaseClassCollection::class, $result);
        static::assertCount(1, $result->add(new \stdClass()));
    }
}
