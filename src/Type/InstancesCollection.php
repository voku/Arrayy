<?php

declare(strict_types=1);

namespace Arrayy\Type;

use Arrayy\ArrayyIterator;
use Arrayy\Collection\Collection;
use Arrayy\TypeCheck\TypeCheckArray;
use Arrayy\TypeCheck\TypeCheckInterface;

/**
 * @template TKey of array-key
 * @template T of object
 * @extends Collection<TKey,T>
 */
final class InstancesCollection extends Collection implements TypeInterface
{
    /**
     * @param mixed                        $data                         <p>The objects.</p>
     * @param string|null                  $iteratorClass
     * @param bool|null                    $checkPropertiesInConstructor
     * @param string[]|TypeCheckArray|null $classNames
     *
     * @phpstan-param array<array-key,T>|array<TKey,T>|\Arrayy\Arrayy<TKey,T,array<TKey,T>> $data
     * @phpstan-param class-string<\Arrayy\ArrayyIterator<TKey,T>>|null $iteratorClass
     * @phpstan-param array<class-string<T>>|TypeCheckArray<array-key,TypeCheckInterface>|null $classNames
     */
    public function __construct(
        $data = [],
        ?string $iteratorClass = null,
        ?bool $checkPropertiesInConstructor = null,
        $classNames = null
    ) {
        // fallback
        if ($iteratorClass === null) {
            $iteratorClass = ArrayyIterator::class;
        }
        if ($checkPropertiesInConstructor === null) {
            $checkPropertiesInConstructor = true;
        }

        parent::__construct(
            $data,
            $iteratorClass,
            $checkPropertiesInConstructor,
            self::convertIntoTypeCheckArray($classNames)
        );
    }
}
