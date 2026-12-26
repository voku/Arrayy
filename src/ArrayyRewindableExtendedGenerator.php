<?php

declare(strict_types=1);

namespace Arrayy;

use Arrayy\Type\TypeInterface;

/**
 * @template   XKey of array-key
 * @template   X
 * @extends    ArrayyRewindableGenerator<XKey,X>
 *
 * @internal
 */
class ArrayyRewindableExtendedGenerator extends ArrayyRewindableGenerator
{
    /**
     * @var TypeInterface|null
     */
    private $type;

    /**
     * @param callable           $generatorConstructionFunction
     * @param callable|null      $onRewind
     * @param string             $class
     * @param TypeInterface|null $type                          <p>The type for new objects, if the class itself does
     *                                                          not know it.</p>
     */
    public function __construct(
        callable $generatorConstructionFunction,
        ?callable $onRewind = null,
        string $class = '',
        ?TypeInterface $type = null
    ) {
        $this->type = $type;

        parent::__construct(
            $generatorConstructionFunction,
            $onRewind,
            $class
        );
    }

    /**
     * Return the current element.
     *
     * @return mixed
     *
     * @see  http://php.net/manual/en/iterator.current.php
     * @see  Iterator::current
     *
     * @phpstan-return X
     */
    #[\ReturnTypeWillChange]
    public function current()
    {
        $value = $this->generator->current();

        if (\is_array($value)) {
            $class = $this->class;
            $value = $this->type === null
                ? $class::create($value, ArrayyIterator::class, false)
                : new $class($value, ArrayyIterator::class, false, $this->type);
        }

        return $value;
    }
}
