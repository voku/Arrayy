<?php

declare(strict_types=1);

namespace Arrayy\tests\PHPStan;

use Arrayy\Arrayy;

use function Arrayy\create;

/**
 * The normal PHPDoc for editors must not change what PHPStan knows from its own tags.
 *
 * @param Arrayy<string, \DateTimeImmutable> $dates
 */
function elementsAndKeysKeepTheirTypes(Arrayy $dates): void
{
    \PHPStan\Testing\assertType('DateTimeImmutable|null', $dates->first());
    \PHPStan\Testing\assertType('DateTimeImmutable|null', $dates->last());
    \PHPStan\Testing\assertType('DateTimeImmutable|null', $dates->randomValue());
    \PHPStan\Testing\assertType('DateTimeImmutable|null', $dates->getRandomValue());
    \PHPStan\Testing\assertType('DateTimeImmutable|null', $dates->pop());
    \PHPStan\Testing\assertType('DateTimeImmutable|null', $dates->shift());
    \PHPStan\Testing\assertType('string|null', $dates->firstKey());
    \PHPStan\Testing\assertType('string|null', $dates->lastKey());
    \PHPStan\Testing\assertType('string|null', $dates->randomKey());
    \PHPStan\Testing\assertType('list<DateTimeImmutable>', $dates->toList());
    \PHPStan\Testing\assertType('array<string, DateTimeImmutable>', $dates->getAll());
}

/**
 * A callback may rely on the key type of the collection.
 *
 * @param Arrayy<string, int> $numbers
 */
function callbacksKeepTheKeyType(Arrayy $numbers): void
{
    $isTotal = static fn (int $value, string $key): bool => $key === 'total';

    \PHPStan\Testing\assertType('int|false', $numbers->find($isTotal));
    \PHPStan\Testing\assertType('string|false', $numbers->findKey($isTotal));
    $numbers->reject($isTotal);
    $numbers->validate($isTotal);

    foreach ($numbers->getIterator() as $key => $value) {
        \PHPStan\Testing\assertType('string', $key);
    }
}

/**
 * These methods wrap an array element in an Arrayy object. pop(), shift() and find() return the array itself.
 *
 * @param Arrayy<int, array{id: int, name: string}> $rows
 */
function arrayElementsAreWrapped(Arrayy $rows): void
{
    $row = "Arrayy\Arrayy<'id'|'name', int|string, array{id: int, name: string}>|null";

    \PHPStan\Testing\assertType($row, $rows->first());
    \PHPStan\Testing\assertType($row, $rows->last());
    \PHPStan\Testing\assertType($row, $rows->randomValue());
    \PHPStan\Testing\assertType($row, $rows->getRandomValue());
    \PHPStan\Testing\assertType('array{id: int, name: string}|null', $rows->pop());
    \PHPStan\Testing\assertType('array{id: int, name: string}|null', $rows->shift());
    \PHPStan\Testing\assertType('array{id: int, name: string}|false', $rows->find(static fn (array $row): bool => $row['id'] === 1));
}

/**
 * Elements that are never or not always an array keep the types they had before.
 *
 * @param Arrayy<int, mixed>                 $anything
 * @param Arrayy<int, array{id: int}|string> $mixedRows
 */
function otherElementsStayAsTheyAre(Arrayy $anything, Arrayy $mixedRows): void
{
    \PHPStan\Testing\assertType('null', create([])->first());
    \PHPStan\Testing\assertType('null', create([])->last());
    \PHPStan\Testing\assertType('mixed', $anything->first());
    \PHPStan\Testing\assertType("array{id: int}|Arrayy\Arrayy<'id', int, array{id: int}>|string|null", $mixedRows->first());
}

/**
 * An override without its own return tag inherits the tag of the parent and must not get an error for it.
 *
 * @extends Arrayy<int, \DateTimeImmutable>
 */
class DatesWithOverrides extends Arrayy
{
    public function first(): ?\DateTimeImmutable
    {
        return null;
    }

    public function last(): ?\DateTimeImmutable
    {
        return null;
    }

    public function randomValue(): ?\DateTimeImmutable
    {
        return null;
    }

    public function getRandomValue(): ?\DateTimeImmutable
    {
        return null;
    }
}

/**
 * The same in a final class, where PHPStan reads "static" as the class itself.
 *
 * @extends Arrayy<int, \DateTimeImmutable>
 */
final class FinalDatesWithOverrides extends Arrayy
{
    public function first(): ?\DateTimeImmutable
    {
        return null;
    }

    public function last(): ?\DateTimeImmutable
    {
        return null;
    }

    public function randomValue(): ?\DateTimeImmutable
    {
        return null;
    }

    public function getRandomValue(): ?\DateTimeImmutable
    {
        return null;
    }
}
