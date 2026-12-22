<?php

declare(strict_types=1);

namespace Arrayy\tests\PHPStan;

use Arrayy\Arrayy;

/**
 * Existing consumers can still extend Arrayy with two type arguments.
 *
 * @extends Arrayy<int, string>
 */
final class LegacyTwoParameterArrayy extends Arrayy
{
    /**
     * @param array<int, string> $data
     */
    public function __construct(array $data)
    {
        parent::__construct($data);
    }
}

/**
 * Existing consumers can still use two-argument Arrayy parameter types.
 *
 * @param Arrayy<int, string> $arrayy
 */
function assertLegacyTwoArgumentArrayy(Arrayy $arrayy): void
{
    \PHPStan\Testing\assertType('string|null', $arrayy[0]);
}

/**
 * The three-argument array-shape form must keep its precise offset type.
 *
 * @param Arrayy<key-of<T>, value-of<T>, T> $arrayy
 *
 * @template T of array{id: int, name: string}
 */
function assertExplicitArrayShapeArrayy(Arrayy $arrayy): void
{
    \PHPStan\Testing\assertType('int|null', $arrayy['id']);
}

/**
 * A nested array offset is wrapped as Arrayy without losing the inner shape.
 *
 * @param Arrayy<'outer', array{id: int}, array{outer: array{id: int}}> $arrayy
 */
function assertNestedArrayyOffset(Arrayy $arrayy): void
{
    $nested = $arrayy['outer'];
    \PHPStan\Testing\assertType("Arrayy\\Arrayy<'id', int, array{id: int}>|null", $nested);

    if ($nested !== null) {
        \PHPStan\Testing\assertType('int|null', $nested['id']);
    }
}

/**
 * A subclass can pass its own template on with two type arguments.
 *
 * @template TObject of object
 * @extends Arrayy<array-key, TObject>
 */
class LegacyObjectArrayy extends Arrayy
{
}

/**
 * Subclasses with two type arguments keep the type of their elements.
 *
 * @param LegacyObjectArrayy<\DateTimeImmutable> $dates
 */
function assertLegacySubclasses(LegacyTwoParameterArrayy $strings, LegacyObjectArrayy $dates): void
{
    \PHPStan\Testing\assertType('string|null', $strings[0]);
    \PHPStan\Testing\assertType('DateTimeImmutable|null', $dates['now']);

    assertLegacyTwoArgumentArrayy($strings);
}

/**
 * A third type argument that matches the first two is accepted.
 *
 * @param Arrayy<'id'|'name', int|string, array{id: int, name: string}> $user
 */
function assertMatchingArguments(Arrayy $user): void
{
    \PHPStan\Testing\assertType('int|null', $user['id']);
    \PHPStan\Testing\assertType('string|null', $user['name']);
}
