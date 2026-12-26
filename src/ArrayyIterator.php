<?php

declare(strict_types=1);

namespace Arrayy;

use Arrayy\Type\TypeInterface;

/**
 * @template TKey of array-key
 * @template T
 * @extends \ArrayIterator<TKey,T>
 */
class ArrayyIterator extends \ArrayIterator
{
    /**
     * @var string
     *
     * @phpstan-var string|class-string<\Arrayy\Arrayy<TKey,T,array<TKey,T>>>
     */
    private $class;

    /**
     * @var TypeInterface|null
     */
    private $type;

    /**
     * @param array<int|string,mixed> $array
     * @param int                     $flags
     * @param string                  $class
     * @param TypeInterface|null      $type  <p>The type for new objects, if the class itself does not know it.</p>
     *
     * @phpstan-param array<TKey,T> $array
     */
    public function __construct(array $array = [], int $flags = 0, string $class = '', ?TypeInterface $type = null)
    {
        $this->class = $class;
        $this->type = $type;

        parent::__construct($array, $flags);
    }

    /**
     * Set the class for nested arrays, if the constructor did not get it: an own iterator class can have another
     * constructor.
     *
     * @param string             $class
     * @param TypeInterface|null $type
     *
     * @return void
     *
     * @internal
     */
    public function internalSetClassIfMissing(string $class, ?TypeInterface $type): void
    {
        if (!$this->class) {
            $this->class = $class;
            $this->type = $type;
        }
    }

    /**
     * @return Arrayy|mixed will return a "Arrayy"-object instead of an array
     */
    #[\ReturnTypeWillChange]
    public function current()
    {
        $value = parent::current();

        if (\is_array($value)) {
            $value = $this->createObject($value);
        }

        return $value;
    }

    /**
     * @param string $offset
     *
     * @return Arrayy|mixed
     *                      <p>Will return a "Arrayy"-object instead of an array.</p>
     *
     * @phpstan-param TKey $offset
     * @param-return Arrayy<TKey,T,array<TKey,T>>|mixed
     */
    #[\ReturnTypeWillChange]
    public function offsetGet($offset)
    {
        $value = parent::offsetGet($offset);

        if (\is_array($value)) {
            $value = $this->createObject($value);
        }

        return $value;
    }

    /**
     * @param array<array-key,mixed> $value
     *
     * @return Arrayy<array-key,mixed,array<array-key,mixed>>
     */
    private function createObject(array $value): Arrayy
    {
        $class = $this->class ?: Arrayy::class;

        return $this->type === null
            ? $class::create($value, static::class, false)
            : new $class($value, static::class, false, $this->type);
    }
}
