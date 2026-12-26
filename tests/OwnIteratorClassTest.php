<?php

declare(strict_types=1);

namespace Arrayy\tests;

use Arrayy\Arrayy;
use Arrayy\ArrayyIterator;
use Arrayy\Collection\Collection;
use Arrayy\Type\IntArrayCollection;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class OwnIteratorClassTest extends TestCase
{
    /**
     * @return array<string, array{0: class-string<ArrayyIterator<array-key,mixed>>}>
     */
    public static function iteratorProvider(): array
    {
        $withoutConstructor = new class() extends ArrayyIterator {
        };

        $withOwnConstructor = new class([], true) extends ArrayyIterator {
            /** @var mixed */
            public $option;

            /**
             * @param array<array-key,mixed> $array
             * @param mixed                  $option
             */
            public function __construct(array $array, $option = 'default')
            {
                $this->option = $option;
                parent::__construct($array);
            }
        };

        $withoutParentConstructor = new class([]) extends ArrayyIterator {
            /**
             * @param array<array-key,mixed> $array
             */
            public function __construct(array $array)
            {
                \ArrayIterator::__construct($array);
            }
        };

        return [
            'no constructor'             => [\get_class($withoutConstructor)],
            'own constructor'            => [\get_class($withOwnConstructor)],
            'without parent constructor' => [\get_class($withoutParentConstructor)],
        ];
    }

    /**
     * @dataProvider iteratorProvider
     *
     * @param class-string<ArrayyIterator<array-key,mixed>> $iteratorClass
     */
    public function testNestedArrays(string $iteratorClass): void
    {
        $arrayy = new Arrayy(['a' => [1, [2]], 'b' => 3], $iteratorClass);
        static::assertInstanceOf($iteratorClass, $arrayy->getIterator());

        $values = \iterator_to_array($arrayy);
        static::assertSame(['a', 'b'], \array_keys($values));
        static::assertSame(3, $values['b']);
        static::assertSame(Arrayy::class, \get_class($values['a']));
        static::assertSame([1, [2]], $values['a']->getArray());
        static::assertSame([1, [2]], $arrayy->getIterator()->offsetGet('a')->getArray());

        // The nested object uses the own iterator class too.
        static::assertInstanceOf($iteratorClass, $values['a']->getIterator());
        static::assertSame([2], \iterator_to_array($values['a'])[1]->getArray());
    }

    /**
     * @dataProvider iteratorProvider
     *
     * @param class-string<ArrayyIterator<array-key,mixed>> $iteratorClass
     */
    public function testNestedArraysInACollection(string $iteratorClass): void
    {
        foreach (new IntArrayCollection([[1], [2]], $iteratorClass) as $part) {
            static::assertInstanceOf(IntArrayCollection::class, $part);
            static::assertCount(1, $part);
        }

        // A type that is only given at runtime.
        $type = Collection::construct('int')->getType();
        $parts = (new Collection([1, 2, 3], $iteratorClass, null, $type))->chunk(2)->getValues();
        static::assertInstanceOf($iteratorClass, $parts->getIterator());

        $result = [];
        foreach ($parts as $part) {
            $result[] = $part->add(4)->getArray();
        }
        static::assertSame([[1, 2, 4], [3, 4]], $result);
    }

    public function testClassFromTheIteratorIsKept(): void
    {
        $iterator = new class([]) extends ArrayyIterator {
            /**
             * @param array<array-key,mixed> $array
             */
            public function __construct(array $array)
            {
                parent::__construct($array, 0, IntArrayCollection::class);
            }
        };

        foreach (new Arrayy([[1], [2]], \get_class($iterator)) as $value) {
            static::assertInstanceOf(IntArrayCollection::class, $value);
        }
    }

    public function testIteratorWithoutAClass(): void
    {
        $iterator = new ArrayyIterator([[1], 2]);

        static::assertSame(Arrayy::class, \get_class($iterator->current()));
        static::assertSame([1], $iterator->offsetGet(0)->getArray());
        static::assertSame(2, $iterator->offsetGet(1));
    }
}
