<?php

namespace Arrayy\tests;

use Arrayy\Arrayy;
use Arrayy\Arrayy as A;

/**
 * @internal
 */
final class ArrayyTest extends \PHPUnit\Framework\TestCase
{
    const TYPE_ASSOC = 'assoc';

    const TYPE_EMPTY = 'empty';

    const TYPE_MIXED = 'mixed';

    const TYPE_NUMERIC = 'numeric';

    /**
     * @return array
     */
    public function appendProvider(): array
    {
        return [
            [[], ['foo'], 'foo'],
            [[0 => false], [false, true], true],
            [[0 => true], [true, false], false],
            [[0 => -9], [0 => -9, 1 => -6], -6],
            [[0 => -9, 1 => 1, 2 => 2], [0 => -9, 1 => 1, 2 => 2, 3 => 3], 3],
            [[0 => 1.18, 1 => 1.5], [0 => 1.18, 1 => 1.5, 2 => 1.2], 1.2],
            [['fòô' => 'bàř'], ['fòô' => 'bàř', 0 => 'foo'], 'foo'],
            [
                [3 => 'string', 'foo', 'lall'],
                [
                    3 => 'string',
                    4 => 'foo',
                    5 => 'lall',
                    6 => 'foobar',
                ],
                'foobar',
            ],
        ];
    }

    /**
     * @return array
     */
    public function appendToEachKeyProvider(): array
    {
        $a = new \stdClass();
        $a->x = 42;

        $b = new \stdClass();
        $b->y = 42;

        $c = new \stdClass();
        $c->x = 43;

        return [
            [[], []],
            [[0 => false], ['foo_0' => false]],
            [[0 => true], ['foo_0' => true]],
            [[0 => -9, 1 => -9], ['foo_0' => -9, 'foo_1' => -9]],
            [[0 => -9, 1 => 1, 2 => 2], ['foo_0' => -9, 'foo_1' => 1, 'foo_2' => 2]],
            [[0 => 1.18, 1 => 1.5], ['foo_0' => 1.18, 'foo_1' => 1.5]],
            [['lall' => 'foo'], ['foo_lall' => 'foo']],
            [
                [
                    3 => 'string',
                    4 => 'foo',
                    5 => 'lall',
                    6 => 'foo',
                ],
                [
                    'foo_3' => 'string',
                    'foo_4' => 'foo',
                    'foo_5' => 'lall',
                    'foo_6' => 'foo',
                ],
            ],
            [
                [
                    2 => 1,
                    3 => 2,
                    4 => 2,
                ],
                [
                    'foo_2' => 1,
                    'foo_3' => 2,
                    'foo_4' => 2,
                ],
            ],
            [
                [
                    $a,
                    $a,
                    $b,
                    $b,
                    $c,
                    $c,
                ],
                [
                    'foo_0' => $a,
                    'foo_1' => $a,
                    'foo_2' => $b,
                    'foo_3' => $b,
                    'foo_4' => $c,
                    'foo_5' => $c,
                ],
            ],
        ];
    }

    /**
     * @return array
     */
    public function appendToEachValueProvider(): array
    {
        $a = new \stdClass();
        $a->x = 42;

        $b = new \stdClass();
        $b->y = 42;

        $c = new \stdClass();
        $c->x = 43;

        return [
            [[], []],
            [[0 => false], [0 => 'foo_']],
            [[0 => true], [0 => 'foo_1']],
            [[0 => -9, 1 => -9], [0 => 'foo_-9', 1 => 'foo_-9']],
            [[0 => -9, 1 => 1, 2 => 2], [0 => 'foo_-9', 1 => 'foo_1', 2 => 'foo_2']],
            [[0 => 1.18, 1 => 1.5], [0 => 'foo_1.18', 1 => 'foo_1.5']],
            [['lall' => 'foo'], ['lall' => 'foo_foo']],
            [
                [
                    3 => 'string',
                    4 => 'foo',
                    5 => 'lall',
                    6 => 'foo',
                ],
                [
                    3 => 'foo_string',
                    4 => 'foo_foo',
                    5 => 'foo_lall',
                    6 => 'foo_foo',
                ],
            ],
            [
                [
                    2 => 1,
                    3 => 2,
                    4 => 2,
                ],
                [
                    2 => 'foo_1',
                    3 => 'foo_2',
                    4 => 'foo_2',
                ],
            ],
            [
                [
                    $a,
                    $a,
                    $b,
                    $b,
                    $c,
                    $c,
                ],
                [
                    $a,
                    $a,
                    $b,
                    $b,
                    $c,
                    $c,
                ],
            ],
        ];
    }

    /**
     * Asserts that a variable is of a Arrayy instance.
     *
     * @param mixed $actual
     */
    public static function assertArrayy($actual): void
    {
        /** @noinspection PhpUnnecessaryFullyQualifiedNameInspection */
        static::assertInstanceOf(\Arrayy\Arrayy::class, $actual);
    }

    /**
     * @return array
     */
    public function averageProvider(): array
    {
        return [
            [[], null, 0],
            [[], 0.0, 0],
            [[0 => false], false, 0.0],
            [[0 => true], true, 1.0],
            [[0 => -9, -8, -7], 1, -8.0],
            [[0 => -9, -8, -7, 1.32], 2, -5.67],
            [[1.18], 1, 1.2],
            [[1.18, 1.89], 1, 1.5],
            [['string', 'foo'], 1, 0.0],
            [['string', 'foo123'], 'foo', 0.0],
        ];
    }

    /**
     * @return array
     */
    public function cleanProvider(): array
    {
        // breaking-change from PHP8
        // -> Implement the negative_array_index RFC: https://github.com/php/php-src/commit/6732028273b109cb342387ab5580c367f629d0ac
        if (\PHP_VERSION_ID >= 80000) {
            return [
                [[], []],
                [[null, false], []],
                [[0 => true], [0 => true]],
                [[0 => -9, 0], [0 => -9]],
                [[-8 => -9, 1, 2 => false], [-8 => -9, -7 => 1]],
                [[0 => 1.18, 1 => false], [0 => 1.18]],
                [['foo' => false, 'foo', 'lall'], ['foo', 'lall']],
            ];
        }

        return [
            [[], []],
            [[null, false], []],
            [[0 => true], [0 => true]],
            [[0 => -9, 0], [0 => -9]],
            [[-8 => -9, 1, 2 => false], [-8 => -9, 0 => 1]],
            [[0 => 1.18, 1 => false], [0 => 1.18]],
            [['foo' => false, 'foo', 'lall'], ['foo', 'lall']],
        ];
    }

    /**
     * @return array
     */
    public function containsCaseInsensitiveProvider(): array
    {
        return [
            [[], null, false],
            [[], false, false],
            [[0 => false], false, true],
            [[0 => true], true, true],
            [[0 => -9], -9, true],
            [[1.18], 1.18, true],
            [[1.18], 1.17, false],
            [['string', '💩'], '💩', true],
            [[' ', 'É'], 'é', true],
            [['string', 'foo'], 'foo', true],
            [['string', 'Foo'], 'foo', true],
            [['string', 'foo123'], 'foo', false],
            [['String', 'foo123'], 'foo', false],
        ];
    }

    /**
     * @return array
     */
    public function containsCaseInsensitiveProviderRecursive(): array
    {
        return [
            [[], null, false],
            [[], false, false],
            [[0 => false], false, true],
            [[0 => true], true, true],
            [[0 => [-9]], -9, true],
            [[1.18], 1.18, true],
            [[[1.18]], 1.17, false],
            [['string', ['💩']], '💩', true],
            [[' ', ['É']], 'é', true],
            [['string', 'foo'], 'foo', true],
            [['string', 'Foo', ['lall']], 'foo', true],
            [['string', 'foo123'], 'foo', false],
            [['String', ['foo123']], 'foo', false],
        ];
    }

    /**
     * @return array
     */
    public function containsOnlyProvider(): array
    {
        return [
            [[], null, false],
            [[], false, false],
            [[0 => false], false, true],
            [[0 => true], true, true],
            [[0 => -9], -9, true],
            [[1.18], 1.18, true],
            [[1.18], 1.17, false],
            [['string', 'foo'], 'foo', false],
            [['foo', 'foo'], 'foo', true],
            [['string', 'foo123'], 'foo', false],
        ];
    }

    /**
     * @return array
     */
    public function containsProvider(): array
    {
        return [
            [[], null, false],
            [[], false, false],
            [[0 => false], false, true],
            [[0 => true], true, true],
            [[0 => -9], -9, true],
            [[1.18], 1.18, true],
            [[1.18], 1.17, false],
            [['string', 'foo'], 'foo', true],
            [['string', 'foo123'], 'foo', false],
        ];
    }

    /**
     * @return array
     */
    public function containsProviderRecursive(): array
    {
        return [
            [[], null, false],
            [[], false, false],
            [[0 => false], false, true],
            [[0 => true], true, true],
            [[0 => -8, [0 => -9]], -9, true],
            [[1.18], 1.18, true],
            [[1.18], 1.17, false],
            [['string', ['foo']], 'foo', true],
            [['string', ['foo123']], 'foo', false],
        ];
    }

    /**
     * @return array
     */
    public function countProvider(): array
    {
        return [
            [[], 0],
            [[null], 1],
            [[0 => false], 1],
            [[0 => true], 1],
            [[0 => -9, -8, -7], 3],
            [[0 => -9, -8, -7, 1.32], 4],
            [[1.18], 1],
            [[1.18, 1.89], 2],
            [['string', 'foo'], 2],
            [['string', 'foo123'], 2],
        ];
    }

    /**
     * @return array
     */
    public function countProviderRecursive(): array
    {
        return [
            [[], 0],
            [[null], 1],
            [[0 => false], 1],
            [[0 => true], 1],
            [[0 => -9, 1 => [-8, -7]], 4],
            [[0 => -9, -8, -7, 1.32], 4],
            [[[1.18]], 2],
            [[1.18, 1.89], 2],
            [['string', ['foo', 'lall']], 4],
            [['string', 'foo123'], 2],
        ];
    }

    /**
     * @return array
     */
    public function diffProvider(): array
    {
        return [
            [[], [], []],
            [[0 => false], [false], []],
            [[0 => true], [true], []],
            [
                [
                    0 => -9,
                    1 => -9,
                ],
                [
                    0 => -9,
                    1 => -9,
                ],
                [],
            ],
            [
                [
                    0 => -9,
                    1,
                    2,
                ],
                [
                    0 => 2,
                    1 => 1,
                    2 => -9,
                ],
                [],
            ],
            [
                [1.18, 1.5],
                [1.5, 1.18],
                [],
            ],
            [
                [
                    1     => 'one',
                    2     => 'two',
                    'foo' => 'bar1',
                ],
                [
                    3     => 'three',
                    4     => 'four',
                    6     => 'six',
                    'foo' => 'bar2',
                ],
                [
                    1     => 'one',
                    2     => 'two',
                    'foo' => 'bar1',
                ],
            ],
            [
                [
                    3 => 'string',
                    'foo',
                    'lall',
                    'foo',
                ],
                [
                    0 => 'foo',
                    1 => 'lall',
                    2 => 'foo',
                    3 => 'string',
                ],
                [],
            ],
        ];
    }

    /**
     * @return array
     */
    public function diffKeyProvider(): array
    {
        return [
            [[], [], []],
            [[0 => false], [false], []],
            [[0 => true], [true], []],
            [
                [
                    0 => -9,
                    1 => -9,
                ],
                [
                    0 => -9,
                    1 => -9,
                ],
                [],
            ],
            [
                [
                    0 => -9,
                    1,
                    2,
                ],
                [
                    0 => 2,
                    1 => 1,
                    2 => -9,
                ],
                [],
            ],
            [
                [1.18, 1.5],
                [1.5, 1.18],
                [],
            ],
            [
                [
                    1     => 'one',
                    2     => 'two',
                    'foo' => 'bar1',
                ],
                [
                    3     => 'three',
                    4     => 'four',
                    6     => 'six',
                    'foo' => 'bar2',
                ],
                [
                    1 => 'one',
                    2 => 'two',
                ],
            ],
            [
                [
                    3 => 'string',
                    'foo',
                    'lall',
                    'foo',
                ],
                [
                    3 => 'string',
                    4 => 'foo',
                    5 => 'lall',
                    6 => 'foo',
                ],
                [],
            ],
        ];
    }

    /**
     * @return array
     */
    public function diffKeyAndValueProvider(): array
    {
        return [
            [[], [], []],
            [[0 => false], [false], []],
            [[0 => true], [true], []],
            [
                [
                    0 => -9,
                    1 => -9,
                ],
                [
                    0 => -9,
                    1 => -9,
                ],
                [],
            ],
            [
                [
                    0 => -9,
                    1,
                    2,
                ],
                [
                    0 => 2,
                    1 => 1,
                    2 => -9,
                ],
                [
                    0 => -9,
                    2 => 2,
                ],
            ],
            [
                [1.18, 1.5],
                [1.5, 1.18],
                [1.18, 1.5],
            ],
            [
                [
                    1     => 'one',
                    2     => 'two',
                    'foo' => 'bar1',
                ],
                [
                    3     => 'three',
                    4     => 'four',
                    6     => 'six',
                    'foo' => 'bar2',
                ],
                [
                    1     => 'one',
                    2     => 'two',
                    'foo' => 'bar1',
                ],
            ],
            [
                [
                    3 => 'string',
                    'foo',
                    'lall',
                    'foo',
                ],
                [
                    3 => 'string',
                    4 => 'foo',
                    5 => 'lall',
                    6 => 'foo',
                ],
                [],
            ],
        ];
    }

    /**
     * @return array
     */
    public function diffReverseProvider(): array
    {
        return [
            [[], [], []],
            [[0 => false], [false], []],
            [[0 => true], [true], []],
            [
                [
                    0 => -9,
                    -9,
                ],
                [
                    0 => -9,
                    1 => -9,
                ],
                [],
            ],
            [
                [
                    0 => -9,
                    1,
                    2,
                ],
                [
                    0 => 2,
                    1 => 1,
                    2 => -9,
                ],
                [],
            ],
            [
                [1.18, 1.5],
                [1.5, 1.18],
                [],
            ],
            [
                [
                    1     => 'one',
                    2     => 'two',
                    'foo' => 'bar1',
                ],
                [
                    'foo' => 'bar2',
                    3     => 'three',
                    4     => 'four',
                    6     => 'six',
                ],
                [
                    'foo' => 'bar2',
                    3     => 'three',
                    4     => 'four',
                    6     => 'six',
                ],
            ],
            [
                [
                    3 => 'string',
                    'foo',
                    'lall',
                    'foo',
                ],
                [
                    0 => 'foo',
                    1 => 'lall',
                    2 => 'foo',
                    3 => 'string',
                ],
                [],
            ],
        ];
    }

    /**
     * @return array
     */
    public function fillWithDefaultsProvider(): array
    {
        return [
            [[], 2, 'lall', ['lall', 'lall']],
            [[], 1, false, [false]],
            [[], 0, null, []],
            [[0 => true], 3, 'lall', [0 => true, 1 => 'lall', 2 => 'lall']],
            [[0 => -9, 1 => 1, 2 => 2], 3, 'lall', [0 => -9, 1 => 1, 2 => 2]],
            [[0 => 1.18], 3, 'lall', [0 => 1.18, 1 => 'lall', 2 => 'lall']],
            [['string', 'foo', 'lall'], 3, 'lall', ['string', 'foo', 'lall']],
        ];
    }

    /**
     * @return array
     */
    public function findProvider(): array
    {
        return [
            [[], [null], false],
            [[], [false], false],
            [[0 => true], true, true],
            [[0 => -9], -9, -9],
            [[0 => -9, 1 => 1, 2 => 2], false, false],
            [[0 => 1.18], 1.18, 1.18],
            [['string', 'foo', 'lall'], 'foo', 'foo'],
        ];
    }

    /**
     * @return array
     */
    public function firstProvider(): array
    {
        return [
            [[], null],
            [[null, false], null],
            [[0 => true], true],
            [[0 => -9, 0], -9],
            [[-8 => -9, 1, 2 => false], -9],
            [[1.18, false], 1.18],
            [['foo' => false, 'foo', 'lall'], false],
            [[-8 => -9, 1, 2 => false], -9],
            [[1.18, false], 1.18],
            [['foo' => false, 'foo', 'lall'], false],
            [[2 => 'foo', 3 => 'bar', 4 => 'lall'], 'foo'],
        ];
    }

    /**
     * @return array
     */
    public function firstsProvider(): array
    {
        return [
            [[], []],
            [[null, false], []],
            [[0 => true], [true]],
            [[0 => -9, 0], [-9]],
            [[-8 => -9, 1, 2 => false], [-9]],
            [[1.18, false], [1.18]],
            [['foo' => false, 'foo', 'lall'], [false]],
            [[-8 => -9, 1, 2 => false], [], 0],
            [[1.18, false], [1.18], 1],
            [['foo' => false, 'foo', 'lall'], ['foo' => false, 'foo'], 2],
            [[2 => 'foo', 3 => 'bar', 4 => 'lall'], [0 => 'foo', 1 => 'bar'], 2],
        ];
    }

    /**
     * @return array
     */
    public function getProvider(): array
    {
        return [
            [null, [0 => null], 0],
            [false, [0 => false], 0],
            [null, [0 => true], 1],
            [null, [0 => false], 1],
            [true, [0 => true], 0],
            [1, [0 => -9, 1 => 1, 2 => 0, 3 => false], 1],
            [1.18, [0 => 1.18], 0],
            [null, [0 => ' string  ', 1 => 'foo'], 'foo'],
            ['foo', [0 => ' string  ', 'foo' => 'foo'], 'foo'],
        ];
    }

    /**
     * @return array
     */
    public function hasProvider(): array
    {
        return [
            [false, [], 0],
            [true, [0 => null], 0],
            [true, [0 => null], 0],
            [true, [0 => false], 0],
            [false, [0 => true], 1],
            [false, [0 => false], 1],
            [true, [0 => true], 0],
            [true, [0 => -9, 1 => 1, 2 => 0, 3 => false], 1],
            [true, [0 => 1.18], 0],
            [false, [' string  ', 'foo'], 'foo'],
            [true, [' string  ', 'foo' => 'foo'], 'foo'],
        ];
    }

    /**
     * @return array
     */
    public function implodeKeysProvider(): array
    {
        return [
            [[], ''],
            [[0 => false], '0'],
            [[1 => true], '1'],
            [[-9 => -9], '-9', '|'],
            [[-9 => -9, 1 => 1, 2 => 2], '-9|1|2', '|'],
            [[1 => 1.18], '1'],
            [['string' => 'string', 'foo' => 'foo', 0 => 'lall'], 'string,foo,0', ','],
            [
                [
                    'string1' => 'string2',
                    0         => 'foo',
                    9         => ['9_1' => 'lall', '9_2' => 'foo', 'string1' => 'string3'],
                ],
                'string1,0,9,9_1,9_2,string1',
            ],
        ];
    }

    /**
     * @return array
     */
    public function implodeProvider(): array
    {
        return [
            [[], ''],
            [[0 => false], ''],
            [[0 => true], '1'],
            [[0 => -9], '-9', '|'],
            [[0 => -9, 1 => 1, 2 => 2], '-9|1|2', '|'],
            [[0 => 1.18], '1.18'],
            [[3 => 'string', 'foo', 'lall'], 'string,foo,lall', ','],
            [
                [
                    3 => 'string',
                    'foo',
                    9 => ['lall', 'foo'],
                ],
                'string,foo,lall,foo',
            ],
        ];
    }

    /**
     * @return array
     */
    public function initialProvider(): array
    {
        return [
            [[], []],
            [[null, false], [null]],
            [[0 => true], []],
            [[0 => -9, 0], [-9]],
            [[-8 => -9, 1, 2 => false], [-9, 1]],
            [[1.18, false], [1.18]],
            [['foo' => false, 'foo', 'lall'], ['foo' => false, 0 => 'foo']],
            [[-8 => -9, 1, 2 => false], [0 => -9, 1 => 1, 2 => false], 0],
            [[1.18, false], [1.18], 1],
            [['foo' => false, 'foo', 'lall'], ['foo' => false], 2],
            [[2 => 'foo', 3 => 'bar', 4 => 'lall'], [0 => 'foo'], 2],
            [[2 => 'foo', 3 => 'bar', 4 => 'lall'], [0 => 'foo', 1 => 'bar'], 1],
        ];
    }

    /**
     * @return array
     */
    public function isAssocProvider(): array
    {
        return [
            [[], false],
            [[0 => true], false],
            [[0 => -9, 0], false],
            [[-8 => -9, 1, 2 => false], false],
            [[-8 => -9, 1, 2 => false], false],
            [[1.18, false], false],
            [[0 => 1, 1 => 2, 2 => 3, 3 => 4], false],
            [[1, 2, 3, 4], false],
            [[0, 1, 2, 3], false],
            [['foo' => false, 'foo1' => 'lall'], true],
        ];
    }

    /**
     * @return array
     */
    public function isMultiArrayProvider(): array
    {
        return [
            [[0 => true], false],
            [[0 => -9, 0], false],
            [[-8 => -9, 1, 2 => false], false],
            [[-8 => -9, 1, 2 => false], false],
            [[1.18, false], false],
            [[0 => 1, 1 => 2, 2 => 3, 3 => 4], false],
            [[1, 2, 3, 4], false],
            [[0, 1, 2, 3], false],
            [['foo' => false, 'foo', 'lall'], false],
            [['foo' => false, 'foo', 'lall'], false],
            [['foo' => false, 'foo', 'lall'], false],
            [['foo' => ['foo', 'lall']], true],
            [['foo' => ['foo', 'lall'], 'bar' => ['foo', 'lall']], true],
        ];
    }

    /**
     * @return array
     */
    public function lastProvider(): array
    {
        return [
            [[], []],
            [[0 => null, 1 => null], [0 => null]],
            [[0 => null, 1 => false], [0 => false]],
            [[0 => true], [0 => true]],
            [[0 => -9, 1 => 0], [0 => 0]],
            [[-8 => -9, 1, 2 => false], [false]],
            [[1.18, false], [false]],
            [['foo' => false, 'foo', 'lall'], ['lall']],
            [[-8 => -9, 1, 2 => false], [-9, 1, false], 0],
            [[1.18, false], [false], 1],
            [['foo' => false, 'foo', 'lall'], ['foo', 'lall'], 2],
            [[2 => 'foo', 3 => 'bar', 4 => 'lall'], [0 => 'bar', 1 => 'lall'], 2],
            [[2 => 'foo', 3 => 'bar', 4 => 'lall'], [0 => 'lall']],
        ];
    }

    /**
     * @return array
     */
    public function matchesAnyProvider(): array
    {
        return [
            [[], [0 => null], false],
            [[], [0 => false], false],
            [[0 => 'string', 1 => 'foo', 2 => 'lall'], [1 => 'str', 2 => 'bar'], false],
            [[0 => null], [0 => null], true],
            [[0 => false], [0 => false], true],
            [[0 => null], [], false],
            [[0 => false], [], false],
            [[0 => true], [0 => true], true],
            [[0 => -9], [0 => -9, 1 => 1, 2 => 0, 3 => false], true],
            [[0 => -9, 1 => 1, 2 => 2], [0 => -9, 1 => 1, 2 => 0, false], true],
            [[0 => 1.18], [0 => 1.18], true],
            [[0 => 'string', 1 => 'foo', 2 => 'lall'], [1 => 'string', 2 => 'foo'], true],
            [[0 => 'string', 1 => 'foo', 2 => 'lall'], [1 => 'foo'], true],
        ];
    }

    /**
     * @return array
     */
    public function matchesProvider(): array
    {
        return [
            [[], [0 => null], false],
            [[], [0 => false], false],
            [[0 => null], [0 => null], true],
            [[0 => false], [], false],
            [[0 => true], [], false],
            [[0 => false], [0 => false], true],
            [[0 => true], [0 => true], true],
            [[0 => -9], [0 => -9, 1 => 1, 2 => 0, false], true],
            [[0 => -9, 1 => 1, 2 => 2], [0 => -9, 1 => 1, 2 => 0, 3 => false], false],
            [[0 => 1.18], [0 => 1.18], true],
            [[0 => 'string', 1 => 'foo', 2 => 'lall'], [0 => 'string', 1 => 'foo'], false],
            [[0 => 'string', 1 => 'foo', 2 => 'lall'], [0 => 'str', 1 => 'foo', 2 => 'lall'], false],
            [[0 => 'string', 1 => 'foo', 2 => 'lall'], [0 => 'String', 1 => 'foo', 2 => 'lall'], false],
            [[0 => 'string', 1 => 'foo', 2 => 'lall'], [0 => 'string', 1 => 'foo', 2 => 'lall'], true],
        ];
    }

    /**
     * @return array
     */
    public function maxProvider(): array
    {
        return [
            [[], false],
            [[null], null],
            [[0 => false], false],
            [[0 => true], true],
            [[0 => -9, -8, -7], -7],
            [[0 => -9, -8, -7, 1.32], 1.32],
            [[1.18], 1.18],
            [[1.18, 1.89], 1.89],
            [['string', 'foo'], 'string'],
            [['string', 'zoom'], 'zoom'],
        ];
    }

    /**
     * @return array
     */
    public function mergeAppendKeepIndexProvider(): array
    {
        return [
            [[], [], []],
            [[0 => false], [false], [false]],
            [[0 => true], [true], [true]],
            [
                [
                    0 => -9,
                    -9,
                ],
                [
                    0 => -9,
                    1 => -9,
                ],
                [
                    0 => -9,
                    1 => -9,
                ],
            ],
            [
                [
                    0 => -9,
                    1,
                    2,
                ],
                [
                    0 => 2,
                    1 => 1,
                    2 => -9,
                ],
                [
                    0 => 2,
                    1 => 1,
                    2 => -9,
                ],
            ],
            [
                [1.18, 1.5],
                [1.5, 1.18],
                [1.5, 1.18],
            ],
            [
                [
                    1     => 'one',
                    2     => 'two',
                    'foo' => 'bar1',
                ],
                [
                    3     => 'three',
                    4     => 'four',
                    6     => 'six',
                    'foo' => 'bar2',
                ],
                [
                    1     => 'one',
                    2     => 'two',
                    'foo' => 'bar2',
                    3     => 'three',
                    4     => 'four',
                    6     => 'six',
                ],
            ],
            [
                [
                    3 => 'string',
                    'foo',
                    'lall',
                    'foo',
                ],
                [
                    0 => 'foo',
                    1 => 'lall',
                    2 => 'foo',
                    3 => 'string',
                ],
                [
                    3 => 'string',
                    4 => 'foo',
                    5 => 'lall',
                    6 => 'foo',
                    0 => 'foo',
                    1 => 'lall',
                    2 => 'foo',
                ],
            ],
        ];
    }

    /**
     * @return array
     */
    public function mergeAppendNewIndexProvider(): array
    {
        return [
            [[], [], []],
            [[0 => false], [false], [false, false]],
            [[0 => true], [true], [true, true]],
            [
                [
                    0 => -9,
                    -9,
                ],
                [
                    0 => -9,
                    1 => -9,
                ],
                [
                    0 => -9,
                    1 => -9,
                    2 => -9,
                    3 => -9,
                ],
            ],
            [
                [
                    0 => -9,
                    1 => 1,
                    2 => 2,
                ],
                [
                    0 => 2,
                    1 => 1,
                    2 => -9,
                ],
                [
                    0 => -9,
                    1 => 1,
                    2 => 2,
                    3 => 2,
                    4 => 1,
                    5 => -9,
                ],
            ],
            [
                [1.18, 1.5],
                [1.5, 1.18],
                [1.18, 1.5, 1.5, 1.18],
            ],
            [
                [
                    1     => 'one',
                    2     => 'two',
                    'foo' => 'bar1',
                ],
                [
                    3     => 'three',
                    4     => 'four',
                    6     => 'six',
                    'foo' => 'bar2',
                ],
                [
                    0     => 'one',
                    1     => 'two',
                    'foo' => 'bar2',
                    2     => 'three',
                    3     => 'four',
                    4     => 'six',
                ],
            ],
            [
                [
                    3 => 'string',
                    'foo',
                    'lall',
                    'foo',
                ],
                [
                    0 => 'foo',
                    1 => 'lall',
                    2 => 'foo',
                    3 => 'string',
                ],
                [
                    0 => 'string',
                    1 => 'foo',
                    2 => 'lall',
                    3 => 'foo',
                    4 => 'foo',
                    5 => 'lall',
                    6 => 'foo',
                    7 => 'string',
                ],
            ],
        ];
    }

    /**
     * @return array
     */
    public function mergePrependKeepIndexProvider(): array
    {
        return [
            [[], [], []],
            [[0 => false], [false], [false]],
            [[0 => true], [true], [true]],
            [
                [
                    0 => -9,
                    -9,
                ],
                [
                    0 => -9,
                    1 => -9,
                ],
                [
                    0 => -9,
                    1 => -9,
                ],
            ],
            [
                [
                    0 => -9,
                    1,
                    2,
                ],
                [
                    0 => 2,
                    1 => 1,
                    2 => -9,
                ],
                [
                    0 => -9,
                    1 => 1,
                    2 => 2,
                ],
            ],
            [
                [1.18, 1.5],
                [1.5, 1.18],
                [1.18, 1.5],
            ],
            [
                [
                    1     => 'one',
                    2     => 'two',
                    'foo' => 'bar1',
                ],
                [
                    3     => 'three',
                    4     => 'four',
                    6     => 'six',
                    'foo' => 'bar2',
                ],
                [
                    3     => 'three',
                    4     => 'four',
                    6     => 'six',
                    'foo' => 'bar1',
                    1     => 'one',
                    2     => 'two',
                ],
            ],
            [
                [
                    3 => 'string',
                    'foo',
                    'lall',
                    'foo',
                ],
                [
                    0 => 'foo',
                    1 => 'lall',
                    2 => 'foo',
                    3 => 'string',
                ],
                [
                    0 => 'foo',
                    1 => 'lall',
                    2 => 'foo',
                    3 => 'string',
                    4 => 'foo',
                    5 => 'lall',
                    6 => 'foo',
                ],
            ],
        ];
    }

    /**
     * @return array
     */
    public function mergePrependNewIndexProvider(): array
    {
        return [
            [[], [], []],
            [[0 => false], [false], [false, false]],
            [[0 => true], [true], [true, true]],
            [
                [
                    0 => -9,
                    1 => -9,
                ],
                [
                    0 => -9,
                    1 => -9,
                ],
                [
                    0 => -9,
                    1 => -9,
                    2 => -9,
                    3 => -9,
                ],
            ],
            [
                [
                    0 => -9,
                    1,
                    2,
                ],
                [
                    0 => 2,
                    1 => 1,
                    2 => -9,
                ],
                [
                    0 => 2,
                    1 => 1,
                    2 => -9,
                    3 => -9,
                    4 => 1,
                    5 => 2,
                ],
            ],
            [
                [1.18, 1.5],
                [1.5, 1.18],
                [1.5, 1.18, 1.18, 1.5],
            ],
            [
                [
                    1     => 'one',
                    2     => 'two',
                    'foo' => 'bar1',
                ],
                [
                    3     => 'three',
                    4     => 'four',
                    6     => 'six',
                    'foo' => 'bar2',
                ],
                [
                    0     => 'three',
                    1     => 'four',
                    2     => 'six',
                    'foo' => 'bar1',
                    3     => 'one',
                    4     => 'two',
                ],
            ],
            [
                [
                    3 => 'string',
                    'foo',
                    'lall',
                    'foo',
                ],
                [
                    0 => 'foo',
                    1 => 'lall',
                    2 => 'foo',
                    3 => 'string',
                ],
                [
                    0 => 'foo',
                    1 => 'lall',
                    2 => 'foo',
                    3 => 'string',
                    4 => 'string',
                    5 => 'foo',
                    6 => 'lall',
                    7 => 'foo',
                ],
            ],
        ];
    }

    /**
     * @return array
     */
    public function minProvider(): array
    {
        return [
            [[], false],
            [[null], null],
            [[0 => false], false],
            [[0 => true], true],
            [[0 => -9, -8, -7], -9],
            [[0 => -9, -8, -7, 1.32], -9],
            [[1.18], 1.18],
            [[1.18, 1.89], 1.18],
            [['string', 'foo'], 'foo'],
            [['string', 'zoom'], 'string'],
        ];
    }

    /**
     * @return array
     */
    public function prependProvider(): array
    {
        return [
            [[], ['foo'], 'foo'],
            [[0 => false], [true, false], true],
            [[0 => true], [false, true], false],
            [[0 => -9], [-6, -9], -6],
            [[0 => -9, 1, 2], [3, -9, 1, 2], 3],
            [[1.18, 1.5], [1.2, 1.18, 1.5], 1.2],
            [
                [3 => 'string', 'foo', 'lall'],
                [
                    0 => 'foobar',
                    1 => 'string',
                    2 => 'foo',
                    3 => 'lall',
                ],
                'foobar',
            ],
        ];
    }

    /**
     * @return array
     */
    public function prependToEachKeyProvider(): array
    {
        $a = new \stdClass();
        $a->x = 42;

        $b = new \stdClass();
        $b->y = 42;

        $c = new \stdClass();
        $c->x = 43;

        return [
            [[], []],
            [[0 => false], ['0_foo' => false]],
            [[0 => true], ['0_foo' => true]],
            [[0 => -9, 1 => -9], ['0_foo' => -9, '1_foo' => -9]],
            [[0 => -9, 1 => 1, 2 => 2], ['0_foo' => -9, '1_foo' => 1, '2_foo' => 2]],
            [[0 => 1.18, 1 => 1.5], ['0_foo' => 1.18, '1_foo' => 1.5]],
            [['lall' => 'foo'], ['lall_foo' => 'foo']],
            [
                [
                    3 => 'string',
                    4 => 'foo',
                    5 => 'lall',
                    6 => 'foo',
                ],
                [
                    '3_foo' => 'string',
                    '4_foo' => 'foo',
                    '5_foo' => 'lall',
                    '6_foo' => 'foo',
                ],
            ],
            [
                [
                    2 => 1,
                    3 => 2,
                    4 => 2,
                ],
                [
                    '2_foo' => 1,
                    '3_foo' => 2,
                    '4_foo' => 2,
                ],
            ],
            [
                [
                    $a,
                    $a,
                    $b,
                    $b,
                    $c,
                    $c,
                ],
                [
                    '0_foo' => $a,
                    '1_foo' => $a,
                    '2_foo' => $b,
                    '3_foo' => $b,
                    '4_foo' => $c,
                    '5_foo' => $c,
                ],
            ],
        ];
    }

    /**
     * @return array
     */
    public function prependToEachValueProvider(): array
    {
        $a = new \stdClass();
        $a->x = 42;

        $b = new \stdClass();
        $b->y = 42;

        $c = new \stdClass();
        $c->x = 43;

        return [
            [[], []],
            [[0 => false], [0 => '_foo']],
            [[0 => true], [0 => '1_foo']],
            [[0 => -9, 1 => -9], [0 => '-9_foo', 1 => '-9_foo']],
            [[0 => -9, 1 => 1, 2 => 2], [0 => '-9_foo', 1 => '1_foo', 2 => '2_foo']],
            [[0 => 1.18, 1 => 1.5], [0 => '1.18_foo', 1 => '1.5_foo']],
            [['lall' => 'foo'], ['lall' => 'foo_foo']],
            [
                [
                    3 => 'string',
                    4 => 'foo',
                    5 => 'lall',
                    6 => 'foo',
                ],
                [
                    3 => 'string_foo',
                    4 => 'foo_foo',
                    5 => 'lall_foo',
                    6 => 'foo_foo',
                ],
            ],
            [
                [
                    2 => 1,
                    3 => 2,
                    4 => 2,
                ],
                [
                    2 => '1_foo',
                    3 => '2_foo',
                    4 => '2_foo',
                ],
            ],
            [
                [
                    $a,
                    $a,
                    $b,
                    $b,
                    $c,
                    $c,
                ],
                [
                    $a,
                    $a,
                    $b,
                    $b,
                    $c,
                    $c,
                ],
            ],
        ];
    }

    /**
     * @return array
     */
    public function randomProvider(): array
    {
        return [
            [[0 => null]],
            [[0 => true]],
            [[0 => -9, 0]],
            [[-8 => -9, 1, 2 => false]],
            [[-8 => -9, 1, 2 => false], 2],
            [[1.18, false]],
            [['foo' => false, 'foo', 'lall']],
            [['foo' => false, 'foo', 'lall'], 1],
            [['foo' => false, 'foo', 'lall'], 3],
        ];
    }

    /**
     * @return array
     */
    public function randomWeightedProvider(): array
    {
        return [
            [[0 => true]],
            [[0 => -9, 0]],
            [[-8 => -9, 1, 2 => false]],
            [[-8 => -9, 1, 2 => false], 2],
            [[1.18, false]],
            [['foo' => false, 'foo', 'lall']],
            [['foo' => false, 'foo', 'lall'], 1],
            [['foo' => false, 'foo', 'lall'], 3],
        ];
    }

    /**
     * @return array
     */
    public function removeFirstProvider(): array
    {
        return [
            [[], []],
            [[0 => false], []],
            [[0 => true], []],
            [[0 => -9], []],
            [[0 => -9, 1, 2], [1, 2]],
            [[1.18, 1.5], [1.5]],
            [[3 => 'string', 'foo', 'lall'], ['foo', 'lall']],
        ];
    }

    /**
     * @return array
     */
    public function removeLastProvider(): array
    {
        return [
            [[], []],
            [[0 => false], []],
            [[0 => true], []],
            [[0 => -9], []],
            [[0 => -9, 1, 2], [-9, 1]],
            [[1.18, 1.5], [1.18]],
            [[3 => 'string', 'foo', 'lall'], [3 => 'string', 4 => 'foo']],
        ];
    }

    /**
     * @return array
     */
    public function removeProvider(): array
    {
        return [
            [[null], 0, []],
            [[false], 0, []],
            [[true], 1, [true]],
            [[false], 1, [false]],
            [[true], 0, []],
            [[-9, 1, 0, false], 1, [0 => -9, 2 => 0, 3 => false]],
            [[-9, 1, 0, false], [1, 2, 99], [0 => -9, 3 => false]],
            [[1.18], 0, []],
            [[' string  ', 'foo'], 'foo', [' string  ', 'foo']],
            [[' string  ', 'foo' => 'foo'], 'foo', [' string  ']],
            // a float key must not be truncated into the int key "1"
            [[1 => 'one', 2 => 'two'], 1.5, [1 => 'one', 2 => 'two']],
        ];
    }

    /**
     * @return array
     */
    public function removeV2Provider(): array
    {
        return [
            [[], [], null],
            [[0 => false], [], 0],
            [[0 => true], [], 0],
            [[0 => -9], [0 => -9], -1],
            [[0 => -9, 1, 2], [0 => -9, 2 => 2], 1],
            [[1.18, 1.5], [1 => 1.5], 0],
            [[3 => 'string', 'foo', 'lall'], [3 => 'string', 'foo'], 5],
        ];
    }

    /**
     * @return array
     */
    public function removeValueProvider(): array
    {
        return [
            [[], [], ''],
            [[0 => false], [], false],
            [[0 => true], [], true],
            [[0 => -9], [], -9],
            [[0 => -9, 1, 2], [-9, 1], 2],
            [[1.18, 1.5], [1.18], 1.5],
            [[3 => 'string', 'foo', 'lall'], [3 => 'string', 4 => 'foo'], 'lall'],
            [['string', 'foo', 'lall'], [0 => 'string', 1 => 'foo'], 'lall'],
        ];
    }

    /**
     * @return array
     */
    public function restProvider(): array
    {
        return [
            [[], []],
            [[null, false], [false]],
            [[0 => -9, 0], [0]],
            [[-8 => -9, 1, 2 => false], [0 => 1, 1 => false]],
            [[1.18, false], [false]],
            [['foo' => false, 'foo', 'lall'], [0 => 'foo', 1 => 'lall']],
            [[-8 => -9, 1, 2 => false], [0 => -9, 1 => 1, 2 => false], 0],
            [[1.18, false], [false], 1],
            [['foo' => false, 'foo', 'lall'], ['lall'], 2],
            [[2 => 'foo', 3 => 'bar', 4 => 'lall'], [0 => 'lall'], 2],
            [[2 => 'foo', 3 => 'bar', 4 => 'lall'], [0 => 'bar', 1 => 'lall'], 1],
        ];
    }

    /**
     * @return array
     */
    public function reverseProvider(): array
    {
        return [
            [[], []],
            [[0 => false], [false]],
            [[0 => true], [true]],
            [[0 => -9, -9], [0 => -9, 1 => -9]],
            [[0 => -9, 1, 2], [0 => 2, 1 => 1, 2 => -9]],
            [[1.18, 1.5], [1.5, 1.18]],
            [
                [3 => 'string', 'foo', 'lall', 'foo'],
                [
                    0 => 'foo',
                    1 => 'lall',
                    2 => 'foo',
                    3 => 'string',
                ],
            ],
        ];
    }

    /**
     * @return array
     */
    public function searchIndexProvider(): array
    {
        return [
            [false, [null], ''],
            [false, [false], true],
            [0, [false], false],
            [0, [true], true],
            [2, [-9, 1, 0, false], -0],
            [0, [1.18], 1.18],
            [1, ['string', 'foo'], 'foo'],
        ];
    }

    /**
     * @return array
     */
    public function searchValueProvider(): array
    {
        return [
            [[], [0 => null], ''],
            [[], [0 => false], 1],
            [[0 => null], [0 => null], 0],
            [[0 => false], [0 => false], false],
            [[0 => false], [0 => false], 0],
            [[0 => true], [0 => true], 0],
            [[0 => 1], [0 => -9, 1 => 1, 2 => 0, false], 1],
            [[0 => 1.18], [0 => 1.18], 0],
            [[0 => 'foo'], [0 => 'string', 1 => 'foo'], 1],
        ];
    }

    /**
     * @return array
     */
    public function setAndGetProvider(): array
    {
        return [
            [[0 => null], 0, null],
            [[0 => 'foo'], 0, 'foo'],
            [[0 => false], 0, false],
            [[0 => true], 1, 'foo'],
            [[0 => false], 1, 'foo'],
            [[0 => true], 0, true],
            [[0 => -9, 1 => 1, 2 => 0, 3 => false], 1, 1],
            [[0 => 1.18], 0, 1.18],
            [[0 => ' string  ', 1 => 'foo'], 'foo', 'lall'],
            [[0 => ' string  ', 'foo' => 'foo'], 'foo', 'foo'],
        ];
    }

    /**
     * @return array
     */
    public function setProvider(): array
    {
        return [
            [[0 => null], 0, null],
            [[0 => null], 0, 'foo'],
            [[0 => false], 0, true],
            [[0 => true], 1, 'foo'],
            [[0 => false], 1, 'foo'],
            [[0 => true], 0, 'foo'],
            [[0 => -9, 1 => 1, 2 => 0, 3 => false], 1, 'foo'],
            [[0 => 1.18], 0, 1],
            [[0 => ' string  ', 1 => 'foo'], 'foo', 'lall'],
            [[0 => ' string  ', 'foo' => 'foo'], 'foo', 'lall'],
        ];
    }

    /**
     * @return array
     */
    public function simpleArrayProvider(): array
    {
        return [
            'empty_array' => [
                [],
                0,
                self::TYPE_EMPTY,
            ],
            'indexed_array' => [
                [
                    1 => 'one',
                    2 => 'two',
                    3 => 'three',
                ],
                3,
                self::TYPE_NUMERIC,
            ],
            'assoc_array' => [
                [
                    'one'   => 1,
                    'two'   => 2,
                    'three' => 3,
                ],
                3,
                self::TYPE_ASSOC,
            ],
            'mixed_array' => [
                [
                    1     => 'one',
                    'two' => 2,
                    3     => 'three',
                ],
                3,
                self::TYPE_MIXED,
            ],
        ];
    }

    /**
     * @return array
     */
    public function reduceDimensionProvider(): array
    {
        return [
            [[], [], false],
            [[], [], false],
            [[0 => false], [0 => false], false],
            [[0 => true], [0 => true], false],
            [[0 => -9], [-9], false],
            [[0 => -9, 1, 2], [-9, 1, 2], false],
            [[1 => 2, 0 => 1], [2, 1], false],
            [[1.18], [1.18], false],
            [[3 => 'string', 'foo', 'lall'], ['string', 'foo', 'lall'], false],
            [[3 => 'string', [3 => 'foo', 'lall'], ['lall', 3 => 'string']], ['string', 'foo', 'lall', 'lall', 'string'], false],
            [[3 => 'string', [3 => 'foo', 'lall'], ['lall', 3 => 'string']], ['string', 'foo', 'lall'], true],
            [[3 => 'string', [3 => 'foo', 'lall'], ['lall', 3 => 'string']], ['string', 'foo', 'lall', 'lall', 'string'], false],
            [[3 => 'string', [3 => 'foo', 'lall'], ['lall', 3 => ['string', 'lall3']]], ['string', 'foo', 'lall', 'lall3'], true],
            [[3 => 'string', [3 => 'foo', 'lall'], ['lall', 3 => ['string', 'lall3']]], ['string', 'foo', 'lall', 'lall', 'string', 'lall3'], false],
        ];
    }

    /**
     * @return array
     */
    public function sortKeysProvider(): array
    {
        return [
            [[], []],
            [[], []],
            [[0 => false], [false]],
            [[0 => true], [true]],
            [[0 => -9], [-9], 'ASC'],
            [[0 => -9, 1, 2], [-9, 1, 2], 'asc'],
            [[1 => 2, 0 => 1], [1, 2], 'asc'],
            [[1.18], [1.18], 'ASC'],
            [[3 => 'string', 'foo', 'lall'], [5 => 'lall', 4 => 'foo', 3 => 'string'], 'desc'],
        ];
    }

    /**
     * @return array
     */
    public function stringWithSeparatorProvider(): array
    {
        return [
            [
                's,t,r,i,n,g',
                ',',
            ],
            [
                'He|ll|o',
                '|',
            ],
            [
                'Wo;rld',
                ';',
            ],
            [
                'Wo;rld',
                null,
            ],
        ];
    }

    public function testAdd(): void
    {
        $array = [1, 2];
        $arrayy = new A($array);
        $resultArrayy = $arrayy->add(3);
        $array[] = 3;

        self::assertMutable($arrayy, $resultArrayy, $array);
    }

    public function testAppendImmutableYield(): void
    {
        $array = [1, 2];
        $arrayy = new A($array);
        $resultArrayy = $arrayy->appendImmutable(3);
        $arrayResult = $array;
        $arrayResult[] = 3;

        self::assertImmutable($arrayy, $resultArrayy, $array, $arrayResult);
    }

    public function testPrependImmutableYield(): void
    {
        $array = [3 => 1, 2];
        $arrayy = new A($array);
        $resultArrayy = $arrayy->prependImmutable(3);
        $arrayResult = [3, 3 => 1, 2];

        self::assertImmutable($arrayy, $resultArrayy, $array, $arrayResult);
    }

    /**
     * @return array<string, array{0: array<int|string, int>, 1: int|string|null, 2: array<int|string, int>}>
     */
    public function prependImmutableKeyProvider(): array
    {
        return [
            'empty' => [[], null, [9]],
            'list' => [[3, 1, 2], null, [9, 3, 1, 2]],
            'no key 0' => [[5 => 1, 7 => 2], null, [0 => 9, 5 => 1, 7 => 2]],
            'key 0 after a string key' => [['a' => 1, 0 => 2, 'b' => 3, 1 => 4], null, [0 => 9, 'a' => 1, 1 => 2, 'b' => 3, 2 => 4]],
            'key 0 after a higher key' => [[5 => 1, 0 => 2, 6 => 3], null, [0 => 9, 5 => 1, 6 => 2, 7 => 3]],
            'new string key' => [['a' => 1, 'b' => 2], 'c', ['c' => 9, 'a' => 1, 'b' => 2]],
            'used string key' => [['a' => 1, 'b' => 2], 'b', ['b' => 9, 'a' => 1]],
            'used integer key' => [[3, 1, 2], 1, [1 => 9, 0 => 3, 2 => 2]],
            'used integer key as string' => [[3, 1, 2], '1', [1 => 9, 0 => 3, 2 => 2]],
        ];
    }

    /**
     * @dataProvider prependImmutableKeyProvider
     *
     * @param array<int|string, int> $array
     * @param int|string|null        $key
     * @param array<int|string, int> $expected
     */
    public function testPrependImmutableKeepsEveryValue(array $array, $key, array $expected): void
    {
        $lazy = A::createFromGeneratorFunction(static function () use ($array): \Generator {
            foreach ($array as $arrayKey => $value) {
                yield (string) $arrayKey => $value;
            }
        });

        foreach ([A::create($array), $lazy] as $arrayy) {
            $result = $arrayy->prependImmutable(9, $key);

            $keys = [];
            $values = [];
            foreach ($result as $resultKey => $value) {
                $keys[] = $resultKey;
                $values[] = $value;
            }

            static::assertSame($expected, $result->toArray());
            static::assertSame(\array_keys($expected), $keys);
            static::assertSame(\array_values($expected), $values);
            static::assertSame($array, $arrayy->toArray());
        }
    }

    /**
     * @dataProvider appendProvider()
     *
     * @param array $array
     * @param array $result
     * @param mixed $value
     */
    public function testAppend($array, $result, $value): void
    {
        $arrayy = A::create($array)->append($value);

        static::assertSame($result, $arrayy->getArray());
    }

    /**
     * @dataProvider appendToEachKeyProvider
     *
     * @param array $array
     * @param array $result
     */
    public function testAppendToEachKey($array, $result): void
    {
        $resultTmp = A::create($array)->appendToEachKey('foo_');

        static::assertSame($result, $resultTmp->toArray());
    }

    /**
     * @dataProvider appendToEachValueProvider
     *
     * @param array $array
     * @param array $result
     */
    public function testAppendToEachValue($array, $result): void
    {
        $resultTmp = A::create($array)->appendToEachValue('foo_');

        static::assertSame($result, $resultTmp->toArray());
    }

    /**
     * @dataProvider averageProvider()
     *
     * @param array     $array
     * @param mixed     $value
     * @param float|int $expected
     */
    public function testAverage($array, $value, $expected): void
    {
        $arrayy = new A($array);

        static::assertSame($expected, $arrayy->average($value), 'tested: ' . $value);
    }

    public function testCanDoSomethingAtEachValue(): void
    {
        $arrayy = A::create(['foo', 'bar' => 'bis']);

        $closure = static function ($value, $key) {
            echo $key . ':' . $value . ':';
        };

        $arrayy->at($closure);
        $result = '0:foo:bar:bis:';
        $this->expectOutputString($result);
    }

    public function testGetValue(): void
    {
        $arrayy = (['bàř' => 'bàř']);

        static::assertSame('bàř', $arrayy['bàř']);
        static::assertSame('bàř', $arrayy['bàř']);
    }

    public function testCanGetIntersectionOfTwoArrays(): void
    {
        $a = ['foo', 'bar'];
        $b = ['bar', 'baz'];
        $array = A::create($a)->intersection($b, false);
        static::assertSame([0 => 'bar'], $array->getArray());
    }

    public function testCanGetIntersectionOfTwoArraysKeepKeys(): void
    {
        $a = ['foo', 'bar'];
        $b = ['bar', 'baz'];
        $array = A::create($a)->intersection($b, true);
        static::assertSame([1 => 'bar'], $array->getArray());
    }

    public function testCanGroupValues(): void
    {
        $under = A::create(\range(1, 5))->group(
            static function ($value, $key) {
                return (int) ($value % 2 === 0);
            }
        );
        $matcher = [
            [1, 3, 5],
            [2, 4],
        ];
        static::assertSame($matcher, $under->getArray());
        static::assertSame($matcher, $under->getAll());
    }

    public function testCanGroupValuesWithNonExistingKey(): void
    {
        static::assertSame([], A::create(\range(1, 5))->group('unknown', true)->getArray());

        static::assertSame([], A::create(\range(1, 5))->group('unknown', false)->getArray());
    }

    public function testCanGroupValuesWithSavingKeys(): void
    {
        $grouper = static function ($value, $key) {
            return (int) ($value % 2 === 0);
        };
        $under = A::create(\range(1, 5))->group($grouper, true);
        $matcher = [
            [0 => 1, 2 => 3, 4 => 5],
            [1 => 2, 3 => 4],
        ];
        static::assertSame($matcher, $under->getArray());
    }

    public function testCanGroupValuesWithSavingKeysViaYield(): void
    {
        $grouper = static function ($value, $key) {
            return (int) ($value % 2 === 0);
        };
        $under = A::create(\range(1, 5))->group($grouper, true);
        $matcher = [
            [0 => 1, 2 => 3, 4 => 5],
            [1 => 2, 3 => 4],
        ];

        static::assertSame(2, $under->count());

        $result = [];
        foreach ($under->getGenerator() as $key => $value) {
            $result[$key] = $value;
        }
        static::assertSame($matcher, $result);
    }

    public function testCanIndexBy(): void
    {
        $array = [
            ['name' => 'moe', 'age' => 40],
            ['name' => 'larry', 'age' => 50],
            ['name' => 'curly', 'age' => 60],
        ];
        $expected = [
            40 => ['name' => 'moe', 'age' => 40],
            50 => ['name' => 'larry', 'age' => 50],
            60 => ['name' => 'curly', 'age' => 60],
        ];
        static::assertSame($expected, A::create($array)->indexBy('age')->getArray());
    }

    public function testCanIndexByViaYield(): void
    {
        $array = [
            ['name' => 'moe', 'age' => 40],
            ['name' => 'larry', 'age' => 50],
            ['name' => 'curly', 'age' => 60],
        ];
        $expected = [
            40 => ['name' => 'moe', 'age' => 40],
            50 => ['name' => 'larry', 'age' => 50],
            60 => ['name' => 'curly', 'age' => 60],
        ];

        $result = [];
        foreach (A::create($array)->indexBy('age')->getGenerator() as $key => $value) {
            $result[$key] = $value;
        }
        static::assertSame($expected, $result);
    }

    public function testChangeKeyCase(): void
    {
        // upper

        $array = [
            'foo'   => 'a',
            1       => 'b',
            0       => 'c',
            'Foo'   => 'd',
            'FOO'   => 'e',
            'ΣΣΣ'   => 'f',
            'Κόσμε' => 'g',
        ];

        $arrayy = A::create($array)->changeKeyCase(\CASE_UPPER);
        $result = $arrayy->getArray();

        $expected = [
            'FOO'   => 'e',
            1       => 'b',
            0       => 'c',
            'ΣΣΣ'   => 'f',
            'ΚΌΣΜΕ' => 'g',
        ];

        static::assertSame($expected, $result);

        // lower

        $array = [
            'foo'   => 'a',
            1       => 'b',
            0       => 'c',
            'Foo'   => 'd',
            'FOO'   => 'e',
            'ΣΣΣ'   => 'f',
            'Κόσμε' => 'g',
        ];

        $arrayy = A::create($array)->changeKeyCase(\CASE_LOWER);
        $result = $arrayy->getArray();

        $expected = [
            'foo'   => 'e',
            1       => 'b',
            0       => 'c',
            'σσσ'   => 'f',
            'κόσμε' => 'g',
        ];

        static::assertSame($expected, $result);
    }

    public function testChangeKeyCaseUsesUnicodeSimpleMappingForSpecialCases(): void
    {
        // Simple case mapping must not apply PHP 8.3's contextual final sigma rule.
        $lower = A::create(['ΟΣ' => 'word'])->changeKeyCase(\CASE_LOWER);
        static::assertSame(['οσ' => 'word'], $lower->toArray());

        // Full uppercasing can expand ß to SS; simple mapping preserves key length.
        $upper = A::create(['Straße' => 'street'])->changeKeyCase(\CASE_UPPER);
        $keys = \array_keys($upper->toArray());
        static::assertCount(1, $keys);
        static::assertSame(6, \mb_strlen((string) $keys[0], 'UTF-8'));
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testChunk(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->chunk(2);
        $resultArray = \array_chunk($array, 2);

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArray);

        // ---

        $arrayy = new A([-9, -8, -7, 1.32]);
        $result = $arrayy->chunk(2);

        static::assertSame([[-9, -8], [-7, 1.32]], $result->getArray());
        static::assertSame([[-9], [-8], [-7], [1.32]], $arrayy->chunk(1)->getArray());
    }

    /**
     * @dataProvider cleanProvider()
     *
     * @param array $array
     * @param array $result
     */
    public function testClean($array, $result): void
    {
        $arrayy = A::create($array);

        static::assertSame($result, $arrayy->clean()->getArray(), 'tested: ' . \print_r($array, true));
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testClear(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->clear();

        self::assertMutable($arrayy, $resultArrayy, []);
    }

    public function testColumn(): void
    {
        $rows = [0 => ['id' => '3', 'title' => 'Foo', 'date' => '2013-03-25']];

        static::assertSame(A::create($rows)->getArray(), A::create($rows)->getColumn(null, 0)->getArray());
        static::assertSame(A::create($rows)->getArray(), A::create($rows)->getColumn(null)->getArray());
        static::assertSame(A::create($rows)->getArray(), A::create($rows)->getColumn()->getArray());

        $expected = [
            0 => '3',
        ];
        static::assertSame(A::create($expected)->getArray(), A::create($rows)->getColumn('id')->getArray());

        // ---

        $rows = [
            456 => ['id' => '3', 'title' => 'Foo', 'date' => '2013-03-25'],
            457 => ['id' => '5', 'title' => 'Bar', 'date' => '2012-05-20'],
        ];

        $expected = [
            3 => 'Foo',
            5 => 'Bar',
        ];
        static::assertSame(A::create($expected)->getArray(), A::create($rows)->getColumn('title', 'id')->getArray());

        $expected = [
            0 => 'Foo',
            1 => 'Bar',
        ];
        static::assertSame(A::create($expected)->getArray(), A::create($rows)->getColumn('title', null)->getArray());

        // pass null as second parameter to get back all columns indexed by third parameter
        $expected1 = [
            3 => ['id' => '3', 'title' => 'Foo', 'date' => '2013-03-25'],
            5 => ['id' => '5', 'title' => 'Bar', 'date' => '2012-05-20'],
        ];
        static::assertSame(A::create($expected1)->getArray(), A::create($rows)->getColumn(null, 'id')->getArray());

        // pass null as second parameter and bogus third param to get back zero-indexed array of all columns
        $expected2 = [
            ['id' => '3', 'title' => 'Foo', 'date' => '2013-03-25'],
            ['id' => '5', 'title' => 'Bar', 'date' => '2012-05-20'],
        ];
        static::assertSame(A::create($expected2)->getArray(), A::create($rows)->getColumn(null, 'foo')->getArray());

        // pass null as second parameter and no third param to get back array_values(input) (same as $expected2)
        static::assertSame(A::create($expected2)->getArray(), A::create($rows)->getColumn(null)->getArray());
    }

    public function testCompareToPhpArray(): void
    {
        $initArray = [
            'fruit' => [
                'orange',
                'avocado',
                'cherry',
            ],
        ];

        $arrayy = Arrayy::create($initArray)
            ->appendArrayValues(['pear', 'avocado'], 'fruit')
            ->get('fruit')
            ->uniqueKeepIndex()
            ->walk(
                static function (&$value) {
                    $value .= '*';
                },
                true
            )
            ->filter(
                static function ($value) {
                    return \strpos($value, 'a') !== false;
                }
            );

        static::assertSame([0 => 'orange*', 1 => 'avocado*', 3 => 'pear*'], $arrayy->getArray());
    }

    public function testConstruct(): void
    {
        $testArray = ['foo bar', 'UTF-8'];
        $arrayy = new A($testArray);
        self::assertArrayy($arrayy);
        static::assertSame('foo bar,UTF-8', (string) $arrayy);
    }

    public function testConstructWithArray(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new A(new \stdClass());
        static::fail('Expecting exception when the constructor is passed an array');
    }

    /**
     * @dataProvider containsOnlyProvider()
     *
     * @param array $array
     * @param mixed $value
     * @param bool  $expected
     */
    public function testContainsOnly($array, $value, $expected): void
    {
        $arrayy = new A($array);

        static::assertSame($expected, $arrayy->containsOnly($value));
    }

    /**
     * @dataProvider containsProvider()
     *
     * @param array $array
     * @param mixed $value
     * @param bool  $expected
     */
    public function testContains($array, $value, $expected): void
    {
        $arrayy = new A($array);

        static::assertSame($expected, $arrayy->contains($value));
        static::assertSame($expected, $arrayy->containsValue($value)); // alias
        static::assertSame($expected, $arrayy->containsValueRecursive($value)); // alias
    }

    /**
     * @dataProvider containsCaseInsensitiveProvider()
     *
     * @param array $array
     * @param mixed $value
     * @param bool  $expected
     */
    public function testContainsCaseInsensitive($array, $value, $expected): void
    {
        $arrayy = new A($array);

        static::assertSame($expected, $arrayy->containsCaseInsensitive($value));
        static::assertSame($expected, $arrayy->containsCaseInsensitive($value, true));
    }

    /**
     * @dataProvider containsCaseInsensitiveProviderRecursive()
     *
     * @param array $array
     * @param mixed $value
     * @param bool  $expected
     */
    public function testContainsCaseInsensitiveRecursive($array, $value, $expected): void
    {
        $arrayy = new A($array);

        static::assertSame($expected, $arrayy->containsCaseInsensitive($value, true), 'tested: ' . \print_r($value, true));
    }

    public function testContainsKeys(): void
    {
        static::assertTrue(A::create(['a' => 0, 'b' => 1, 'd' => ['c' => 2]])->containsKeys(['a', 'b', 'c'], true));
        static::assertFalse(A::create(['a' => 0, 'b' => 1, 'd' => ['c' => 2]])->containsKeys(['a', 'b', 'c'], false));
        static::assertTrue(A::create(['a' => 0, 'b' => 1, 'd' => ['c' => 2]])->containsKeys(['a', 'b'], false));
        static::assertTrue(A::create(['a' => 0, 'b' => 1, 'c' => 2])->containsKeys(['a', 'b'], true));
        static::assertTrue(A::create(['a' => 0, 'b' => 1, 'c' => 2])->containsKeys(['a', 'b']));
        static::assertFalse(A::create(['a' => 0, 'b' => 1, 'd' => 2])->containsKeys(['a', 'b', 'c']));
        static::assertFalse(A::create(['a' => 0, 'b' => 1, 'e' => ['d' => 2]])->containsKeys(['a', 'b', 'c'], true));
        static::assertTrue(A::create([])->containsKeys([]));
        static::assertTrue(A::create(['a' => 0, 'b' => 1, 'c' => 2])->containsKeys([]));
        static::assertFalse(A::create([])->containsKeys(['a', 'b', 'c']));
    }

    public function testPull(): void
    {
        static::assertSame([0, 1, null], A::create(['a' => 0, 'b' => 1, 'd' => ['c' => 2]])->pull(['a', 'b', 'foo']));
        static::assertSame([0, 1], A::create(['a' => 0, 'b' => 1, 'd' => ['c' => 2]])->pull(['a', 'b']));
        static::assertSame([], A::create([])->pull([]));
        static::assertSame([], A::create(['a' => 0, 'b' => 1, 'd' => ['c' => 2]])->pull([]));
        static::assertSame(0, A::create(['a' => 0, 'b' => 1, 'd' => ['c' => 2]])->pull('a'));
        static::assertSame([null, null, null], A::create([])->pull(['a', 'b', 'c']));

        // ---

        $test = A::create(['a' => 0, 'b' => 1, 'd' => ['c' => 2]]);
        static::assertSame([0, 1, null], $test->pull(['a', 'b', 'foo']));
        static::assertSame(['d' => ['c' => 2]], $test->getArray());
    }

    public function testContainsKeysRecursive(): void
    {
        static::assertTrue(A::create(['a' => 0, 'b' => 1, ['c' => 2]])->containsKeysRecursive(['a', 'b', 'c']));
        static::assertTrue(A::create(['a' => 0, 'b' => 1, ['c' => 2]])->containsKeysRecursive(['a', 'b']));
        static::assertTrue(A::create(['a' => 0, 'b' => 1, ['c' => [2]]])->containsKeysRecursive(['a', 'b', 'c']));
        static::assertFalse(A::create(['a' => 0, 'b' => 1, ['d' => 2]])->containsKeysRecursive(['a', 'b', 'c']));
        static::assertTrue(A::create([])->containsKeysRecursive([]));
        static::assertTrue(A::create(['a' => 0, 'b' => 1, ['c' => 2]])->containsKeysRecursive([]));
        static::assertFalse(A::create([])->containsKeysRecursive(['a', 'b', 'c']));

        // ---

        static::assertTrue(A::create(['a' => 0, 'b' => 1, ['c' => 2]])->containsKeys(['a', 'b', 'c'], true));
        static::assertTrue(A::create(['a' => 0, 'b' => 1, ['c' => 2]])->containsKeys(['a', 'b'], true));
        static::assertTrue(A::create(['a' => 0, 'b' => 1, ['c' => [2]]])->containsKeys(['a', 'b', 'c'], true));
        static::assertFalse(A::create(['a' => 0, 'b' => 1, ['d' => 2]])->containsKeys(['a', 'b', 'c'], true));
        static::assertTrue(A::create([])->containsKeys([], true));
        static::assertTrue(A::create(['a' => 0, 'b' => 1, ['c' => 2]])->containsKeys([], true));
        static::assertFalse(A::create([])->containsKeys(['a', 'b', 'c'], true));

        // ---

        static::assertTrue(A::create(['a' => 0, 'b' => 1, 'c' => 2])->containsKeys(['a', 'b'], true));
        static::assertFalse(A::create(['a' => 0, 'b' => 1, 'd' => 2])->containsKeys(['a', 'b', 'c'], true));
        static::assertTrue(A::create([])->containsKeys([], true));
        static::assertTrue(A::create(['a' => 0, 'b' => 1, 'c' => 2])->containsKeys([], true));
        static::assertFalse(A::create([])->containsKeys(['a', 'b', 'c'], true));
    }

    /**
     * @dataProvider containsProviderRecursive()
     *
     * @param array $array
     * @param mixed $value
     * @param bool  $expected
     */
    public function testContainsRecursive($array, $value, $expected): void
    {
        $arrayy = new A($array);

        static::assertSame($expected, $arrayy->contains($value, true));
        static::assertSame($expected, $arrayy->containsValueRecursive($value)); // alias
    }

    public function testContainsValues(): void
    {
        static::assertTrue(A::create(['a', 'b', 'c'])->containsValues(['a', 'b']));
        static::assertFalse(A::create(['a', 'b', 'd'])->containsValues(['a', 'b', 'c']));
        static::assertTrue(A::create([])->containsValues([]));
        static::assertTrue(A::create(['a', 'b', 'c'])->containsValues([]));
        static::assertFalse(A::create([])->containsValues(['a', 'b', 'c']));
    }

    /**
     * @dataProvider countProvider()
     *
     * @param array $array
     * @param int   $expected
     */
    public function testCount($array, $expected): void
    {
        $arrayy = new A($array);

        /** @noinspection PhpUnitTestsInspection */
        static::assertCount($expected, $arrayy);
        static::assertSame($expected, $arrayy->count());
        static::assertSame($expected, $arrayy->size());
        static::assertSame($expected, $arrayy->length());
    }

    /**
     * @dataProvider countProviderRecursive()
     *
     * @param array $array
     * @param int   $expected
     */
    public function testCountRecursive($array, $expected): void
    {
        $arrayy = new A($array);

        static::assertSame($expected, $arrayy->count(\COUNT_RECURSIVE));
        static::assertSame($expected, $arrayy->size(\COUNT_RECURSIVE));
        static::assertSame($expected, $arrayy->sizeRecursive());
        static::assertSame($expected, $arrayy->length(\COUNT_RECURSIVE));
    }

    public function testCountValues(): void
    {
        $array = ['foo', 'lall', 'bar', 'bar', 'foo', 'bar'];
        $arrayy = new A($array);

        $expected = ['foo' => 2, 'lall' => 1, 'bar' => 3];
        static::assertSame($expected, $arrayy->countValues()->getArray());
    }

    public function testCreateByReference(): void
    {
        $testArray = ['foo bar', 'UTF-8'];
        $arrayy = new A();
        $arrayy->createByReference($testArray);
        $arrayy['foo'] = 'bar';

        static::assertSame(['foo bar', 'UTF-8', 'foo' => 'bar'], $testArray);
        static::assertSame($testArray, $arrayy->toArray());
    }

    /**
     * @return array<string, array{0: \Closure(A<string, int, array<string, int>>): mixed}>
     */
    public function copyOfAReferenceProvider(): array
    {
        $compare = static fn (int|string $a, int|string $b): int => $a <=> $b;

        return [
            'clone'                       => [static fn (A $arrayy): A => (clone $arrayy)->set('a', 9)],
            'get()'                       => [static fn (A $arrayy): A => $arrayy->get()->set('a', 9)],
            'arsortImmutable()'           => [static fn (A $arrayy): A => $arrayy->arsortImmutable()],
            'asortImmutable()'            => [static fn (A $arrayy): A => $arrayy->asortImmutable()],
            'customSortKeysImmutable()'   => [static fn (A $arrayy): A => $arrayy->customSortKeysImmutable($compare)],
            'customSortValuesImmutable()' => [static fn (A $arrayy): A => $arrayy->customSortValuesImmutable($compare)],
            'krsortImmutable()'           => [static fn (A $arrayy): A => $arrayy->krsortImmutable()],
            'ksortImmutable()'            => [static fn (A $arrayy): A => $arrayy->ksortImmutable()],
            'natcasesortImmutable()'      => [static fn (A $arrayy): A => $arrayy->natcasesortImmutable()],
            'natsortImmutable()'          => [static fn (A $arrayy): A => $arrayy->natsortImmutable()],
            'rsortImmutable()'            => [static fn (A $arrayy): A => $arrayy->rsortImmutable()],
            'sortImmutable()'             => [static fn (A $arrayy): A => $arrayy->sortImmutable()],
            'sortKeysImmutable()'         => [static fn (A $arrayy): A => $arrayy->sortKeysImmutable()],
            'uasortImmutable()'           => [static fn (A $arrayy): A => $arrayy->uasortImmutable($compare)],
            'uksortImmutable()'           => [static fn (A $arrayy): A => $arrayy->uksortImmutable($compare)],
        ];
    }

    /**
     * A copy has its own array, also after createByReference().
     *
     * @dataProvider copyOfAReferenceProvider
     */
    public function testCopyOfAReferenceDoesNotChangeTheOriginal(\Closure $changeCopy): void
    {
        $array = ['c' => 3, 'a' => 1, 'b' => 2];
        $arrayy = (new A())->createByReference($array);

        static::assertNotSame($array, $changeCopy($arrayy)->toArray(), 'the copy is changed');
        static::assertSame(['c' => 3, 'a' => 1, 'b' => 2], $array);

        // the object itself still writes into the array of the caller
        $arrayy->set('d', 4);
        static::assertSame(['c' => 3, 'a' => 1, 'b' => 2, 'd' => 4], $array);
    }

    public function testCreateFromJsonApiResponse(): void
    {
        $str = '
        {
            "type": "person",
            "location": {
                "primary": { 
                    "city":"bakersfield",
                    "state":"ca"
                }
            }
        }';

        $arrayy = A::createFromJson($str);

        $expected = [
            'type'     => 'person',
            'location' => [
                'primary' => [
                    'city'  => 'bakersfield',
                    'state' => 'ca',
                ],
            ],
        ];

        // test JSON -> Array
        static::assertSame($expected, $arrayy->getArray());

        // test Array -> JSON
        static::assertSame(
            \str_replace([' ', "\n", "\n\r", "\r"], '', $str),
            $arrayy->toJson()
        );
    }

    public function testCreateFromJson(): void
    {
        $str = '
    {"employees":[
      {"firstName":"John", "lastName":"Doe"},
      {"firstName":"Anna", "lastName":"Smith"},
      {"firstName":"Peter", "lastName":"Jones"}
    ]}';

        $arrayy = A::createFromJson($str);

        $expected = [
            'employees' => [
                0 => [
                    'firstName' => 'John',
                    'lastName'  => 'Doe',
                ],
                1 => [
                    'firstName' => 'Anna',
                    'lastName'  => 'Smith',
                ],
                2 => [
                    'firstName' => 'Peter',
                    'lastName'  => 'Jones',
                ],
            ],
        ];

        // test JSON -> Array
        static::assertSame($expected, $arrayy->getArray());

        // test Array -> JSON
        static::assertSame(
            \str_replace([' ', "\n", "\n\r", "\r"], '', $str),
            $arrayy->toJson()
        );
    }

    /**
     * @dataProvider stringWithSeparatorProvider
     *
     * @param string                $string
     * @param non-empty-string|null $separator
     */
    public function testCreateFromString($string, $separator): void
    {
        if ($separator !== null) {
            $array = \explode($separator, $string);
        } else {
            $array = [$string];
        }
        \assert(\is_array($array));

        $arrayy = new A($array);

        $resultArrayy = A::createFromString($string, $separator);

        self::assertImmutable($arrayy, $resultArrayy, $array, $array);
    }

    public function testCreateFromTraversableImmutable(): void
    {
        $array = ['recipe' => 'pancakes', 'egg', 'milk', 'flour'];
        $iterator = new \ArrayIterator($array);
        $arrayy = new A($array);

        $resultArrayy = A::createFromTraversableImmutable($iterator);

        self::assertImmutable($arrayy, $resultArrayy, $array, $array);
    }

    public function testCreateFromStringRegEx(): void
    {
        $str = '
    [2016-03-02 02:37:39] WARN  main : router: error in file-name: jquery.min.map
    [2016-03-02 02:39:07] WARN  main : router: error in file-name: jquery.min.map
    [2016-03-02 02:44:01] WARN  main : router: error in file-name: jquery.min.map
    [2016-03-02 02:45:21] WARN  main : router: error in file-name: jquery.min.map
    ';

        $arrayy = A::createFromString($str, null, '/\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\].*/');

        $expected = [
            '[2016-03-02 02:37:39] WARN  main : router: error in file-name: jquery.min.map',
            '[2016-03-02 02:39:07] WARN  main : router: error in file-name: jquery.min.map',
            '[2016-03-02 02:44:01] WARN  main : router: error in file-name: jquery.min.map',
            '[2016-03-02 02:45:21] WARN  main : router: error in file-name: jquery.min.map',
        ];

        // test String -> Array
        static::assertSame($expected, $arrayy->getArray());
    }

    public function testCreateFromStringSimple(): void
    {
        $str = 'John, Doe, Anna, Smith';

        $arrayy = A::createFromString($str, ',');

        $expected = ['John', 'Doe', 'Anna', 'Smith'];

        // test String -> Array
        static::assertSame($expected, $arrayy->getArray());
    }

    public function testCreateWithRange(): void
    {
        $arrayy1 = A::createWithRange(2, 7);
        $array1 = \range(2, 7);
        $arrayy2 = A::createWithRange('d', 'h');
        $array2 = \range('d', 'h');
        $arrayy3 = A::createWithRange(22, 11, 2);
        $array3 = \range(22, 11, 2);
        $arrayy4 = A::createWithRange('y', 'k', 2);
        $array4 = \range('y', 'k', 2);

        static::assertSame($array1, $arrayy1->toArray());
        static::assertSame($array2, $arrayy2->toArray());
        static::assertSame($array3, $arrayy3->toArray());
        static::assertSame($array4, $arrayy4->toArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testCustomSort(array $array): void
    {
        $callable = static function ($a, $b) {
            if ($a === $b) {
                return 0;
            }

            return ($a < $b) ? -1 : 1;
        };

        $arrayy = new A($array);
        $resultArrayy = $arrayy->customSortValues($callable);
        $resultArray = $array;
        \usort($resultArray, $callable);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testCustomSortImmutable(array $array): void
    {
        $callable = static function ($a, $b) {
            if ($a === $b) {
                return 0;
            }

            return ($a < $b) ? -1 : 1;
        };

        $arrayy = new A($array);
        $resultArrayy = $arrayy->customSortValuesImmutable($callable);
        $resultArray = $array;
        \usort($resultArray, $callable);

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArray);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testCustomSortKeys(array $array): void
    {
        $callable = static function ($a, $b) {
            if ($a === $b) {
                return 0;
            }

            return ($a > $b) ? -1 : 1;
        };

        $arrayy = new A($array);
        $resultArrayy = $arrayy->customSortKeys($callable);
        $resultArray = $array;
        \uksort($resultArray, $callable);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);

        // ---

        $arrayV2 = new A($array);
        $resultArrayV2 = $arrayV2->uksort($callable);

        self::assertMutable($arrayy, $resultArrayy, $resultArrayV2->getArray());
    }

    public function testCustomSortKeysSimple(): void
    {
        $callable = static function ($a, $b) {
            if ($a === $b) {
                return 0;
            }

            return ($a > $b) ? 1 : -1;
        };

        // customSortKeys

        $input = [
            'three' => 3,
            'one'   => 1,
            'two'   => 2,
        ];
        $arrayy = new A($input);
        $resultArrayy = $arrayy->customSortKeys($callable);
        $expected = [
            'one'   => 1,
            'three' => 3,
            'two'   => 2,
        ];
        static::assertSame($expected, $resultArrayy->getArray());

        // uksort

        $input = [
            'three' => 3,
            'one'   => 1,
            'two'   => 2,
        ];
        $arrayy = new A($input);
        $arrayy->uksort($callable);
        $expected = [
            'one'   => 1,
            'three' => 3,
            'two'   => 2,
        ];
        static::assertSame($expected, $arrayy->getArray());

        // ---

        $input = [
            'three' => 3,
            'one'   => 1,
            'two'   => 2,
        ];
        $arrayy = new A($input);
        $resultArrayy = $arrayy->uksortImmutable($callable);
        $expected = [
            'one'   => 1,
            'three' => 3,
            'two'   => 2,
        ];
        static::assertSame($expected, $resultArrayy->getArray());
        self::assertImmutable($arrayy, $resultArrayy, $input, $resultArrayy->getArray());
    }

    public function testCustomSortValuesByDateTimeObject(): void
    {
        $birthDates = [
            ['Lucienne Adkisson', \date_create('2017-10-17')],
            ['Sheryll Nestle', \date_create('2017-02-16')],
            ['Tim Pittman', \date_create('2017-07-29')],
            ['Elmer Letts', \date_create('2017-12-01')],
            ['Gino Massengale', \date_create('2017-04-16')],
            ['Jeremy Wiggs', \date_create('2017-09-17')],
            ['Julian Bulloch', \date_create('2017-06 -21')],
            ['Joella Hinshaw', \date_create('2017-06-25')],
            ['Mamie Burchill', \date_create('2017-11-15')],
            ['Constance Segers', \date_create('2017-06-30')],
            ['Jessy Pinkmann', \date_create('2017-09-11')],
            ['Dudley Currie', \date_create('2017-02-10')],
        ];

        $birthDatesAraayy = new Arrayy($birthDates);

        $currentDate = new \DateTime('2017-09-11');
        $format = 'Y-m-d H:i:s';

        /**
         * sort by date - helper-function
         *
         * @param array $a
         * @param array $b
         *
         * @return int
         */
        $closureSort = static function ($a, $b) use ($format) {
            /* @var \DateTime $aDate  */
            /* @var \DateTime $bDate */
            $aDate = $a[1];
            $bDate = $b[1];

            if ($aDate->format($format) === $bDate->format($format)) {
                return 0;
            }

            return $aDate->format($format) > $bDate->format($format) ? -1 : 1;
        };

        /**
         * reduce by date - helper-function
         *
         * @param array $resultArray
         * @param array $value
         *
         * @return array
         */
        $closureReduce = static function ($resultArray, $value) use ($currentDate) {
            /* @var $valueDate \DateTime */
            $valueDate = $value[1];
            $valueDateInterval = $currentDate->diff($valueDate);

            if ($valueDateInterval->format('%R%a') >= 0) {
                $resultArray['thisYear'][] = $value;
            } else {
                $value[1] = $valueDate->modify('+1 year');

                $resultArray['nextYear'][] = $value;
            }

            return $resultArray;
        };

        //
        // reduce && sort the array
        //

        /* @var $resultMatch Arrayy|Arrayy[] */
        $resultMatch = $birthDatesAraayy->reduce($closureReduce);

        $thisYear = $resultMatch['thisYear']->customSortValues($closureSort);
        $nextYear = $resultMatch['nextYear']->customSortValues($closureSort);

        $resultMatch = $nextYear->reverse()->mergePrependNewIndex($thisYear->reverse()->getArray());

        //
        // check the result
        //

        $result = [];
        foreach ($resultMatch->getArray() as $key => $value) {
            $result[$key][] = $value[0];
            $result[$key][] = $value[1]->format('Y-m-d');
        }

        static::assertSame(
            [
                ['Jessy Pinkmann', \date_create('2017-09-11')->format('Y-m-d')],
                ['Jeremy Wiggs', \date_create('2017-09-17')->format('Y-m-d')],
                ['Lucienne Adkisson', \date_create('2017-10-17')->format('Y-m-d')],
                ['Mamie Burchill', \date_create('2017-11-15')->format('Y-m-d')],
                ['Elmer Letts', \date_create('2017-12-01')->format('Y-m-d')],
                ['Dudley Currie', \date_create('2018-02-10')->format('Y-m-d')],
                ['Sheryll Nestle', \date_create('2018-02-16')->format('Y-m-d')],
                ['Gino Massengale', \date_create('2018-04-16')->format('Y-m-d')],
                ['Julian Bulloch', \date_create('2018-06 -21')->format('Y-m-d')],
                ['Joella Hinshaw', \date_create('2018-06-25')->format('Y-m-d')],
                ['Constance Segers', \date_create('2018-06-30')->format('Y-m-d')],
                ['Tim Pittman', \date_create('2018-07-29')->format('Y-m-d')],
            ],
            $result
        );
    }

    /**
     * @dataProvider diffProvider()
     *
     * @param array $array
     * @param array $arrayNew
     * @param array $result
     */
    public function testDiff($array, $arrayNew, $result): void
    {
        $arrayy = A::create($array)->diff($arrayNew);

        static::assertSame($result, $arrayy->getArray(), 'tested: ' . \print_r($array, true));
    }

    /**
     * @dataProvider diffKeyProvider()
     *
     * @param array $array
     * @param array $arrayNew
     * @param array $result
     */
    public function testDiffKey($array, $arrayNew, $result): void
    {
        $arrayy = A::create($array)->diffKey($arrayNew);

        static::assertSame($result, $arrayy->getArray(), 'tested: ' . \print_r($array, true));
    }

    /**
     * @dataProvider diffKeyAndValueProvider()
     *
     * @param array $array
     * @param array $arrayNew
     * @param array $result
     */
    public function testDiffKeyAndValue($array, $arrayNew, $result): void
    {
        $arrayy = A::create($array)->diffKeyAndValue($arrayNew);

        static::assertSame($result, $arrayy->getArray(), 'tested: ' . \print_r($array, true));
    }

    public function testDiffRecursive(): void
    {
        $testArray1 = [
            'test1' => ['lall'],
            'test2' => ['lall'],
        ];

        $testArray2 = [
            'test1' => ['lall'],
            'test2' => ['lall'],
        ];

        static::assertSame(
            (new A([]))->getArray(),
            A::create($testArray1)->diffRecursive($testArray2)->getArray()
        );

        $testArray1 = [
            'test1' => ['lall'],
            'test3' => ['lall'],
        ];

        $testArray2 = [
            'test1' => ['lall'],
            'test2' => ['lall'],
        ];

        static::assertSame(
            (new A(['test3' => ['lall']]))->getArray(),
            A::create($testArray1)->diffRecursive($testArray2)->getArray()
        );

        $testArray1 = [
            'test1' => ['lall'],
            'test2' => ['lall'],
        ];

        $testArray2 = [
            'test1' => ['lall'],
            'test2' => ['foo'],
        ];

        static::assertSame(
            (new A(['test2' => ['lall']]))->getArray(),
            A::create($testArray1)->diffRecursive($testArray2)->getArray()
        );

        $testArray1 = [1 => [1 => 1], 2 => [2 => 2]];
        $testArray2 = [1 => [1 => 1]];

        static::assertSame(
            (new A([2 => [2 => 2]]))->getArray(),
            A::create($testArray1)->diffRecursive($testArray2)->getArray()
        );

        $testArray1 = [1 => [1 => 1], 2 => new A([2 => [2 => 2]])];
        $testArray2 = [1 => [1 => 1], 2 => [2 => [2 => 2]]];

        static::assertSame(
            (new A([]))->getArray(),
            A::create($testArray1)->diffRecursive($testArray2)->getArray()
        );
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testDiffWith(array $array): void
    {
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($array);
        $resultArrayy = $arrayy->diff($secondArray);
        $resultArray = \array_diff($array, $secondArray);

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArray);
    }

    public function testDivide(): void
    {
        $arrayy = new A(['id' => 999, 'name' => 'flux', 'group' => null, 'value' => 6868, 'when' => '2015-01-01']);
        $arrayyResult = new A(['id', 'name', 'group', 'value', 'when', 999, 'flux', '', 6868, '2015-01-01']);

        static::assertSame($arrayyResult->toString(), $arrayy->divide()->toString());
    }

    public function testEach(): void
    {
        $array = [1 => 'bar', 'foo' => 'foo'];
        $arrayy = A::create($array);

        $closure = static function ($value, $key) {
            return $key . ':' . $value;
        };

        $under = $arrayy->each($closure);
        $result = [1 => '1:bar', 'foo' => 'foo:foo'];
        static::assertSame($result, $under->getArray(), 'tested: ' . \print_r($array, true));
    }

    public function testEmptyConstruct(): void
    {
        $arrayy = new A();
        self::assertArrayy($arrayy);
        static::assertSame('', (string) $arrayy);
    }

    public function testExchangeArray(): void
    {
        $input = [
            'three' => 3,
            'one'   => 1,
            'two'   => 2,
        ];
        $arrayy = new A($input);
        $arrayy->exchangeArray('foo');

        static::assertSame(['foo'], $arrayy->getArray());
        static::assertSame(['foo'], $arrayy->getArrayCopy());
    }

    /**
     * @dataProvider fillWithDefaultsProvider()
     *
     * @param array $array
     * @param int   $num
     * @param mixed $default
     * @param array $expected
     */
    public function testFillWithDefaults($array, $num, $default, $expected): void
    {
        $arrayy = new A($array);

        $result = $arrayy->fillWithDefaults($num, $default);

        // test for immutable
        static::assertNotSame($result, $arrayy);

        // test for logic
        static::assertSame($expected, $result->getArray());
    }

    public function testFillWithDefaultsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $arrayy = new A([1, 2, 3]);

        $arrayy->fillWithDefaults(-1);
    }

    public function testIsEqual(): void
    {
        $arrayy = new A([1, 2, 3]);

        static::assertTrue($arrayy->isEqual([1, 2, 3]));
        static::assertFalse($arrayy->isEqual([3, 2, 3]));
        static::assertFalse($arrayy->isEqual([3, 2, 1]));
    }

    public function testFilter(): void
    {
        if (!\defined('ARRAY_FILTER_USE_BOTH')) {
            \define('ARRAY_FILTER_USE_BOTH', 1);
        }

        if (!\defined('ARRAY_FILTER_USE_KEY')) {
            \define('ARRAY_FILTER_USE_KEY', 2);
        }

        $under = A::create([1, 2, 3, 4])->filter(
            static function ($value) {
                return $value % 2 !== 0;
            }
        );
        static::assertSame([0 => 1, 2 => 3], $under->getArray());

        // ---

        $under = A::create([1, 2, 3, 4])->filter();
        static::assertSame([1, 2, 3, 4], $under->getArray());

        $under = A::create([0 => 1, 1 => false, 2 => 3, 3 => 4])->filter();
        static::assertSame([0 => 1, 2 => 3, 3 => 4], $under->getArray());

        // ---

        $under = A::create([0 => 1, 1 => 2, 2 => 3, 3 => 4])->filter(
            static function ($value) {
                return $value % 2 !== 0;
            },
            \ARRAY_FILTER_USE_KEY
        );
        static::assertSame([1 => 2, 3 => 4], $under->getArray());

        // ---

        $under = A::create([0 => 1, 1 => 2, 2 => 3, 3 => 4, 7 => 7])->filter(
            /* @phpstan-ignore argument.type */
            static function ($key, $value): bool {
                return ($value % 2 !== 0) && ($key & 2 !== 0);
            },
            \ARRAY_FILTER_USE_BOTH
        );
        static::assertSame([7 => 7], $under->getArray());

        // ---

        $under = A::create([0 => 1, 1 => 2, 2 => 3, 3 => 4, 7 => 7])->filter(
            static function ($value) {
                return $value % 2 !== 0;
            },
            0
        );
        static::assertSame([0 => 1, 2 => 3, 7 => 7], $under->getArray());
    }

    public function testFilterBy(): void
    {
        $a = [
            ['id' => 123, 'name' => 'foo', 'group' => 'primary', 'value' => 123456, 'when' => '2014-01-01'],
            ['id' => 456, 'name' => 'bar', 'group' => 'primary', 'value' => 1468, 'when' => '2014-07-15'],
            ['id' => 499, 'name' => 'baz', 'group' => 'secondary', 'value' => 2365, 'when' => '2014-08-23'],
            ['id' => 789, 'name' => 'ter', 'group' => 'primary', 'value' => 2468, 'when' => '2010-03-01'],
            ['id' => 888, 'name' => 'qux', 'value' => 6868, 'when' => '2015-01-01'],
            ['id' => 999, 'name' => 'flux', 'group' => null, 'value' => 6868, 'when' => '2015-01-01'],
        ];

        $arrayy = new A($a);

        $b = $arrayy->filterBy('name', 'baz');
        static::assertCount(1, $b);
        /** @noinspection OffsetOperationsInspection */
        static::assertSame(2365, $b[0]['value']);

        $b = $arrayy->filterBy('name', ['baz']);
        static::assertCount(1, $b);
        /** @noinspection OffsetOperationsInspection */
        static::assertSame(2365, $b[0]['value']);

        $c = $arrayy->filterBy('value', 2468);
        static::assertCount(1, $c);
        /** @noinspection OffsetOperationsInspection */
        static::assertSame('primary', $c[0]['group']);

        $d = $arrayy->filterBy('group', 'primary');
        static::assertCount(3, $d);

        $e = $arrayy->filterBy('value', 2000, 'lt');
        static::assertCount(1, $e);
        /** @noinspection OffsetOperationsInspection */
        static::assertSame(1468, $e[0]['value']);

        $e = $arrayy->filterBy('value', [2468, 2365], 'contains');
        static::assertCount(2, $e);

        // ---

        $e = $arrayy->findBy('value', [2468, 2365], 'contains');
        static::assertCount(2, $e);

        $e = $arrayy->findBy('value', 2468);
        static::assertCount(1, $e);
    }

    /**
     * @dataProvider findProvider()
     *
     * @param array       $array
     * @param mixed       $search
     * @param false|mixed $result
     */
    public function testFind($array, $search, $result): void
    {
        $closure = static function ($value) use ($search) {
            return $value === $search;
        };

        $arrayy = A::create($array);
        $resultMatch = $arrayy->find($closure);

        static::assertSame($result, $resultMatch, 'tested:' . \print_r($array, true));
    }

    /**
     * @return array
     */
    public function findKeyProvider(): array
    {
        return [
            [[], null, false],
            [[false], false, 0],
            [[true], true, 0],
            [[-9, 1, 2], -9, 0],
            [[-9, 1, 2], 1, 1],
            [[-9, 1, 2], 2, 2],
            [[-9, 1, 2], 99, false],
            [[1.18], 1.18, 0],
            [['string', 'foo', 'lall'], 'foo', 1],
            [['a' => 'foo', 'b' => 'bar'], 'bar', 'b'],
            [['a' => 'foo', 'b' => 'bar'], 'baz', false],
        ];
    }

    /**
     * @dataProvider findKeyProvider()
     *
     * @param array       $array
     * @param mixed       $search
     * @param false|mixed $result
     */
    public function testFindKey($array, $search, $result): void
    {
        $closure = static function ($value) use ($search) {
            return $value === $search;
        };

        $arrayy = A::create($array);
        $resultMatch = $arrayy->findKey($closure);

        static::assertSame($result, $resultMatch, 'tested:' . \print_r($array, true));
    }

    public function testFindKeyWithKeyParameter(): void
    {
        // Verify that the key parameter is correctly passed to the closure
        $array = ['a' => 10, 'b' => 20, 'c' => 30];
        $arrayy = A::create($array);

        // Find the key of the element whose key is 'b'
        $closure = static function ($value, $key) {
            return $key === 'b';
        };
        static::assertSame('b', $arrayy->findKey($closure));

        // Find no element when key doesn't match
        $closureNoMatch = static function ($value, $key) {
            return $key === 'z';
        };
        static::assertFalse($arrayy->findKey($closureNoMatch));
    }

    public function testFindKeyForMinAndMaxValues(): void
    {
        $arrayy = A::create([
            3 => 10,
            4 => -5,
            8 => 99,
            9 => -5,
            10 => 99,
        ]);

        $min = $arrayy->min();
        $max = $arrayy->max();

        static::assertSame(4, $arrayy->findKey(static function ($value) use ($min) {
            return $value === $min;
        }));
        static::assertSame(8, $arrayy->findKey(static function ($value) use ($max) {
            return $value === $max;
        }));
    }

    /**
     * @dataProvider firstProvider()
     *
     * @param array $array
     * @param array $result
     */
    public function testFirst($array, $result): void
    {
        $arrayy = A::create($array);

        static::assertSame($result, $arrayy->first());
    }

    /**
     * @dataProvider firstsProvider()
     *
     * @param array $array
     * @param array $result
     * @param null  $take
     */
    public function testFirsts($array, $result, $take = null): void
    {
        $arrayy = A::create($array);
        $resultNew = $arrayy->firstsImmutable($take);
        static::assertSame($result, $resultNew->getArray(), 'tested:' . \print_r($array, true));
        static::assertNotSame($arrayy, $resultNew);

        $arrayy = A::create($array);
        $resultNew = $arrayy->firstsMutable($take);
        static::assertSame($result, $resultNew->getArray());
        static::assertSame($arrayy, $resultNew);
    }

    public function testFlip(): void
    {
        $testArray = [0 => 'foo', 2 => 'bar', 4 => 'lall'];
        $arrayy = A::create($testArray)->flip();

        $expected = ['foo' => 0, 'bar' => 2, 'lall' => 4];
        static::assertSame($expected, $arrayy->getArray());
    }

    public function testForEach(): void
    {
        $arrayy = new A([1 => 'foo bar', 'öäü']);

        foreach ($arrayy as $key => $value) {
            if ($key === 1) {
                static::assertSame('foo bar', $arrayy[$key]);
            } elseif ($key === 2) {
                static::assertSame('öäü', $arrayy[$key]);
            }
        }
    }

    public function testGet(): void
    {
        $arrayy = new A(['foo bar', 'öäü']);
        self::assertArrayy($arrayy);
        static::assertSame('öäü', $arrayy[1]);
    }

    /**
     * @dataProvider getProvider()
     *
     * @param mixed $expected
     * @param array $array
     * @param mixed $key
     */
    public function testGetV2($expected, $array, $key): void
    {
        $arrayy = new A($array);
        static::assertSame($expected, $arrayy->get($key), 'tested:' . \print_r($array, true));
    }

    public function testGetViaDotNotation(): void
    {
        $arrayy = new A(['Lars' => ['lastname' => 'Moelleken']]);
        $result = $arrayy->get('Lars.lastname');
        static::assertSame('Moelleken', $result);

        // ---

        $arrayy = new A(['Lars' => ['lastname' => null]]);
        $result = $arrayy->get('Lars.lastname');
        static::assertNull($result);

        // ---

        $arrayy = new A(['Lars' => ['lastname' => 'Moelleken']]);
        $result = $arrayy->get();
        static::assertSame($arrayy->getArray(), $result->getArray());
    }

    /**
     * @dataProvider hasProvider()
     *
     * @param mixed $expected
     * @param array $array
     * @param mixed $key
     */
    public function testHas($expected, $array, $key): void
    {
        $arrayy = new A($array);
        static::assertSame($expected, $arrayy->has($key));
    }

    /**
     * @dataProvider implodeProvider()
     *
     * @param array  $array
     * @param string $result
     * @param string $with
     */
    public function testImplode($array, $result, $with = ','): void
    {
        $string = A::create($array)->implode($with);

        static::assertSame($result, $string);
    }

    /**
     * @dataProvider implodeKeysProvider()
     *
     * @param array  $array
     * @param string $result
     * @param string $with
     */
    public function testImplodeKeys($array, $result, $with = ','): void
    {
        $string = A::create($array)->implodeKeys($with);

        static::assertSame($result, $string);
    }

    public function testIndexByReturnEmpty(): void
    {
        $array = [
            ['name' => 'moe', 'age' => 40],
            ['name' => 'larry', 'age' => 50],
            ['name' => 'curly'],
        ];
        static::assertSame([], A::create($array)->indexBy('vaaaa')->getArray());
    }

    public function testIndexByReturnSome(): void
    {
        $array = [
            ['name' => 'moe', 'age' => 40],
            ['name' => 'larry', 'age' => 50],
            ['name' => 'curly'],
        ];
        $expected = [
            40 => ['name' => 'moe', 'age' => 40],
            50 => ['name' => 'larry', 'age' => 50],
        ];
        static::assertSame($expected, A::create($array)->indexBy('age')->getArray());
    }

    /**
     * @dataProvider initialProvider()
     *
     * @param array $array
     * @param array $result
     * @param int   $to
     */
    public function testInitial($array, $result, $to = 1): void
    {
        $arrayy = A::create($array);

        static::assertSame($result, $arrayy->initial($to)->getArray());
    }

    public function testIntersectsBooleanFlag(): void
    {
        $a = ['foo', 'bar'];
        $b = ['bar', 'baz'];
        static::assertTrue(A::create($a)->intersects($b));

        $a = 'bar';
        static::assertTrue(A::create($a)->intersects($b));

        $a = 'foo';
        static::assertFalse(A::create($a)->intersects($b));
    }

    public function testInvoke(): void
    {
        $array = ['   foo  ', '   bar   '];
        $arrayy = A::create($array)->invoke('trim');
        static::assertSame(['foo', 'bar'], $arrayy->getArray());

        $array = ['_____foo', '____bar   '];
        $arrayy = A::create($array)->invoke('trim', ' _');
        static::assertSame(['foo', 'bar'], $arrayy->getArray());

        $array = ['_____foo  ', '__bar   '];
        $arrayy = A::create($array)->invoke('trim', ['_', ' ']);
        static::assertSame(['foo  ', '__bar'], $arrayy->getArray());

        $array = [1 => '_____foo  ', 2 => '__bar   '];
        $arrayy = A::create($array)->invoke('trim', ['_', ' ']);
        static::assertSame([0 => 'foo  ', 1 => '__bar'], $arrayy->getArray());

        $array = [1 => '_____foo  ', 2 => '__bar   '];
        $arrayy = A::create($array)->invoke('trim');
        static::assertSame([1 => '_____foo', 2 => '__bar'], $arrayy->getArray());
    }

    public function testIsArrayAssoc(): void
    {
        $array0 = [1 => [1]];
        $array1 = [
            1 => 1,
            2 => 2,
        ];
        $array2 = [
            1 => [1],
            2 => [2],
        ];
        $array3 = false;
        $array4 = '';
        $array5 = ' ';
        $array6 = [];
        $array7 = [
            'test',
            'lall',
        ];
        $array8 = [
            0 => 'test',
            1 => 'lall',
        ];
        $array9 = [
            'lall' => 'test',
            'test' => 'lall',
        ];
        $array10 = ['lall' => [0 => 'test']];

        static::assertFalse(A::create($array0)->isAssoc());
        static::assertFalse(A::create($array1)->isAssoc());
        static::assertFalse(A::create($array2)->isAssoc());
        static::assertFalse(A::create($array3)->isAssoc());
        static::assertFalse(A::create($array4)->isAssoc());
        static::assertFalse(A::create($array5)->isAssoc());
        static::assertFalse(A::create($array6)->isAssoc());
        static::assertFalse(A::create($array7)->isAssoc());
        static::assertFalse(A::create($array8)->isAssoc());
        static::assertTrue(A::create($array9)->isAssoc());

        // ---

        static::assertTrue(A::create($array10)->isAssoc());
        static::assertFalse(A::create($array10)->isAssoc(true));

        // ---

        static::assertTrue(
            A::create(
                [
                    'foo' => 'wibble',
                    'bar' => 'wubble',
                    'baz' => 'wobble',
                ]
            )->isAssoc()
        );

        static::assertFalse(
            A::create(
                [
                    'wibble',
                    'wubble',
                    'wobble',
                ]
            )->isAssoc()
        );
    }

    public function testIsArrayMultidim(): void
    {
        $testArrays = [
            [1 => [1]],
            [0, 1, 2, 3, 4],
            [
                1 => 1,
                2 => 2,
            ],
            [
                1 => [1],
                2 => [2],
            ],
            false,
            '',
            ' ',
            [],
        ];

        $expectedArrays = [
            true,
            false,
            false,
            true,
            false,
            false,
            false,
            false,
        ];

        foreach ($testArrays as $key => $testArray) {
            static::assertSame(
                $expectedArrays[$key],
                A::create($testArray)
                    ->isMultiArray(),
                'tested:' . \print_r($testArray, true)
            );
        }
    }

    /**
     * @dataProvider isAssocProvider()
     *
     * @param array $array
     * @param bool  $result
     */
    public function testIsAssoc($array, $result): void
    {
        $resultTmp = A::create($array)->isAssoc();

        static::assertSame($result, $resultTmp);
    }

    public function testIsEmpty(): void
    {
        $testArrays = [
            [1 => [1]],
            [0, 1, 2, 3, 4],
            [
                1 => 1,
                2 => 2,
            ],
            [
                1 => [1],
                2 => [2],
            ],
            false,
            '',
            ' ',
            [],
        ];

        $expectedArrays = [
            false,
            false,
            false,
            false,
            true,
            true,
            false,
            true,
        ];

        foreach ($testArrays as $key => $testArray) {
            static::assertSame(
                $expectedArrays[$key],
                A::create($testArray)
                    ->isEmpty(),
                'tested:' . \print_r($testArray, true)
            );
        }
    }

    public function testIsNumeric(): void
    {
        $testArrays = [
            [1 => [1]],
            [0, 1, 2, 3, 4],
            [
                1 => 1,
                2 => 2,
            ],
            [
                1 => [1],
                2 => [2],
            ],
            false,
            '',
            ' ',
            [],
        ];

        $expectedArrays = [
            true,
            true,
            true,
            true,
            false,
            false,
            true,
            false,
        ];

        foreach ($testArrays as $key => $testArray) {
            static::assertSame(
                $expectedArrays[$key],
                A::create($testArray)
                    ->isNumeric(),
                'tested:' . \print_r($testArray, true)
            );
        }
    }

    public function testIsSequentialRecursive(): void
    {
        $testArrays = [
            [1 => [1]],
            [0, 1, 2, 3, 4],
            [
                1 => 1,
                2 => 2,
            ],
            [
                1 => [1],
                2 => [2],
            ],
            false,
            '',
            ' ',
            [],
            [0, 1, 2, 3, [4 => 3, 5 => 4]],
            [0, 1, 2, 3, [0 => 3, 1 => 4]],
        ];

        $expectedArrays = [
            false,
            true,
            false,
            false,
            false,
            false,
            true,
            false,
            false,
            true,
        ];

        foreach ($testArrays as $key => $testArray) {
            static::assertSame(
                $expectedArrays[$key],
                A::create($testArray)->isSequential(true),
                'tested:' . \print_r($testArray, true)
            );
        }
    }

    public function testIsSequential(): void
    {
        $testArrays = [
            [1 => [1]],
            [0, 1, 2, 3, 4],
            [
                1 => 1,
                2 => 2,
            ],
            [
                1 => [1],
                2 => [2],
            ],
            false,
            '',
            ' ',
            [],
        ];

        $expectedArrays = [
            false,
            true,
            false,
            false,
            false,
            false,
            true,
            false,
        ];

        foreach ($testArrays as $key => $testArray) {
            static::assertSame(
                $expectedArrays[$key],
                A::create($testArray)->isSequential(),
                'tested:' . \print_r($testArray, true)
            );
        }
    }

    public function testIsSet(): void
    {
        $arrayy = new A(['foo bar', 'öäü']);
        self::assertArrayy($arrayy);
        static::assertTrue(isset($arrayy[0]));

        // ---

        $arrayy = new A([true => 'foo bar', 'lall' => 'öäü']);
        self::assertArrayy($arrayy);
        /* @phpstan-ignore staticMethod.impossibleType, isset.offset */
        static::assertTrue(isset($arrayy[true]));
    }

    public function testJsonSerializable(): void
    {
        $arrayy = new A();
        $arrayy['user'] = ['lastname' => 'Moelleken'];
        $arrayy['user.firstname'] = 'Lars';

        $json = $arrayy->toJson();
        $arrayyFromJson = \json_decode($json, true);

        static::assertSame(
            [
                'user' => [
                    'lastname'  => 'Moelleken',
                    'firstname' => 'Lars',
                ],
            ],
            $arrayyFromJson
        );
    }

    public function testKeys(): void
    {
        $arrayyTmp = A::create([1 => 'foo', 2 => 'foo2', 3 => 'bar']);
        $keys = $arrayyTmp->keys();

        $matcher = [1, 2, 3];
        static::assertSame($matcher, $keys->getArray());

        // ---

        $arrayyTmp = A::create([1 => 'foo', 2 => 'foo2', 3 => 'bar']);
        $keys = $arrayyTmp->keys(false, ['foo', 'foo2']);

        $matcher = [1, 2];
        static::assertSame($matcher, $keys->getArray());
        // ---

        $arrayyTmp = A::create([1 => 'foo', 2 => 'foo2', [3 => 'foo']]);
        $keys = $arrayyTmp->keys(false, 'foo');

        $matcher = [1];
        static::assertSame($matcher, $keys->getArray());

        // ---

        $arrayyTmp = A::create([1 => 'foo', 2 => 'foo2', [3 => 'foo']]);
        $keys = $arrayyTmp->keys(true, ['foo']);

        $matcher = [1, 3];
        static::assertSame($matcher, $keys->getArray());

        // ---

        $arrayyTmp = A::create([1 => 'foo', 2 => 'foo2', [3 => 'foo']]);
        $keys = $arrayyTmp->keys(true, 'foo');

        $matcher = [1, 3];
        static::assertSame($matcher, $keys->getArray());

        // ---

        $arrayyTmp = A::create([1 => 'foo', 2 => 'foo2', 3 => 'bar']);
        $keys = $arrayyTmp->getKeys();

        $matcher = [1, 2, 3];
        static::assertSame($matcher, $keys->getArray());
    }

    /**
     * @dataProvider lastProvider()
     *
     * @param array $array
     * @param array $result
     * @param null  $take
     */
    public function testLast($array, $result, $take = null): void
    {
        $arrayy = A::create($array);
        $resultNew = $arrayy->lastsImmutable($take);
        static::assertSame($result, $resultNew->getArray());

        $arrayy = A::create($array);
        $resultNew = $arrayy->lastsMutable($take);
        static::assertSame($result, $resultNew->getArray());
    }

    public function testMagicGet(): void
    {
        $array = [
            'one'  => 1,
            'test' => 2,
            1      => 'one',
            2      => 2,
        ];

        $arrayy = new Arrayy($array);

        /* @phpstan-ignore property.notFound */
        static::assertSame(1, $arrayy->one);
        /* @phpstan-ignore property.notFound */
        static::assertSame(2, $arrayy->test);
    }

    public function testMagicInvoke(): void
    {
        $array = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new Arrayy($array);

        static::assertSame(1, $arrayy('one'));
        static::assertSame('one', $arrayy(1));
    }

    public function testMagicSetViaDotNotation(): void
    {
        $arrayy = new A();
        $arrayy['user'] = ['lastname' => 'Moelleken'];
        $arrayy['user.firstname'] = 'Lars';

        static::assertSame(['user' => ['lastname' => 'Moelleken', 'firstname' => 'Lars']], $arrayy->getArray());
        static::assertSame('Lars', $arrayy['user.firstname']);

        // ---

        $arrayy = new A();
        $arrayy['user'] = ['lastname' => 'Moelleken'];
        $arrayy['user.firstname'] = null;

        static::assertSame(['user' => ['lastname' => 'Moelleken', 'firstname' => null]], $arrayy->getArray());
        static::assertNull($arrayy['user.firstname']);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testMap(array $array): void
    {
        $callable = static function ($value) {
            return \str_repeat($value, 2);
        };
        $arrayy = new A($array);
        $resultArrayy = $arrayy->map($callable);
        $resultArray = \array_map($callable, $array);
        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArray);

        // ---

        /** @noinspection MissUsingForeachInspection */
        foreach ($array as $key => $value) {
            $array[$key] = (string) $value;
        }

        $arrayy = new A($array);
        /* @phpstan-ignore argument.type */
        $resultArrayy = $arrayy->map('str_repeat', false, 2);
        $resultArray = \array_map($callable, $array);
        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArray);
    }

    public function testMapSimpleExample(): void
    {
        $arrayy = new A(['foo', 'Foo']);
        $resultArrayy = $arrayy->map('strtoupper');
        static::assertSame(['FOO', 'FOO'], $resultArrayy->getArray());
    }

    /**
     * @dataProvider matchesProvider()
     *
     * @param array $array
     * @param mixed $search
     * @param bool  $result
     */
    public function testMatches($array, $search, $result): void
    {
        $arrayy = A::create($array);

        $closure = static function ($a) use ($search) {
            return \in_array($a, $search, true);
        };

        $resultMatch = $arrayy->matches($closure);

        static::assertSame(
            $result,
            $resultMatch,
            'tested: ' . \print_r($array, true) . \print_r($search, true)
        );
    }

    /**
     * @dataProvider matchesAnyProvider()
     *
     * @param array $array
     * @param array $search
     * @param bool  $result
     */
    public function testMatchesAny($array, $search, $result): void
    {
        $arrayy = A::create($array);

        $closure = static function ($a) use ($search) {
            return \in_array($a, $search, true);
        };

        $resultMatch = $arrayy->matchesAny($closure);

        static::assertSame($result, $resultMatch);
    }

    public function testMatchesAnySimple(): void
    {
        /**
         * @param int   $value
         * @param mixed $key
         *
         * @return bool
         */
        $closure = static function ($value, $key) {
            return $value % 2 === 0;
        };

        $testArray = [1, 4, 7];
        $result = A::create($testArray)->matchesAny($closure);
        static::assertTrue($result);

        $testArray = [1, 3, 7];
        $result = A::create($testArray)->matchesAny($closure);
        static::assertFalse($result);
    }

    public function testMatchesSimple(): void
    {
        /**
         * @param int   $value
         * @param mixed $key
         *
         * @return bool
         */
        $closure = static function ($value, $key) {
            return $value % 2 === 0;
        };

        $testArray = [2, 4, 8];
        $result = A::create($testArray)->matches($closure);
        static::assertTrue($result);

        $testArray = [2, 3, 8];
        $result = A::create($testArray)->matches($closure);
        static::assertFalse($result);
    }

    /**
     * @dataProvider maxProvider()
     *
     * @param array $array
     * @param mixed $expected
     */
    public function testMax($array, $expected): void
    {
        $arrayy = new A($array);

        static::assertSame($expected, $arrayy->max(), 'tested: ' . \print_r($array, true));
    }

    public function testMergeMethods(): void
    {
        $array1 = [1 => 'one', 'foo' => 'bar1'];
        $array2 = ['foo' => 'bar2', 3 => 'three'];
        $array3 = Arrayy::create($array1)->mergePrependNewIndex($array2); // Arrayy['foo' => 'bar1', 0 => 'three', 1 => 'one']
        static::assertSame(['foo' => 'bar1', 0 => 'three', 1 => 'one'], $array3->toArray());

        $array1 = [1 => 'one', 'foo' => 'bar1'];
        $array2 = ['foo' => 'bar2', 3 => 'three'];
        $array3 = Arrayy::create($array1)->mergePrependKeepIndex($array2); // Arrayy['foo' => 'bar1', 3 => 'three', 1 => 'one']
        static::assertSame(['foo' => 'bar1', 3 => 'three', 1 => 'one'], $array3->toArray());

        $array1 = [1 => 'one', 'foo' => 'bar1'];
        $array2 = ['foo' => 'bar2', 3 => 'three'];
        $array3 = Arrayy::create($array1)->mergeAppendNewIndex($array2); // Arrayy[0 => 'one', 'foo' => 'bar2', 1 => 'three']
        static::assertSame([0 => 'one', 'foo' => 'bar2', 1 => 'three'], $array3->toArray());

        $array1 = [1 => 'one', 'foo' => 'bar1'];
        $array2 = ['foo' => 'bar2', 3 => 'three'];
        $array3 = Arrayy::create($array1)->mergeAppendKeepIndex($array2); // Arrayy[1 => 'one', 'foo' => 'bar2', 3 => 'three']
        static::assertSame([1 => 'one', 'foo' => 'bar2', 3 => 'three'], $array3->toArray());

        // ---

        $array1 = [0 => 'one', 1 => 'foo'];
        $array2 = [0 => 'foo', 1 => 'bar2'];
        $array3 = Arrayy::create($array1)->mergePrependNewIndex($array2); // Arrayy[0 => 'foo', 1 => 'bar2', 2 => 'one', 3 => 'foo']
        static::assertSame([0 => 'foo', 1 => 'bar2', 2 => 'one', 3 => 'foo'], $array3->toArray());

        $array1 = [0 => 'one', 1 => 'foo'];
        $array2 = [0 => 'foo', 1 => 'bar2'];
        $array3 = Arrayy::create($array1)->mergePrependKeepIndex($array2); // Arrayy[0 => 'one', 1 => 'foo']
        static::assertSame([0 => 'one', 1 => 'foo'], $array3->toArray());

        $array1 = [0 => 'one', 1 => 'foo'];
        $array2 = [0 => 'foo', 1 => 'bar2'];
        $array3 = Arrayy::create($array1)->mergeAppendNewIndex($array2); // Arrayy[0 => 'one', 1 => 'foo', 2 => 'foo', 3 => 'bar2']
        static::assertSame([0 => 'one', 1 => 'foo', 2 => 'foo', 3 => 'bar2'], $array3->toArray());

        $array1 = [0 => 'one', 1 => 'foo'];
        $array2 = [0 => 'foo', 1 => 'bar2'];
        $array3 = Arrayy::create($array1)->mergeAppendKeepIndex($array2); // Arrayy[0 => 'foo', 1 => 'bar2']
        static::assertSame([0 => 'foo', 1 => 'bar2'], $array3->toArray());
    }

    /**
     * @dataProvider mergeAppendKeepIndexProvider()
     *
     * @param array $array
     * @param array $arrayNew
     * @param array $result
     */
    public function testMergeAppendKeepIndex($array, $arrayNew, $result): void
    {
        $arrayy = A::create($array)->mergeAppendKeepIndex($arrayNew);

        static::assertSame($result, $arrayy->getArray(), 'tested: ' . \print_r($array, true));
    }

    /**
     * @dataProvider mergeAppendNewIndexProvider()
     *
     * @param array $array
     * @param array $arrayNew
     * @param array $result
     */
    public function testMergeAppendNewIndex($array, $arrayNew, $result): void
    {
        $arrayy = A::create($array)->mergeAppendNewIndex($arrayNew);

        static::assertSame($result, $arrayy->getArray());
    }

    /**
     * @dataProvider mergePrependKeepIndexProvider()
     *
     * @param array $array
     * @param array $arrayNew
     * @param array $result
     */
    public function testMergePrependKeepIndex($array, $arrayNew, $result): void
    {
        $arrayy = A::create($array)->mergePrependKeepIndex($arrayNew);

        static::assertSame($result, $arrayy->getArray());
    }

    /**
     * @dataProvider mergePrependNewIndexProvider()
     *
     * @param array $array
     * @param array $arrayNew
     * @param array $result
     */
    public function testMergePrependNewIndex($array, $arrayNew, $result): void
    {
        $arrayy = A::create($array)->mergePrependNewIndex($arrayNew);

        static::assertSame($result, $arrayy->getArray(), 'tested: ' . \print_r($array, true));
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testMergePrependNewIndexV2(array $array): void
    {
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($array);
        $resultArrayy = $arrayy->mergePrependNewIndex($secondArray);
        $resultArray = \array_merge($secondArray, $array);

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArray);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testMergeToRecursively(array $array): void
    {
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($array);
        $resultArrayy = $arrayy->mergePrependNewIndex($secondArray, true);
        $resultArray = \array_merge_recursive($secondArray, $array);

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArray);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testMergeWith(array $array): void
    {
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($array);
        $resultArrayy = $arrayy->mergeAppendNewIndex($secondArray);
        $resultArray = \array_merge($array, $secondArray);

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArray);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testMergeWithRecursively(array $array): void
    {
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($array);
        $resultArrayy = $arrayy->mergeAppendNewIndex($secondArray, true);
        $resultArray = \array_merge_recursive($array, $secondArray);

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArray);
    }

    /**
     * @dataProvider minProvider()
     *
     * @param array $array
     * @param mixed $expected
     */
    public function testMin($array, $expected): void
    {
        $arrayy = new A($array);

        static::assertSame($expected, $arrayy->min(), 'tested:' . \print_r($array, true));
    }

    public function testMissingToString(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        /** @noinspection PhpExpressionResultUnusedInspection */
        (string) new A(new \stdClass());
        static::fail(
            'Expecting exception when the constructor is passed an ' .
            'object without a __toString method'
        );
    }

    public function testMoveElementToFirstPlace(): void
    {
        $arr1 = new A(['a', 'b', 'c', 'd', 'e']);
        $expected = [3 => 'd', 0 => 'a', 1 => 'b', 2 => 'c', 4 => 'e'];
        $newArr1 = $arr1->moveElementToFirstPlace(3);

        static::assertSame($expected, $newArr1->toArray());

        // ---

        $arr2 = new A(['A' => 'a', 'B' => 'b', 'C' => 'c', 'D' => 'd', 'E' => 'e']);
        $expected = ['D' => 'd', 'A' => 'a', 'B' => 'b', 'C' => 'c', 'E' => 'e'];
        $newArr2 = $arr2->moveElementToFirstPlace('D');

        static::assertSame($expected, $newArr2->toArray());
    }

    public function testMoveElementToLastPlace(): void
    {
        $arr1 = new A(['a', 'b', 'c', 'd', 'e']);
        $expected = [0 => 'a', 1 => 'b', 2 => 'c', 4 => 'e', 3 => 'd'];
        $newArr1 = $arr1->moveElementToLastPlace(3);

        static::assertSame($expected, $newArr1->toArray());

        // ---

        $arr2 = new A(['A' => 'a', 'B' => 'b', 'C' => 'c', 'D' => 'd', 'E' => 'e']);
        $expected = ['A' => 'a', 'B' => 'b', 'C' => 'c', 'E' => 'e', 'D' => 'd'];
        $newArr2 = $arr2->moveElementToLastPlace('D');

        static::assertSame($expected, $newArr2->toArray());
    }

    public function testMoveElement(): void
    {
        $arr1 = new A(['a', 'b', 'c', 'd', 'e']);
        $expected = ['a', 'd', 'b', 'c', 'e'];
        $newArr1 = $arr1->moveElement(3, 1);

        static::assertSame($expected, $newArr1->toArray());

        // ---

        $arr2 = new A(['A' => 'a', 'B' => 'b', 'C' => 'c', 'D' => 'd', 'E' => 'e']);
        $expected = ['A' => 'a', 'D' => 'd', 'B' => 'b', 'C' => 'c', 'E' => 'e'];
        $newArr2 = $arr2->moveElement('D', 1);

        static::assertSame($expected, $newArr2->toArray());
    }

    /**
     * @dataProvider moveElementStringKeyProvider()
     *
     * @param mixed                    $to
     * @param array<int|string, mixed> $expected
     */
    public function testMoveElementNeverLosesAStringKey(string $from, $to, array $expected): void
    {
        $arrayy = new A(['A' => 'a', 'B' => null, 7 => 'c', 'D' => ['d']]);

        static::assertSame($expected, $arrayy->moveElement($from, $to)->toArray());
    }

    /**
     * @return array<string, array{string, mixed, array<int|string, mixed>}>
     */
    public function moveElementStringKeyProvider(): array
    {
        $unchanged = ['A' => 'a', 'B' => null, 7 => 'c', 'D' => ['d']];
        $aLast = ['B' => null, 7 => 'c', 'D' => ['d'], 'A' => 'a'];

        return [
            'to the first position'     => ['D', 0, ['D' => ['d'], 'A' => 'a', 'B' => null, 7 => 'c']],
            'to a middle position'      => ['A', 2, ['B' => null, 7 => 'c', 'A' => 'a', 'D' => ['d']]],
            'to the last position'      => ['A', 3, $aLast],
            'beyond the last position'  => ['A', 9, $aLast],
            'stay at the last position' => ['D', 3, $unchanged],
            'negative position'         => ['A', -1, ['B' => null, 7 => 'c', 'A' => 'a', 'D' => ['d']]],
            'before the first position' => ['D', -9, ['D' => ['d'], 'A' => 'a', 'B' => null, 7 => 'c']],
            'null value'                => ['B', 3, ['A' => 'a', 7 => 'c', 'D' => ['d'], 'B' => null]],
            'numeric key to the front'  => ['7', 0, [7 => 'c', 'A' => 'a', 'B' => null, 'D' => ['d']]],
            'numeric key to the end'    => ['7', 3, ['A' => 'a', 'B' => null, 'D' => ['d'], 7 => 'c']],
            'missing key'               => ['X', 1, $unchanged],
            'missing key, too far'      => ['X', 9, $unchanged],
        ];
    }

    public function testMoveElementCountsPositionsAlikeForIntegerAndStringKeys(): void
    {
        foreach ([-9, -4, -3, -1, 0, 1, 3, 4, 9] as $to) {
            static::assertSame(
                (new A(['a', 'b', 'c', 'd']))->moveElement(1, $to)->toArray(),
                \array_values((new A(['A' => 'a', 'B' => 'b', 'C' => 'c', 'D' => 'd']))->moveElement('B', $to)->toArray()),
                'position ' . $to
            );
        }
    }

    public function testMoveElementToFirstAndLastPlaceKeepNestedArrays(): void
    {
        $arrayy = new A(['a' => 1, 'n' => ['q' => ['r' => 1]], 'z' => 2]);

        static::assertSame(['n' => ['q' => ['r' => 1]], 'a' => 1, 'z' => 2], $arrayy->moveElementToFirstPlace('n')->toArray());
        static::assertSame(['a' => 1, 'z' => 2, 'n' => ['q' => ['r' => 1]]], $arrayy->moveElementToLastPlace('n')->toArray());
        static::assertSame(['a' => 1, 'n' => ['q' => ['r' => 1]], 'z' => 2], $arrayy->moveElementToLastPlace('n.q')->toArray());
        static::assertSame(['a' => 1, 'n' => ['q' => ['r' => 1]], 'z' => 2], $arrayy->moveElementToFirstPlace('missing')->toArray());
    }

    /**
     * @return array<string, array{\Closure}>
     */
    public function removeByPathProvider(): array
    {
        return [
            'remove()' => [static function (A $arrayy, string $path): void {
                $arrayy->remove($path);
            }],
            'remove() with a list' => [static function (A $arrayy, string $path): void {
                $arrayy->remove([$path]);
            }],
            'delete()' => [static function (A $arrayy, string $path): void {
                $arrayy->delete($path);
            }],
            'clear()' => [static function (A $arrayy, string $path): void {
                $arrayy->clear($path);
            }],
            'pull()' => [static function (A $arrayy, string $path): void {
                $arrayy->pull($path);
            }],
            'unset() as array' => [static function (A $arrayy, string $path): void {
                unset($arrayy[$path]);
            }],
            'unset() as object' => [static function (A $arrayy, string $path): void {
                unset($arrayy->{$path});
            }],
        ];
    }

    /**
     * @dataProvider removeByPathProvider
     */
    public function testRemoveByPathKeepsAllOtherData(\Closure $remove): void
    {
        $arrayy = new A(['n' => ['q' => 1, 'r' => ['s' => 2, 't' => null]], 'k' => 1]);
        foreach (['n.q', 'n.r.t', 'n.missing', 'missing.q', 'k.q', 'n.r.s.x'] as $path) {
            $remove($arrayy, $path);
        }
        static::assertSame(['n' => ['r' => ['s' => 2]], 'k' => 1], $arrayy->toArray());

        $nested = new A(['q' => 1, 'r' => ['s' => 2, 't' => 3]]);
        $storage = new \ArrayObject(['q' => 1, 'r' => ['s' => 2, 't' => 3], 'o' => new \ArrayObject(['u' => 1, 'v' => 2])]);
        $object = (object) ['q' => ['s' => 1]];
        $arrayy = new A(['a' => $nested, 'b' => $storage, 'c' => $object, 'd' => 'text', 'e' => null]);
        foreach (['a.q', 'a.r.s', 'b.q', 'b.r.s', 'b.o.u', 'b.missing', 'c.q', 'c.q.s', 'd.0', 'd.q', 'd.0.q', 'e.q'] as $path) {
            $remove($arrayy, $path);
        }
        static::assertSame(['a' => $nested, 'b' => $storage, 'c' => $object, 'd' => 'text', 'e' => null], $arrayy->toArray());
        static::assertSame(['r' => ['t' => 3]], $nested->toArray());
        static::assertSame(['r', 'o'], \array_keys($storage->getArrayCopy()));
        static::assertSame(['t' => 3], $storage['r']);
        static::assertSame(['v' => 2], $storage['o']->getArrayCopy());
        static::assertSame(['s' => 1], $object->q);
    }

    /**
     * @dataProvider removeByPathProvider
     */
    public function testRemoveByMissingPathDoesNotTouchObjects(\Closure $remove): void
    {
        $readOnly = new class(['r' => ['s' => 1, 't' => ['u' => 2]]]) extends \ArrayObject {
            #[\ReturnTypeWillChange]
            public function offsetSet($key, $value)
            {
                throw new \LogicException('read-only');
            }
        };
        $data = \array_merge(['read' => $readOnly], self::objectsWithoutStringOffsets());
        $arrayy = new A($data);

        foreach (\array_keys($data) as $key) {
            foreach (['q', 'q.x', 'r.missing', 'r.s.x', 'r.t.x'] as $below) {
                $remove($arrayy, $key . '.' . $below);
            }
        }

        static::assertSame($data, $arrayy->toArray());
        static::assertSame(['r' => ['s' => 1, 't' => ['u' => 2]]], $readOnly->getArrayCopy());
        static::assertCount(1, $data['storage']);
        static::assertSame(['a', 'b'], $data['fixed']->toArray());
        static::assertCount(1, $data['queue']);
    }

    /**
     * @dataProvider removeByPathProvider
     */
    public function testRemoveByPathUsesIntegerOffsets(\Closure $remove): void
    {
        $queue = new \SplQueue();
        $queue[] = 'a';
        $queue[] = ['q' => 1, 'r' => 2];
        $arrayy = new A(['n' => $queue]);

        static::assertTrue($arrayy->has('n.1.q'));
        static::assertTrue(isset($arrayy['n.1.q']));
        static::assertSame(1, $arrayy['n.1.q']);
        static::assertFalse($arrayy->has('n.2'));

        $remove($arrayy, 'n.1.q');
        static::assertSame(['r' => 2], $queue[1]);

        $remove($arrayy, 'n.0');
        static::assertCount(1, $queue);
        static::assertSame(['r' => 2], $queue[0]);
    }

    /**
     * @dataProvider removeByPathProvider
     */
    public function testRemoveByPathRespectsOffsetUnsetOfANestedArrayy(\Closure $remove): void
    {
        $locked = new class(['q' => 1]) extends A {
            #[\ReturnTypeWillChange]
            public function offsetUnset($offset)
            {
                throw new \LogicException('locked');
            }
        };

        try {
            $remove(new A(['n' => $locked]), 'n.q');
            static::fail('offsetUnset() was not called');
        } catch (\LogicException $e) {
            static::assertSame('locked', $e->getMessage());
        }
        static::assertSame(['q' => 1], $locked->toArray());
    }

    public function testRemoveByPathWithADifferentSeparatorInside(): void
    {
        $nested = new A(['a' => ['b' => 1, 'c' => 2]]);
        $arrayy = (new A(['n' => $nested]))->changeSeparator('/');

        static::assertTrue(isset($arrayy['n/a.b']));
        $arrayy->delete('n/a.b');
        static::assertSame(['a' => ['c' => 2]], $nested->toArray());
    }

    public function testPropertiesOfObjectsAreReadAlikeByAllMethods(): void
    {
        $hidden = new class() {
            /** @var int */
            private $q = 1;

            /** @var int */
            protected $r = 2;

            public int $s;

            public function sum(): int
            {
                return $this->q + $this->r;
            }
        };
        $magic = new class() {
            /** @var int */
            private $q = 1;

            /** @return mixed */
            public function __get(string $name)
            {
                return $this->{$name};
            }

            public function __isset(string $name): bool
            {
                return isset($this->{$name});
            }
        };
        $arrayy = new A(['hidden' => $hidden, 'magic' => $magic, 'dom' => new \DOMDocument()]);

        foreach (['hidden.q', 'hidden.r', 'hidden.s', 'magic.x'] as $path) {
            static::assertFalse($arrayy->has($path), $path);
            static::assertNull($arrayy->get($path), $path);
            static::assertNull($arrayy->pull($path), $path);
            static::assertTrue($arrayy->isEmpty($path), $path);
            static::assertFalse(isset($arrayy[$path]), $path);
            static::assertNull($arrayy[$path], $path);
        }
        static::assertSame(3, $hidden->sum());

        foreach (['magic.q' => 1, 'dom.nodeName' => '#document'] as $path => $value) {
            static::assertTrue($arrayy->has($path), $path);
            static::assertTrue(isset($arrayy[$path]), $path);
            static::assertSame($value, $arrayy[$path], $path);
        }
    }

    public function testErrorsOfAMagicGetterAreNotHidden(): void
    {
        $broken = new class() {
            /** @var int */
            private $q = 1;

            /** @return mixed */
            public function __get(string $name)
            {
                return \intdiv($this->{$name}, 0);
            }
        };

        $this->expectException(\DivisionByZeroError::class);
        (new A(['n' => $broken]))->get('n.q');
    }

    public function testPathsFindIntegerKeysOfANestedArrayy(): void
    {
        $arrayy = new A(['n' => new A(['x', ['q' => 1]])]);

        static::assertTrue($arrayy->has('n.0'));
        static::assertSame('x', $arrayy->get('n.0'));
        static::assertFalse($arrayy->isEmpty('n.0'));
        static::assertSame(1, $arrayy->get('n.1.q'));
        static::assertSame('x', $arrayy->pull('n.0'));
        static::assertFalse($arrayy->has('n.0'));

        $this->expectException(\RuntimeException::class);
        $arrayy->set('n.1.q', 9);
    }

    public function testRemoveFindsAKeyThatContainsTheSeparator(): void
    {
        $arrayy = new A(static function (): \Generator {
            yield 'a.b' => 1;
            yield 'c' => 2;
        });

        static::assertSame(['c' => 2], $arrayy->remove('a.b')->toArray());
    }

    public function testSearchValueReadsAPath(): void
    {
        $arrayy = new A([24 => 'x', 'n' => ['q' => 1], 'o' => (object) ['q' => 2], 'null' => null]);

        static::assertSame(['x'], $arrayy->searchValue('24')->toArray());
        static::assertSame([1], $arrayy->searchValue('n.q')->toArray());
        static::assertSame([2], $arrayy->searchValue('o.q')->toArray());
        static::assertSame([null], $arrayy->searchValue('null')->toArray());
        static::assertSame([['q' => 1]], $arrayy->searchValue('n')->toArray());
        static::assertSame([['r' => 1]], (new A(['n' => ['q' => ['r' => 1]]]))->searchValue('n.q')->toArray());
        static::assertSame([], $arrayy->searchValue('n.missing')->toArray());
    }

    public function testObjectsWithoutStringOffsetsHaveNoStringPath(): void
    {
        $data = self::objectsWithoutStringOffsets();
        $arrayy = new A($data);

        foreach (\array_keys($data) as $key) {
            $path = $key . '.q';

            static::assertFalse($arrayy->has($path), $path);
            static::assertNull($arrayy->get($path), $path);
            static::assertFalse($arrayy->offsetExists($path), $path);
            static::assertFalse(isset($arrayy[$path]), $path);
            static::assertNull($arrayy[$path], $path);
            static::assertSame($data, $arrayy->moveElementToFirstPlace($path)->toArray(), $path);
            static::assertSame($data, $arrayy->moveElementToLastPlace($path)->toArray(), $path);
        }
    }

    /**
     * @return array{storage: \SplObjectStorage<object, mixed>, fixed: \SplFixedArray<string>, queue: \SplQueue<string>, map: \WeakMap<object, mixed>, cache: \CachingIterator<string, int, \ArrayIterator<string, int>>}
     */
    private static function objectsWithoutStringOffsets(): array
    {
        $storage = new \SplObjectStorage();
        $storage[new \stdClass()] = 1;
        $queue = new \SplQueue();
        $queue[] = 'a';

        return [
            'storage' => $storage,
            'fixed'   => \SplFixedArray::fromArray(['a', 'b']),
            'queue'   => $queue,
            'map'     => new \WeakMap(),
            'cache'   => new \CachingIterator(new \ArrayIterator(['q' => 1])),
        ];
    }

    public function testPathsBelowNonArraysAreReadLikeHas(): void
    {
        $data = [
            'scalar' => 'text',
            'int'    => 2,
            'null'   => null,
            'array'  => ['q' => 1, 'r' => ['s' => 2]],
            'arrayy' => new A(['q' => 1, 'r' => ['s' => 2]]),
            'store'  => new \ArrayObject(['q' => 1, 'r' => ['s' => 2]]),
            'object' => (object) ['q' => 1, 'r' => ['s' => 2]],
        ];
        $arrayy = new A($data);

        foreach (\array_keys($data) as $key) {
            foreach (['q' => 1, 'r.s' => 2, '0' => null, 'missing' => null, 'q.x' => null] as $below => $value) {
                $path = $key . '.' . $below;
                $exists = $value !== null && !\in_array($key, ['scalar', 'int', 'null'], true);

                static::assertSame($exists, $arrayy->has($path), $path);
                static::assertSame($exists, $arrayy->offsetExists($path), $path);
                static::assertSame($exists, isset($arrayy[$path]), $path);
                static::assertSame($exists ? $value : null, $arrayy[$path], $path);

                $first = $data;
                if ($exists) {
                    $first = [$key => $data[$key]] + $data;
                }
                static::assertSame($first, $arrayy->moveElementToFirstPlace($path)->toArray(), $path);
                static::assertSame($data, $arrayy->moveElementToLastPlace($path)->toArray(), $path);
            }
        }
    }

    public function testNumericStringKeysFindIntegerKeys(): void
    {
        $data = [24 => 'x', 'b' => 'y', -3 => null];
        $arrayy = new A($data);

        foreach (['24', '-3'] as $key) {
            static::assertTrue($arrayy->keyExists($key));
            static::assertTrue($arrayy->containsKey($key));
            static::assertTrue($arrayy->offsetExists($key));
            static::assertTrue(isset($arrayy[$key]));
            static::assertTrue(isset($arrayy->{$key}));
            static::assertSame($data[$key], $arrayy[$key]);
        }
        foreach (['024', '24.0', ' 24', '+24', '1.5', ''] as $key) {
            static::assertFalse($arrayy->keyExists($key), $key);
            static::assertFalse(isset($arrayy[$key]), $key);
        }

        static::assertSame([-3 => null, 24 => 'x', 'b' => 'y'], $arrayy->moveElementToFirstPlace('-3')->toArray());
        static::assertSame(['b' => 'y', -3 => null, 24 => 'x'], $arrayy->moveElementToLastPlace('24')->toArray());
    }

    public function testGetColumnFindsIntegerKeys(): void
    {
        $rows = [[24 => 'x', 'k' => 'a'], [24 => 'y', 'k' => 'b']];

        foreach ([$rows, [new A($rows[0]), new A($rows[1])]] as $data) {
            $arrayy = new A($data);

            foreach ([24, '24'] as $key) {
                static::assertSame(['x', 'y'], $arrayy->getColumn($key)->toArray());
                static::assertSame(['x' => 'a', 'y' => 'b'], $arrayy->getColumn('k', $key)->toArray());
                static::assertSame(['x' => 'x', 'y' => 'y'], $arrayy->getColumn($key, $key)->toArray());
                static::assertSame(['x' => $rows[0], 'y' => $rows[1]], $arrayy->getColumn(null, $key)->toArray(true));
            }

            foreach (['024', '24.0', ' 24'] as $key) {
                static::assertSame(['a', 'b'], $arrayy->getColumn('k', $key)->toArray());
                static::assertSame([], $arrayy->getColumn($key)->toArray());
            }
        }

        $row = static function (): \Generator {
            yield '24' => 'x';
        };
        foreach ([24, '24'] as $key) {
            $arrayy = new A([A::createFromGeneratorFunction($row)]);
            static::assertSame(['x'], $arrayy->getColumn($key)->toArray());
        }
    }

    public function testGetColumnSkipsRowsWithoutTheColumn(): void
    {
        $rows = [
            ['id' => 1, 'name' => 'Lars'],
            ['id' => 2],
            [],
            ['id' => 3, 'name' => null],
            ['name' => 'Sven'],
            5,
            null,
        ];
        $names = ['Lars', null, 'Sven'];
        $namesById = [1 => 'Lars', 3 => null, 4 => 'Sven'];

        static::assertSame($names, \array_column($rows, 'name'));
        static::assertSame($namesById, \array_column($rows, 'name', 'id'));

        $toObject = static function ($row) {
            return \is_array($row) ? (object) $row : $row;
        };
        $toArrayy = static function ($row) {
            return \is_array($row) ? new A($row) : $row;
        };
        $generator = static function () use ($rows): \Generator {
            yield from $rows;
        };

        foreach ([
            new A($rows),
            new A(\array_map($toObject, $rows)),
            new A(\array_map($toArrayy, $rows)),
            A::createFromGeneratorFunction($generator),
        ] as $arrayy) {
            static::assertSame($names, $arrayy->getColumn('name')->toArray());
            static::assertSame($namesById, $arrayy->getColumn('name', 'id')->toArray());
            static::assertSame([], $arrayy->getColumn('missing', 'id')->toArray());
        }

        static::assertSame($rows, (new A($rows))->getColumn(null)->toArray());
        static::assertSame(
            \array_column($rows, null, 'id'),
            (new A($rows))->getColumn(null, 'id')->toArray()
        );
    }

    public function testGetColumnReadsMagicProperties(): void
    {
        $magic = new class() {
            /** @var array<string, int|string> */
            private $data = ['id' => 7, 'name' => 'Lars'];

            public function __isset(string $name): bool
            {
                return isset($this->data[$name]);
            }

            /** @return int|string */
            public function __get(string $name)
            {
                return $this->data[$name];
            }
        };

        $arrayy = new A([$magic]);

        static::assertSame([7 => 'Lars'], $arrayy->getColumn('name', 'id')->toArray());
        static::assertSame([], $arrayy->getColumn('missing', 'id')->toArray());
        static::assertSame([$magic], $arrayy->getColumn(null, 'id')->toArray());
    }

    public function testGetColumnKeepsRowsWithoutAnIndexValueApart(): void
    {
        foreach (['0', 0, false, 0.0] as $id) {
            $rows = [['id' => $id, 'name' => 'Lars'], ['name' => 'Sven'], ['id' => 'x', 'name' => 'Ute'], ['name' => 'Ida']];
            $expected = [0 => 'Lars', 1 => 'Sven', 'x' => 'Ute', 2 => 'Ida'];

            static::assertSame($expected, \array_column($rows, 'name', 'id'));
            static::assertSame($expected, (new A($rows))->getColumn('name', 'id')->toArray());
            static::assertSame(
                \array_column($rows, null, 'id'),
                (new A($rows))->getColumn(null, 'id')->toArray()
            );
        }
    }

    public function testGetColumnReadsObjectsOfInternalClasses(): void
    {
        $document = new \DOMDocument();
        $document->loadXML('<r><a/><a/><b/></r>');
        static::assertNotNull($document->documentElement);
        $nodes = \iterator_to_array($document->documentElement->childNodes);

        static::assertSame(['a', 'a', 'b'], (new A($nodes))->getColumn('nodeName')->toArray());
        static::assertSame($nodes, (new A($nodes))->getColumn(null, 'nodeName')->toArray());
        static::assertSame([$nodes[1], $nodes[2], null], (new A($nodes))->getColumn('nextSibling')->toArray());

        // an object of a class that is not loaded
        $row = \unserialize('O:7:"NoClass":2:{s:2:"id";i:7;s:4:"name";s:4:"Lars";}', ['allowed_classes' => false]);

        static::assertSame(['Lars'], (new A([$row]))->getColumn('name')->toArray());
        static::assertSame([7 => $row], (new A([$row]))->getColumn(null, 'id')->toArray());
    }

    public function testNumericKeysAreFoundInAGenerator(): void
    {
        $lazy = static function (): A {
            return new A(static function (): \Generator {
                yield 'b' => 'y';
                yield '24' => 'x';
            });
        };

        foreach ([24, '24'] as $key) {
            static::assertTrue($lazy()->keyExists($key));
            static::assertTrue($lazy()->containsKey($key));
            static::assertTrue($lazy()->offsetExists($key));
            static::assertTrue(isset($lazy()[$key]));
            static::assertSame('x', $lazy()[$key]);
            static::assertSame([24 => 'x', 'b' => 'y'], $lazy()->moveElementToFirstPlace($key)->toArray());
        }
        static::assertFalse($lazy()->keyExists('024'));
        static::assertSame('n', (new A(['n' => 24]))->flip()['24']);
    }

    public function testIsEmptyWithKeysLooksIntoNestedArrays(): void
    {
        $arrayy = new A(['a' => [], 'b' => new A(), 'c' => ['d' => []], 'e' => [0], 'f' => new A([null])]);

        static::assertTrue($arrayy->isEmpty('a'));
        static::assertTrue($arrayy->isEmpty('b'));
        static::assertTrue($arrayy->isEmpty(['a', 'b', 'c.d', 'missing']));
        static::assertFalse($arrayy->isEmpty('c'));
        static::assertFalse($arrayy->isEmpty('e'));
        static::assertFalse($arrayy->isEmpty('f'));
        static::assertFalse($arrayy->isEmpty(['a', 'e']));
    }

    public function testIntersectionWithKeptKeysFindsEveryIdenticalValue(): void
    {
        $object = new \stdClass();
        $arrayy = new A(['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 1, 'f' => [1], 'g' => $object, 'h' => null]);

        static::assertSame(['a' => 1, 'c' => 3, 'd' => 4, 'e' => 1], $arrayy->intersection([4, 1, 3], true)->toArray());
        static::assertSame(['f' => [1], 'g' => $object, 'h' => null], $arrayy->intersection([null, $object, '2', [1], new \stdClass()], true)->toArray());
        static::assertSame([], $arrayy->intersection([], true)->toArray());
    }

    public function testInitialIsEmptyWhenMoreItemsAreDroppedThanExist(): void
    {
        foreach ([3, 4, 5, 9] as $to) {
            static::assertSame([], (new A([1, 2, 3]))->initial($to)->toArray(), 'drop ' . $to);
        }
        static::assertSame([1], (new A([1, 2, 3]))->initial(2)->toArray());
        static::assertSame([1, 2, 3], (new A([1, 2, 3]))->initial(0)->toArray());
    }

    public function testIsEmptyReadsTheKeysOfAGenerator(): void
    {
        $lazy = static function (): A {
            return (new A(['empty' => '', 'filled' => 1, 'dropped' => false]))->filter(
                static function ($value): bool {
                    return $value !== false;
                }
            );
        };

        static::assertTrue($lazy()->isEmpty('empty'));
        static::assertTrue($lazy()->isEmpty(['empty', 'dropped']));
        static::assertFalse($lazy()->isEmpty('filled'));
        static::assertFalse($lazy()->isEmpty(['empty', 'filled']));
        static::assertFalse($lazy()->isEmpty());
        static::assertTrue(A::createFromGeneratorFunction(static function (): \Generator {
            yield from [];
        })->isEmpty());
    }

    /**
     * @dataProvider containsOnlyRecursiveProvider()
     *
     * @param array<mixed> $array
     * @param mixed        $value
     */
    public function testContainsOnlyRecursive(array $array, $value, bool $strict, bool $expected): void
    {
        static::assertSame($expected, (new A($array))->containsOnly($value, true, $strict));
    }

    /**
     * @return array<string, array{array<mixed>, mixed, bool, bool}>
     */
    public function containsOnlyRecursiveProvider(): array
    {
        return [
            'other value at the end'       => [[1, 2], 1, true, false],
            'other value at the start'     => [[2, 1], 1, true, false],
            'other value nested'           => [[1, [1, [2]]], 1, true, false],
            'only the value, nested'       => [[1, [1, [1]]], 1, true, true],
            'other type, strict'           => [[1, ['1']], 1, true, false],
            'other type, loose'            => [[1, ['1']], 1, false, true],
            'other value, loose'           => [[1, ['2']], 1, false, false],
            'no value'                     => [[], 1, true, false],
            'no value, only nested arrays' => [[[], [[]]], 1, true, false],
        ];
    }

    public function testNested(): void
    {
        $array = [
            'one' => 'yes_one',
            'two' => [
                'two_2' => 'yes_two_2',
                'two_3' => ['three' => 'yes_three'],
            ],
        ];

        $arrayzy = new A($array);
        $answer = $arrayzy->has('one');
        static::assertTrue($answer);

        $answer = $arrayzy->has('two.two_2');
        static::assertTrue($answer);

        $answer = $arrayzy->has('two.two_3');
        static::assertTrue($answer);

        $answer = $arrayzy->has('two.two_3.three');
        static::assertTrue($answer);

        $answer = $arrayzy->get('one');
        static::assertSame('yes_one', $answer);

        $answer = $arrayzy->get('two.two_2');
        static::assertSame($array['two']['two_2'], $answer);

        $answer = $arrayzy->get('two.two_3.three');
        static::assertSame($array['two']['two_3']['three'], $answer);

        $answer = $arrayzy->has('kin.dza');
        static::assertFalse($answer);

        $answer = $arrayzy->get('kin.dza', 'no');
        static::assertSame('no', $answer);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testOffsetNullSet(array $array): void
    {
        $offset = null;
        $value = 'new';

        $arrayy = new A($array);
        $arrayy->offsetSet($offset, $value);
        $array[] = $value;

        static::assertSame($array, $arrayy->toArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testOffsetSet(array $array): void
    {
        $offset = 1;
        $value = 'new';

        $arrayy = new A($array);
        $arrayy->offsetSet($offset, $value);
        $array[$offset] = $value;

        static::assertSame($array, $arrayy->toArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testOffsetUnset(array $array): void
    {
        $arrayy = new A($array);
        $offset = 1;

        $arrayy->offsetUnset($offset);
        unset($array[$offset]);

        static::assertSame($array, $arrayy->toArray());
        /* @phpstan-ignore staticMethod.alreadyNarrowedType, isset.offset */
        static::assertFalse(isset($array[$offset]));
        static::assertFalse($arrayy->offsetExists($offset));
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testDeleteKey(array $array): void
    {
        $arrayy = new A($array);
        $offset = 1;

        $arrayy->delete($offset);
        unset($array[$offset]);

        static::assertSame($array, $arrayy->toArray());
        /* @phpstan-ignore staticMethod.alreadyNarrowedType, isset.offset */
        static::assertFalse(isset($array[$offset]));
        static::assertFalse($arrayy->offsetExists($offset));
    }

    public function testOffsetUnsetViaDotNotation(): void
    {
        $array = ['a', 'b' => [0 => 'c', 1 => null]];
        $arrayy = new A($array);

        // ---

        $offset = 'b.0';

        static::assertTrue($arrayy->offsetExists($offset));

        $arrayy->offsetUnset($offset);
        unset($array['b'][0]);

        static::assertSame($array, $arrayy->toArray());
        /* @phpstan-ignore staticMethod.alreadyNarrowedType, isset.offset */
        static::assertFalse(isset($array[$offset]));
        static::assertFalse($arrayy->offsetExists($offset));

        // ---

        $offset = 'b.1';

        static::assertTrue($arrayy->offsetExists($offset));

        $arrayy->offsetUnset($offset);
        unset($array['b'][1]);

        static::assertSame([0 => 'a', 'b' => []], $array);
        static::assertSame($array, $arrayy->toArray());
        static::assertFalse(isset($array[$offset]));
        static::assertFalse($arrayy->offsetExists($offset));
    }

    public function testOrderByKey(): void
    {
        $array = [
            99  => 'aaa',
            100 => 'bcd',
            101 => 123,
            1   => 'Bcde',
            3   => 'bcde',
            4   => 1.1,
            0   => 0,
        ];

        // ------

        $arrayy = A::create($array)->sortKeys(\SORT_DESC, \SORT_REGULAR);
        $result = $arrayy->getArray();

        $expected = [
            101 => 123,
            100 => 'bcd',
            99  => 'aaa',
            4   => 1.1,
            3   => 'bcde',
            1   => 'Bcde',
            0   => 0,
        ];

        static::assertSame($expected, $result);

        // ------

        $arrayy = A::create($array)->sortKeys(\SORT_ASC);
        $result = $arrayy->getArray();

        $expected = [
            0   => 0,
            1   => 'Bcde',
            3   => 'bcde',
            4   => 1.1,
            99  => 'aaa',
            100 => 'bcd',
            101 => 123,
        ];

        static::assertSame($expected, $result);
    }

    public function testOrderByValueKeepIndex(): void
    {
        $array = [
            100 => 'abc',
            99  => 'aaa',
            2   => 'bcd',
            1   => 'hcd',
            3   => 'bce',
        ];

        $arrayy = A::create($array)->sortValueKeepIndex(\SORT_DESC);
        $result = $arrayy->getArray();

        $expected = [
            1   => 'hcd',
            3   => 'bce',
            2   => 'bcd',
            100 => 'abc',
            99  => 'aaa',
        ];

        static::assertSame($expected, $result);
    }

    public function testOrderByValueNewIndex(): void
    {
        $array = [
            1   => 'hcd',
            3   => 'bce',
            2   => 'bcd',
            100 => 'abc',
            99  => 'aaa',
        ];

        $arrayy = A::create($array)->sortValueNewIndex(\SORT_ASC, \SORT_REGULAR);
        $result = $arrayy->getArray();

        $expected = [
            0 => 'aaa',
            1 => 'abc',
            2 => 'bcd',
            3 => 'bce',
            4 => 'hcd',
        ];

        static::assertSame($expected, $result);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testPad(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->pad(10, 5);
        $resultArray = \array_pad($array, 10, 5);

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArray);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testPop(array $array): void
    {
        $arrayy = new A($array);
        $poppedValue = $arrayy->pop();
        $resultArray = $array;
        $poppedArrayValue = \array_pop($resultArray);

        static::assertSame($poppedArrayValue, $poppedValue);
        static::assertSame($resultArray, $arrayy->toArray());
    }

    /**
     * @dataProvider prependProvider()
     *
     * @param array $array
     * @param array $result
     * @param mixed $value
     */
    public function testPrepend($array, $result, $value): void
    {
        $arrayy = A::create($array)->prepend($value);

        static::assertSame($result, $arrayy->getArray());
    }

    public function testPrependKey(): void
    {
        $arrayy = new A(['id' => 999, 'name' => 'flux', 'group' => null, 'value' => 6868, 'when' => '2015-01-01']);
        $arrayyResult = new A(
            [
                'foo'   => 'lall',
                'id'    => 999,
                'name'  => 'flux',
                'group' => null,
                'value' => 6868,
                'when'  => '2015-01-01',
            ]
        );

        static::assertSame($arrayyResult->toString(), $arrayy->prepend('lall', 'foo')->toString());

        // ---

        $arrayy = new A(['id' => 999, 'name' => 'flux', 'group' => null, 'value' => 6868, 'when' => '2015-01-01']);
        $arrayyResult = new A(
            [
                0       => 'lall',
                'id'    => 999,
                'name'  => 'flux',
                'group' => null,
                'value' => 6868,
                'when'  => '2015-01-01',
            ]
        );

        static::assertSame($arrayyResult->toString(), $arrayy->prepend('lall')->toString());
    }

    /**
     * @dataProvider prependToEachKeyProvider
     *
     * @param array $array
     * @param array $result
     */
    public function testPrependToEachKey($array, $result): void
    {
        $resultTmp = A::create($array)->prependToEachKey('_foo');

        static::assertSame($result, $resultTmp->toArray());

        // ---

        $orig = A::create($array)->toArray();
        if ($orig !== [] && $result !== []) {
            static::assertNotSame($result, $orig);
        }
    }

    /**
     * @dataProvider prependToEachValueProvider
     *
     * @param array $array
     * @param array $result
     */
    public function testPrependToEachValue($array, $result): void
    {
        $resultTmp = A::create($array)->prependToEachValue('_foo');

        static::assertSame($result, $resultTmp->toArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testPush(array $array): void
    {
        $newElement1 = 5;
        $newElement2 = 10;

        $arrayy = new A($array);
        $resultArrayy = $arrayy->push($newElement1, $newElement2);
        $resultArray = $array;
        \array_push($resultArray, $newElement1, $newElement2);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);
    }

    /**
     * @dataProvider randomProvider()
     *
     * @param array    $array
     * @param int|null $take
     */
    public function testRandom($array, $take = null): void
    {
        $arrayy = A::create($array);
        $result = $arrayy->randomMutable($take)->getArray();

        static::assertContains($result[0], $array);
    }

    public function testRandomKey(): void
    {
        $array = [1 => 'one', 2 => 'two'];
        $arrayy = A::create($array);
        $result = $arrayy->randomKey();
        \assert($result !== null);

        static::assertArrayHasKey($result, $array);
    }

    public function testRandomKeys(): void
    {
        $array = [1 => 'one', 2 => 'two'];
        $arrayy = A::create($array);
        $result = $arrayy->randomKeys(2);

        static::assertArrayHasKey($result[0], $array);
        static::assertArrayHasKey($result[1], $array);
    }

    public function testAccessorsWrapAnArrayElement(): void
    {
        foreach (['first', 'last', 'randomValue', 'getRandomValue'] as $method) {
            $row = A::create([['id' => 1]])->{$method}();
            static::assertInstanceOf(A::class, $row, $method);
            static::assertSame(['id' => 1], $row->toArray(), $method);
        }

        foreach (['pop', 'shift'] as $method) {
            static::assertSame(['id' => 1], A::create([['id' => 1]])->{$method}(), $method);
        }
        static::assertSame(['id' => 1], A::create([['id' => 1]])->find(static fn (array $row): bool => true));
    }

    /**
     * @return array<string, array{0: \Closure(array<int, mixed>): A<int, mixed, array<int, mixed>>}>
     */
    public function lazyArrayyProvider(): array
    {
        return [
            'filter' => [static fn (array $data): A => A::create($data)->filter(static fn ($value): bool => true)],
            'generator function' => [static fn (array $data): A => A::createFromGeneratorFunction(static function () use ($data): \Generator {
                yield from $data;
            })],
            'filter after filter' => [static fn (array $data): A => A::create($data)
                ->filter(static fn ($value): bool => true)
                ->filter(static fn ($value): bool => true)],
            'map after filter' => [static fn (array $data): A => A::create($data)
                ->filter(static fn ($value): bool => true)
                ->map(static fn ($value) => $value)],
            'filter after generator function' => [static fn (array $data): A => A::createFromGeneratorFunction(static function () use ($data): \Generator {
                yield from $data;
            })->filter(static fn ($value): bool => true)],
            'array' => [static fn (array $data): A => A::create($data)],
        ];
    }

    /**
     * @dataProvider lazyArrayyProvider
     */
    public function testIterationDoesNotChangeLaterReads(\Closure $create): void
    {
        $rows = [['id' => 1], ['id' => 2]];
        $iterations = [
            'complete loop' => static function (A $arrayy): void {
                foreach ($arrayy as $row) {
                    static::assertInstanceOf(A::class, $row);
                }
            },
            'early break' => static function (A $arrayy): void {
                foreach ($arrayy as $row) {
                    break;
                }
            },
            'getIterator()' => static function (A $arrayy): void {
                $arrayy->getIterator();
            },
        ];
        $reads = [
            'pop' => [static fn (A $arrayy) => $arrayy->pop(), ['id' => 2]],
            'shift' => [static fn (A $arrayy) => $arrayy->shift(), ['id' => 1]],
            'find' => [static fn (A $arrayy) => $arrayy->find(static fn ($row): bool => true), ['id' => 1]],
            'toList' => [static fn (A $arrayy) => $arrayy->toList(), $rows],
            'toArray' => [static fn (A $arrayy) => $arrayy->toArray(), $rows],
            'getAll' => [static fn (A $arrayy) => $arrayy->getAll(), $rows],
            'map' => [static fn (A $arrayy) => $arrayy->map(static fn ($row) => \is_array($row))->toArray(), [true, true]],
            'filter' => [static fn (A $arrayy) => $arrayy->filter(static fn ($row): bool => \is_array($row))->toArray(), $rows],
            'getGenerator' => [static fn (A $arrayy) => \iterator_to_array($arrayy->getGenerator()), $rows],
        ];

        foreach ($iterations as $iterationName => $iterate) {
            foreach ($reads as $readName => [$read, $expected]) {
                $arrayy = $create($rows);
                $iterate($arrayy);
                static::assertSame($expected, $read($arrayy), $readName . ' after ' . $iterationName);
            }
        }
    }

    /**
     * @dataProvider lazyArrayyProvider
     */
    public function testLoopsOverTheSameObjectAreIndependent(\Closure $create): void
    {
        $arrayy = $create([1, 2, 3]);
        $pairs = [];
        foreach ($arrayy as $outer) {
            foreach ($arrayy as $inner) {
                $pairs[] = $outer . '-' . $inner;
            }
        }
        static::assertSame(['1-1', '1-2', '1-3', '2-1', '2-2', '2-3', '3-1', '3-2', '3-3'], $pairs);

        $arrayy = $create([1, 2, 3]);
        $seen = [];
        foreach ($arrayy as $value) {
            $seen[] = $value;
            if ($value === 1) {
                static::assertSame(3, $arrayy->pop());
            }
        }
        static::assertSame([1, 2, 3], $seen);
        static::assertSame([1, 2], $arrayy->toArray());

        $reads = [
            'count' => static fn (A $arrayy) => $arrayy->count(),
            'toArray' => static fn (A $arrayy) => $arrayy->toArray(),
            'contains' => static fn (A $arrayy) => $arrayy->contains(2),
            'find' => static fn (A $arrayy) => $arrayy->find(static fn ($value): bool => $value === 2),
            'inner break' => static function (A $arrayy): void {
                foreach ($arrayy as $value) {
                    break;
                }
            },
        ];
        foreach ($reads as $name => $read) {
            $arrayy = $create([1, 2, 3]);
            $seen = [];
            foreach ($arrayy as $value) {
                $seen[] = $value;
                $read($arrayy);
                if (\count($seen) > 3) {
                    break;
                }
            }
            static::assertSame([1, 2, 3], $seen, $name . ' in a loop');
        }
    }

    public function testLoopsOverSearchedKeysOfALazyObjectAreIndependent(): void
    {
        $keys = A::create(['a' => 1, 'b' => 2, 'c' => 1])
            ->filter(static fn ($value): bool => true)
            ->keys(false, [1]);

        $pairs = [];
        foreach ($keys as $outer) {
            foreach ($keys as $inner) {
                $pairs[] = $outer . '-' . $inner;
            }
        }
        static::assertSame(['a-a', 'a-c', 'c-a', 'c-c'], $pairs);
    }

    /**
     * @dataProvider lazyArrayyProvider
     */
    public function testRowsOfALoopCanBeLoopedOver(\Closure $create): void
    {
        $seen = [];
        foreach ($create([['id' => 1, 'tags' => ['a']], ['id' => 2, 'tags' => ['b']]]) as $row) {
            foreach ($row as $key => $value) {
                $seen[] = [$key, $value instanceof A ? $value->toArray() : $value];
            }
        }

        static::assertSame([['id', 1], ['tags', ['a']], ['id', 2], ['tags', ['b']]], $seen);
    }

    /**
     * @dataProvider lazyArrayyProvider
     */
    public function testEndMovesToTheLastElement(\Closure $create): void
    {
        $arrayy = $create(['a' => 1, 'b' => 2, 'c' => 3]);
        static::assertSame(3, $arrayy->end());
        static::assertSame(3, $arrayy->current());
        static::assertSame('c', $arrayy->key());
        static::assertFalse($arrayy->next());
        static::assertSame(['a' => 1, 'b' => 2, 'c' => 3], $arrayy->toArray());

        static::assertSame(['id' => 2], $create([['id' => 1], ['id' => 2]])->end());

        $empty = $create([]);
        static::assertFalse($empty->end());
        static::assertFalse($empty->current());
        static::assertNull($empty->key());
    }

    /**
     * @dataProvider lazyArrayyProvider
     */
    public function testAnEarlyBreakDoesNotMoveThePositionOfTheObject(\Closure $create): void
    {
        foreach ([false, true] as $readBefore) {
            $arrayy = $create([1, 2, 3]);
            if ($readBefore) {
                static::assertSame(1, $arrayy->current());
            }

            foreach ($arrayy as $value) {
                if ($value === 2) {
                    break;
                }
            }

            static::assertSame(1, $arrayy->current());
            static::assertSame(0, $arrayy->key());
            static::assertSame(2, $arrayy->next());
        }
    }

    public function testIterationWrapsRowsInTheSubclass(): void
    {
        $response = new GetAccountsResponse([['id' => 1]], \Arrayy\ArrayyIterator::class, false);
        $rows = $response->filter(static fn ($row): bool => true);

        foreach ([1, 2] as $loop) {
            foreach ($rows as $row) {
                static::assertInstanceOf(GetAccountsResponse::class, $row, 'loop ' . $loop);
            }
        }
    }

    public function testRandomValue(): void
    {
        $array = [1 => 'one', 2 => 'two'];
        $arrayy = A::create($array);
        $result = $arrayy->randomValue();

        static::assertContains($result, $array);
    }

    public function testRandomValues(): void
    {
        $array = [1 => 'one', 2 => 'two'];
        $arrayy = A::create($array);
        $result = $arrayy->randomValues(2);

        static::assertContains($result[0], $array);
        static::assertContains($result[1], $array);
    }

    /**
     * @dataProvider randomWeightedProvider()
     *
     * @param array    $array
     * @param int|null $take
     */
    public function testRandomWeighted($array, $take = null): void
    {
        $arrayy = A::create($array);
        $result = $arrayy->randomWeighted([0], $take)->getArray();

        static::assertContains($result[0], $array);
    }

    public function testReduce(): void
    {
        $testArray = ['foo', 2 => 'bar', 4 => 'lall'];

        $myReducer = static function ($resultArray, $value) {
            if ($value === 'foo') {
                $resultArray[] = $value;
            }

            return $resultArray;
        };

        $arrayy = A::create($testArray)->reduce($myReducer);

        $expected = ['foo'];
        static::assertSame($expected, $arrayy->getArray());
    }

    public function testReduceViaFunction(): void
    {
        $testArray = ['foo', 2 => 'bar', 4 => 'lall'];

        /**
         * @param array $resultArray
         * @param mixed $value
         *
         * @return array
         */
        $myReducer = static function ($resultArray, $value): array {
            if ($value === 'foo') {
                $resultArray[] = $value;
            }

            return $resultArray;
        };

        $arrayy = A::create($testArray)->reduce($myReducer);

        $expected = ['foo'];
        static::assertSame($expected, $arrayy->getArray());
    }

    /**
     * @dataProvider reduceDimensionProvider
     *
     * @param array $array
     * @param array $expected
     * @param bool  $unique
     */
    public function testReduceDimension(array $array, array $expected, bool $unique = false): void
    {
        $arrayy = new A($array);
        $result = $arrayy->reduce_dimension($unique)->getArray();

        static::assertSame($expected, $result);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testTestgetValues(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->getValues()->getArray();
        $resultArray = \array_values($array);

        static::assertSame([], \array_diff($resultArrayy, $resultArray));
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testGetValuesYield(array $array): void
    {
        $arrayy = new A($array);
        $resultGenerator = $arrayy->getValuesYield();
        $result = [];
        foreach ($resultGenerator as $key => $value) {
            $result[$key] = $value;
        }
        $resultArray = \array_values($array);

        static::assertSame([], \array_diff($result, $resultArray));
    }


    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testGetGetBackwardsGenerator(array $array): void
    {
        $arrayy = new A($array);
        $resultGenerator = $arrayy->getBackwardsGenerator();
        $result = [];
        foreach ($resultGenerator as $key => $value) {
            $result[$key] = $value;
        }
        $resultArray = \array_values($array);

        static::assertSame(array_reverse($result, true), $array);
        static::assertSame([], \array_diff($result, $resultArray));
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testReindex(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->reindex()->getArray();
        $resultArray = \array_values($array);

        static::assertSame([], \array_diff($resultArrayy, $resultArray));
    }

    public function testReindexSimple(): void
    {
        $testArray = [2 => 1, 3 => 2];
        $arrayy = new A($testArray);
        $arrayy->reindex();

        $result = [0 => 1, 1 => 2];

        static::assertSame($result, $arrayy->getArray());
    }

    public function testPartition(): void
    {
        $array = [1, 2, 3, 4];
        $arrayy = A::create($array)->partition(
            static function ($value) {
                return $value % 2 !== 0;
            }
        );
        static::assertEquals([0 => 1, 2 => 3], $arrayy[0]->toArray());
        static::assertEquals([1 => 2, 3 => 4], $arrayy[1]->toArray());

        // ---

        $array = [1 => 'foo', 2 => 'bar', 3 => 'lall', 4 => '123'];
        $arrayy = A::create($array)->partition(
            static function ($value, $key) {
                return $key % 2 !== 0;
            }
        );
        static::assertEquals([1 => 'foo', 3 => 'lall'], $arrayy[0]->toArray());
        static::assertEquals([2 => 'bar', 4 => '123'], $arrayy[1]->toArray());
    }

    public function testReject(): void
    {
        $array = [1, 2, 3, 4];
        $arrayy = A::create($array)->reject(
            static function ($value) {
                return $value % 2 !== 0;
            }
        );
        static::assertSame([1 => 2, 3 => 4], $arrayy->getArray());

        // ---

        $array = [1 => 'foo', 2 => 'bar', 3 => 'lall', 4 => '123'];
        $arrayy = A::create($array)->reject(
            static function ($value, $key) {
                return $key % 2 !== 0;
            }
        );
        static::assertSame([2 => 'bar', 4 => '123'], $arrayy->getArray());
    }

    public function testValidate(): void
    {
        $array = [2, 4];
        $result = A::create($array)->validate(
            static function ($value) {
                return $value % 2 === 0;
            }
        );
        static::assertTrue($result);

        // ---

        $array = [1, 4];
        $result = A::create($array)->validate(
            static function ($value) {
                return $value % 2 === 0;
            }
        );
        static::assertFalse($result);

        // ---

        $array = [2 => 1, 4 => 3];
        $result = A::create($array)->validate(
            static function ($value, $key) {
                return $key % 2 === 0;
            }
        );
        static::assertTrue($result);
    }

    /**
     * @dataProvider removeProvider()
     *
     * @param array $array
     * @param mixed $key
     * @param array $result
     */
    public function testRemove($array, $key, $result): void
    {
        $arrayy = new A($array);
        $resultTmp = $arrayy->remove($key)->getArray();
        static::assertSame($result, $resultTmp);
    }

    /**
     * @dataProvider removeFirstProvider()
     *
     * @param array $array
     * @param array $result
     */
    public function testRemoveFirst($array, $result): void
    {
        $arrayy = A::create($array)->removeFirst();

        static::assertSame($result, $arrayy->getArray());
    }

    /**
     * @dataProvider removeLastProvider()
     *
     * @param array $array
     * @param array $result
     */
    public function testRemoveLast($array, $result): void
    {
        $arrayy = A::create($array)->removeLast();

        static::assertSame($result, $arrayy->getArray());
    }

    /**
     * @dataProvider removeV2Provider()
     *
     * @param array $array
     * @param array $result
     * @param mixed $key
     */
    public function testRemoveV2($array, $result, $key): void
    {
        $arrayy = A::create($array)->remove($key);

        static::assertSame($result, $arrayy->getArray());
    }

    /**
     * @dataProvider removeValueProvider()
     *
     * @param array $array
     * @param array $result
     * @param mixed $value
     */
    public function testRemoveValue($array, $result, $value): void
    {
        $arrayy = A::create($array)->removeValue($value);

        static::assertSame($result, $arrayy->getArray());

        // --

        $arrayy = A::create($array)->removeElement($value);

        static::assertSame($result, $arrayy->getArray());
    }

    public function testRepeat(): void
    {
        $arrayTmp = ['lall'];
        $arrayExpected = [['lall'], ['lall'], ['lall']];

        $arrayyTmp = A::create($arrayTmp);
        $arrayyResult = $arrayyTmp->repeat(3);
        static::assertSame($arrayExpected, $arrayyResult->getArray());

        // --

        $arrayTmp = ['lall'];
        $arrayExpected = [];

        $arrayyTmp = A::create($arrayTmp);
        $arrayyResult = $arrayyTmp->repeat(0);
        static::assertSame($arrayExpected, $arrayyResult->getArray());

        // --

        $arrayTmp = ['foo', 'bar'];
        $arrayExpected = [['foo', 'bar'], ['foo', 'bar']];

        $arrayyTmp = A::create($arrayTmp);
        $arrayyResult = $arrayyTmp->repeat(2);
        static::assertSame($arrayExpected, $arrayyResult->getArray());
    }

    public function testReplace(): void
    {
        $arraySource = [1 => 'foo', 2 => 'foo2', 3 => 'bar'];
        $arrayyTmp = A::create($arraySource);

        $arrayy = $arrayyTmp->replace(1, 'notfoo', 'notbar');
        $matcher = [
            2        => 'foo2',
            3        => 'bar',
            'notfoo' => 'notbar',
        ];
        static::assertSame($matcher, $arrayy->getArray());
        static::assertSame($arraySource, $arrayyTmp->getArray());
    }

    public function testReplaceAllKeys(): void
    {
        $firstArray = [
            1 => 'one',
            2 => 'two',
            3 => 'three',
        ];
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($firstArray);
        $resultArrayy = $arrayy->replaceAllKeys($secondArray)->getArray();
        $resultArray = \array_combine($secondArray, $firstArray);

        static::assertSame($resultArray, $resultArrayy);
    }

    public function testReplaceAllKeysV2(): void
    {
        $firstArray = [
            1 => 'one',
            2 => 'two',
            3 => 'three',
        ];
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($firstArray);
        $resultArrayy = $arrayy->replaceAllKeys($secondArray)->getArray();

        $result = [
            1     => 'one',
            'one' => 'two',
            2     => 'three',
        ];
        static::assertSame($result, $resultArrayy);
    }

    public function testReplaceAllValues(): void
    {
        $firstArray = [
            1 => 'one',
            2 => 'two',
            3 => 'three',
        ];
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($firstArray);
        $resultArrayy = $arrayy->replaceAllValues($secondArray);
        $resultArray = (array) \array_combine($firstArray, $secondArray);

        self::assertImmutable($arrayy, $resultArrayy, $firstArray, $resultArray);
    }

    public function testReplaceAllValuesV2(): void
    {
        $firstArray = [
            1 => 'one',
            2 => 'two',
            3 => 'three',
        ];
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($firstArray);
        $resultArrayy = $arrayy->replaceAllValues($secondArray);

        $result = [
            'one'   => 1,
            'two'   => 'one',
            'three' => 2,
        ];

        static::assertSame($result, $resultArrayy->getArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testReplaceIn(array $array): void
    {
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($array);
        $resultArrayy = $arrayy->mergePrependKeepIndex($secondArray)->getArray();
        $resultArray = \array_replace($secondArray, $array);

        static::assertSame([], \array_diff($resultArrayy, $resultArray));
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testReplaceInRecursively(array $array): void
    {
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($array);
        $resultArrayy = $arrayy->mergePrependKeepIndex($secondArray, true)->getArray();
        $resultArray = \array_replace_recursive($secondArray, $array);

        static::assertSame([], \array_diff($resultArrayy, $resultArray));
    }

    public function testReplaceKeys(): void
    {
        $arrayy = A::create([1 => 'bar', 'foo' => 'foo'])->replaceKeys([1 => 2, 'foo' => 'replaced']);

        static::assertSame('bar', $arrayy[2]);
        static::assertSame('foo', $arrayy['replaced']);

        $arrayy = A::create([1 => 'bar', 'foo' => 'foo'])->replaceKeys([1, 'foo' => 'replaced']);

        static::assertSame('bar', $arrayy[1]);
        static::assertSame('foo', $arrayy['replaced']);
    }

    public function testReplaceOneValue(): void
    {
        $testArray = ['bar', 'foo' => 'foo', 'foobar' => 'foobar'];
        $arrayy = A::create($testArray)->replaceOneValue('foo', 'replaced');

        static::assertSame('replaced', $arrayy['foo']);
        static::assertSame('foobar', $arrayy['foobar']);
    }

    public function testReplaceV2(): void
    {
        $arrayyTmp = A::create([1 => 'foo', 2 => 'foo2', 3 => 'bar']);

        $arrayy = $arrayyTmp->replace(2, 'notfoo', 'notbar');
        $matcher = [
            1        => 'foo',
            3        => 'bar',
            'notfoo' => 'notbar',
        ];

        static::assertSame($matcher, $arrayy->getArray());
        static::assertNotSame($arrayyTmp, $arrayy);
    }

    public function testReplaceValues(): void
    {
        $testArray = ['bar', 'foo' => 'foo', 'foobar' => 'foobar'];
        $arrayy = A::create($testArray)->replaceValues('foo', 'replaced');

        static::assertSame('replaced', $arrayy['foo']);
        static::assertSame('replacedbar', $arrayy['foobar']);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testReplaceWith(array $array): void
    {
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($array);
        $resultArrayy = $arrayy->mergeAppendKeepIndex($secondArray)->getArray();
        $resultArray = \array_replace($array, $secondArray);

        static::assertSame([], \array_diff($resultArrayy, $resultArray));
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testReplaceWithRecursively(array $array): void
    {
        $secondArray = [
            'one' => 1,
            1     => 'one',
            2     => 2,
        ];

        $arrayy = new A($array);
        $resultArrayy = $arrayy->mergeAppendKeepIndex($secondArray, true)->getArray();
        $resultArray = \array_replace_recursive($array, $secondArray);

        static::assertSame([], \array_diff($resultArrayy, $resultArray));
    }

    /**
     * @dataProvider restProvider()
     *
     * @param array $array
     * @param array $result
     * @param int   $from
     */
    public function testRest($array, $result, $from = 1): void
    {
        $arrayy = A::create($array);

        static::assertSame($result, $arrayy->rest($from)->getArray(), 'tested:' . \print_r($array, true));
    }

    /**
     * @dataProvider reverseProvider()
     *
     * @param array $array
     * @param array $result
     */
    public function testReverse($array, $result): void
    {
        $arrayy = A::create($array)->reverse();

        static::assertSame($result, $arrayy->getArray());
    }

    /**
     * @dataProvider searchIndexProvider()
     *
     * @param false|int|string $expected
     * @param array            $array
     * @param mixed            $value
     */
    public function testSearchIndex($expected, $array, $value): void
    {
        $arrayy = new A($array);

        static::assertSame($expected, $arrayy->searchIndex($value));
    }

    /**
     * @dataProvider searchValueProvider()
     *
     * @param array $expected
     * @param array $array
     * @param mixed $value
     */
    public function testSearchValue($expected, $array, $value): void
    {
        $arrayy = new A($array);

        static::assertSame($expected, $arrayy->searchValue($value)->getArray());
    }

    public function testSerialize(): void
    {
        $testArray = [1, 4, 7];
        $arrayy = A::create($testArray);
        $result = $arrayy->serialize();

        static::assertStringContainsString('a:3:{i:0;i:1;i:1;i:4;i:2;i:7;}', $result);
        static::assertStringContainsString($result, \serialize($arrayy));
        static::assertSame($arrayy->getArray(), \unserialize(\serialize($arrayy))->getArray());

        // create a object with an "arrayy"-property

        $object = new \stdClass();
        $object->arrayy = $arrayy;

        static::assertSame($object->arrayy, $arrayy);

        // serialize + tests
        if (\PHP_VERSION_ID < 70400) {
            static::assertStringContainsString('O:8:"stdClass":1:{s:6:"arrayy";C:13:"Arrayy\Arrayy":', \serialize($object));
            static::assertNotSame($object, \unserialize(\serialize($object)));
        } else {
            static::assertStringContainsString('O:8:"stdClass":1:{s:6:"arrayy";O:13:"Arrayy\\Arrayy":', \serialize($object));
            static::assertNotSame($object, \unserialize(\serialize($object)));
        }

        $arrayy = new A([1 => 1, 2 => 2, 3 => 3]);
        $serialized = $arrayy->serialize();
        $arrayy = new A();
        $result = $arrayy->unserialize($serialized);

        static::assertSame([1 => 1, 2 => 2, 3 => 3], $result->getArray());

        // ---

        $modelMeta = CityData::meta();
        $model = new CityData(
            [
                $modelMeta->name  => 'Düsseldorf',
                $modelMeta->plz   => null,
                $modelMeta->infos => ['foo'],
            ]
        );

        // serialize + tests
        if (\PHP_VERSION_ID < 70400) {
            static::assertInstanceOf(CityData::class, $model);
            static::assertStringContainsString('C:21:"Arrayy\tests\CityData":', \serialize($model));
            static::assertNotSame($model, \unserialize(\serialize($model)));
            static::assertInstanceOf(CityData::class, $model);
        } else {
            static::assertInstanceOf(CityData::class, $model);
            static::assertStringContainsString('O:21:"Arrayy\tests\CityData":', \serialize($model));
            static::assertNotSame($model, \unserialize(\serialize($model)));
            static::assertInstanceOf(CityData::class, $model);
        }
    }

    public function testSerializeSimple(): void
    {
        $arrayy = A::create([1, 'a', 4.4]);

        static::assertSame($arrayy->getArray(), \unserialize(\serialize($arrayy))->getArray());
    }

    /**
     * @dataProvider setProvider()
     *
     * @param array $array
     * @param mixed $key
     * @param mixed $value
     */
    public function testSet($array, $key, $value): void
    {
        $arrayy = new A($array);
        $arrayy = $arrayy->set($key, $value)->getArray();
        static::assertSame($value, $arrayy[$key]);
    }

    /**
     * @dataProvider setAndGetProvider()
     *
     * @param array $array
     * @param mixed $key
     * @param mixed $value
     */
    public function testSetAndGet($array, $key, $value): void
    {
        $arrayy = new A($array);
        $result = $arrayy->setAndGet($key, $value);
        static::assertSame($value, $result);
    }

    public function testSetAndGetSimple(): void
    {
        $arrayy = new A([1, 2, 3]);
        $result = $arrayy->setAndGet(0, 4);

        $expected = 1;
        static::assertSame($expected, $result);

        // ---

        $arrayy = new A([1 => 1, 2 => 2, 3 => 3]);
        $result = $arrayy->setAndGet(0, 4);

        $expected = 4;
        static::assertSame($expected, $result);
    }

    public function testSetV2(): void
    {
        $arrayy = new A(['foo bar', 'UTF-8']);
        $arrayy[1] = 'öäü';
        self::assertArrayy($arrayy);
        static::assertSame('foo bar,öäü', (string) $arrayy);
    }

    public function testSetValueViaMagicSet(): void
    {
        $arrayy = new A(['Lars' => ['lastname' => 'Mueller2']]);

        /* @phpstan-ignore property.notFound */
        $arrayy->Lars = ['lastname' => 'Moelleken'];
        /* @phpstan-ignore property.notFound */
        $arrayy->Sven = ['lastname' => 'Moelleken'];
        /* @phpstan-ignore property.notFound */
        $arrayy->foo = ['lastname' => null];

        $resultTmp = $arrayy->get('Lars');
        static::assertSame(['lastname' => 'Moelleken'], $resultTmp->getArray());

        $resultTmp = $arrayy->get('Sven');
        static::assertSame(['lastname' => 'Moelleken'], $resultTmp->getArray());

        $resultTmp = $arrayy->get('foo');
        static::assertSame(['lastname' => null], $resultTmp->getArray());

        $resultTmp = $arrayy->get('Lars.lastname');
        static::assertSame('Moelleken', $resultTmp);

        $resultTmp = $arrayy->get('Sven.lastname');
        static::assertSame('Moelleken', $resultTmp);

        $resultTmp = $arrayy->get('foo.lastname');
        static::assertNull($resultTmp);
    }

    /**
     * The section "Keys with a dot" in "build/docs/base.md" describes these results.
     */
    public function testKeysWithADot(): void
    {
        $data = ['a.b' => 1, 'c' => ''];
        $lazy = A::createFromGeneratorFunction(static function () use ($data) {
            yield from $data;
        });
        $reference = (new A())->createByReference($data);

        static::assertSame(['a' => ['b' => 1], 'c' => ''], (new A($data))->getArray());
        static::assertSame(['a' => ['b' => 1], 'c' => ''], A::create($data)->getArray());
        static::assertSame(1, (new A($data))->get('a.b'));

        foreach ([$lazy, $reference] as $arrayy) {
            static::assertSame($data, $arrayy->getArray());
            static::assertSame(1, $arrayy->get('a.b'));
            static::assertSame(['a.b' => 1], $arrayy->filter()->getArray());
            static::assertSame(['a.b' => 2, 'c' => 2], $arrayy->map(static fn () => 2)->getArray());
            static::assertSame(['a' => ['b' => 1]], $arrayy->stripEmpty()->getArray());
            static::assertSame(['a' => ['b' => 1], 'c' => '', 'd' => 1], $arrayy->mergeAppendKeepIndex(['d' => 1])->getArray());
        }

        // Another separator set by a subclass keeps the key, "changeSeparator()" does not.
        $subclass = new class($data) extends A {
            protected $pathSeparator = '/';
        };
        static::assertSame($data, $subclass->getArray());
        static::assertSame(['a.b' => 1], $subclass->stripEmpty()->getArray());
        static::assertSame(1, $subclass::create(['a' => ['b' => 1]])->get('a/b'));

        $changed = (new A($data))->changeSeparator('/');
        static::assertSame(['a' => ['b' => 1], 'c' => ''], $changed->getArray());
        $changed = (new A())->changeSeparator('/')->set('a.b', 1);
        static::assertSame(['a.b' => 1], $changed->getArray());
        static::assertSame(['a' => ['b' => 1]], $changed->stripEmpty()->getArray());
    }

    /**
     * @dataProvider keyWithADotAndShorterKeyProvider
     *
     * @param array<mixed> $data
     * @param array<mixed> $expected
     */
    public function testKeyWithADotAndShorterKey(array $data, array $expected): void
    {
        static::assertSame($expected, (new A($data))->getArray());
        static::assertSame($expected, A::createFromObject(new \ArrayIterator($data))->getArray());

        // The same with another separator, also with more than one char.
        $replace = static function (array $array): array {
            $return = [];
            foreach ($array as $key => $value) {
                $return[\str_replace('.', '::', (string) $key)] = $value;
            }

            return $return;
        };
        $subclass = new class($replace($data)) extends A {
            protected $pathSeparator = '::';
        };
        static::assertSame($replace($expected), $subclass->getArray());
    }

    /**
     * @return array<string,array{0: array<mixed>, 1: array<mixed>}>
     */
    public static function keyWithADotAndShorterKeyProvider(): array
    {
        $object = new \stdClass();
        $arrayy = new A(['b' => 3]);

        return [
            'array, later'              => [['a.b' => 1, 'a' => ['c' => 2]], ['a' => ['c' => 2, 'b' => 1]]],
            'array, before'             => [['a' => ['c' => 2], 'a.b' => 1], ['a' => ['c' => 2, 'b' => 1]]],
            'empty array, later'        => [['a.b' => 1, 'a' => []], ['a' => ['b' => 1]]],
            'null, later'               => [['a.b' => 1, 'a' => null], ['a' => ['b' => 1]]],
            'null, before'              => [['a' => null, 'a.b' => 1], ['a' => ['b' => 1]]],
            'number, later'             => [['a.b' => 1, 'a' => 2], ['a' => 2, 'a.b' => 1]],
            'number, before'            => [['a' => 2, 'a.b' => 1], ['a' => 2, 'a.b' => 1]],
            'false, later'              => [['a.b' => 1, 'a' => false], ['a' => false, 'a.b' => 1]],
            'object, later'             => [['a.b' => 1, 'a' => $object], ['a' => $object, 'a.b' => 1]],
            'object, before'            => [['a' => $object, 'a.b' => 1], ['a' => $object, 'a.b' => 1]],
            'integer key, later'        => [['1.2' => 'x', 1 => 'y'], [1 => 'y', '1.2' => 'x']],
            'same path, array later'    => [['a.b' => 1, 'a' => ['b' => 2]], ['a' => ['b' => 2]]],
            'same path, array before'   => [['a' => ['b' => 2], 'a.b' => 1], ['a' => ['b' => 1]]],
            'same path, null later'     => [['a.b' => 1, 'a' => ['b' => null]], ['a' => ['b' => null]]],
            'same path, object later'   => [['a.b' => 1, 'a' => $arrayy], ['a' => $arrayy]],
            'deeper, all together'      => [
                ['a.b.c' => 1, 'x' => 0, 'a.b' => ['d' => 2], 'a.e' => 3, 'a' => ['f' => 4]],
                ['a' => ['f' => 4, 'b' => ['d' => 2, 'c' => 1], 'e' => 3], 'x' => 0],
            ],
            'deeper, number between'    => [
                ['a.b.c' => 1, 'a.b' => 2, 'a' => ['f' => 4]],
                ['a' => ['f' => 4, 'b' => 2], 'a.b.c' => 1],
            ],
            'deeper, number in array'   => [
                ['a.b.c' => 1, 'a' => ['b' => 2]],
                ['a' => ['b' => 2], 'a.b.c' => 1],
            ],
            'deeper, same path twice'   => [
                ['a.b.c' => 1, 'a.b' => ['c' => 2, 'd' => 3], 'a' => ['f' => 4]],
                ['a' => ['f' => 4, 'b' => ['c' => 2, 'd' => 3]]],
            ],
            'deeper, shorter key first' => [
                ['a.b' => ['c' => 2, 'd' => 3], 'a.b.c' => 1, 'a' => ['f' => 4]],
                ['a' => ['f' => 4, 'b' => ['c' => 1, 'd' => 3]]],
            ],
            'shorter key in between'    => [
                ['a.b.c' => 1, 'a' => ['f' => 4], 'a.b' => ['d' => 2]],
                ['a' => ['f' => 4, 'b' => ['d' => 2, 'c' => 1]]],
            ],
            'order of the keys'         => [
                ['a.b.c' => 1, 'a.x' => 0, 'z' => 0, 'a.b' => ['c' => 2]],
                ['a' => ['b' => ['c' => 2], 'x' => 0], 'z' => 0],
            ],
            'similar keys'              => [['ab.c' => 1, 'a' => 2, 'a.' => 3], ['ab' => ['c' => 1], 'a' => 2, 'a.' => 3]],
        ];
    }

    public function testKeptKeyWithADotCanBeUsed(): void
    {
        $arrayy = new A(['a.b' => 1, 'a' => 2]);

        static::assertSame(1, $arrayy->get('a.b'));
        static::assertSame(1, $arrayy['a.b']);
        static::assertTrue($arrayy->has('a.b'));
        static::assertSame(['a' => 2, 'a.b' => 1], $arrayy->stripEmpty()->getArray());
        static::assertSame(['a' => 2], $arrayy->remove('a.b')->getArray());
    }

    public function testKeysWithADotOfAnIteratorWithRepeatedKeys(): void
    {
        $create = static function (array $entries): array {
            return A::createFromObject((static function () use ($entries) {
                foreach ($entries as [$key, $value]) {
                    yield $key => $value;
                }
            })())->getArray();
        };

        static::assertSame(['a' => ['b' => 3]], $create([['a.b', 1], ['a', ['b' => 2]], ['a.b', 3]]));
        static::assertSame(['a' => 1, 'a.b' => 3], $create([['a', 1], ['a.b', 2], ['a.b', 3]]));
        static::assertSame(['a' => ['c' => 4], 'a.b' => 3], $create([['a', 1], ['a.b', 3], ['a', ['c' => 4]]]));
        static::assertSame(['a' => 1, 'c' => 4, 'a.b' => 2], $create([['a', 1], ['c', 3], ['c', 4], ['a.b', 2]]));
        static::assertSame(['x' => 3, 'y' => 2], $create([['x', 1], ['y', 2], [null, 4], ['x', 3]]));

        // Also a value that is replaced by a later one has to have the right type.
        $this->expectException(\TypeError::class);
        \Arrayy\Type\StringCollection::createFromObject((static function () {
            yield 'k' => 1;
            yield 'k' => 'x';
        })());
    }

    public function testKeysWithADotInACollection(): void
    {
        $strings = \Arrayy\Collection\Collection::construct('string', ['z']);
        $collection = new \Arrayy\Type\StringCollection(['a.b' => $strings, 'a' => 'x', 'c' => 'y']);
        static::assertSame(['a' => 'x', 'a.b' => 'z', 'c' => 'y'], $collection->getArray());

        // The separator is the same as before.
        static::assertSame('q', $collection->set('d.e', 'q')->getArray()['d']['e']);

        $this->expectException(\TypeError::class);
        \Arrayy\Collection\Collection::construct(
            'string|' . \Arrayy\Collection\Collection::class,
            ['a.b' => 'ok', 'a' => \Arrayy\Collection\Collection::construct('int', [1])]
        );
    }

    public function testTypeOfKeysWithADotAndShorterKeys(): void
    {
        $class = \get_class(new class() extends A {
            protected $checkPropertyTypes = true;

            protected $checkForMissingPropertiesInConstructor = true;

            protected $checkPropertiesMismatch = false;

            protected function getPropertiesFromPhpDoc()
            {
                return ['a.b' => new \Arrayy\TypeCheck\TypeCheckSimple('int')];
            }
        });

        static::assertSame(['a' => 'x', 'a.b' => 1], (new $class(['a.b' => 1, 'a' => 'x']))->getArray());

        // Every value is checked, also a value that is kept with its key or replaced by a later one.
        foreach ([['a.b' => 'y', 'a' => 'x'], ['a.b' => 'y', 'a' => ['b' => 1]]] as $data) {
            try {
                $result = (new $class($data))->toJson();
                static::fail('No exception for: ' . $result);
            } catch (\TypeError $e) {
                static::assertStringContainsString('int', $e->getMessage());
            }
        }

        // createFromObject() checks the types, too.
        $this->expectException(\TypeError::class);
        $class::createFromObject(new \ArrayIterator(['a.b' => 'y', 'a' => 'x']));
    }

    public function testSetViaDotNotation(): void
    {
        $arrayy = new A(['Lars' => ['lastname' => 'Moelleken']]);

        static::assertSame(['lastname' => 'Moelleken'], $arrayy['Lars']->getArray());

        $result = $arrayy->get('Lars.lastname');
        static::assertSame('Moelleken', $result);

        static::assertSame(['lastname' => 'Moelleken'], $arrayy['Lars']->getArray());

        /* @phpstan-ignore property.notFound */
        static::assertSame(['lastname' => 'Moelleken'], $arrayy->Lars->getArray());

        /* @phpstan-ignore property.notFound */
        static::assertSame('Moelleken', $arrayy->Lars->lastname);

        static::assertSame('Moelleken', $arrayy['Lars']['lastname']);

        $tmp = $arrayy['Lars'];
        static::assertSame('Moelleken', $tmp['lastname']);

        // set an new value - via dot-notation
        $result = $arrayy->set('Lars.lastname', 'Müller');

        $resultTmp = $result->get('Lars');
        static::assertSame(['lastname' => 'Müller'], $resultTmp->getArray());
        $resultTmp = $result->get('Lars.lastname');
        static::assertSame('Müller', $resultTmp);

        // set an new value, again - via array-syntax - multi-dim set isn't working :/
        $arrayyLars = new A($arrayy['Lars']);
        $arrayyLars['lastname'] = 'Mueller';
        $arrayy['Lars'] = $arrayyLars;

        $resultTmp = $arrayy->get('Lars');
        static::assertSame(['lastname' => 'Mueller'], $resultTmp->getArray());
        $resultTmp = $arrayy->get('Lars.lastname');
        static::assertSame('Mueller', $resultTmp);

        // set an new value, again - via array-syntax - multi-dim set isn't working :/
        $arrayy['Lars'] = ['lastname' => 'Mueller'];

        $resultTmp = $arrayy->get('Lars');
        static::assertSame(['lastname' => 'Mueller'], $resultTmp->getArray());
        $resultTmp = $arrayy->get('Lars.lastname');
        static::assertSame('Mueller', $resultTmp);

        // set a new value, again - via object-syntax
        /* @phpstan-ignore property.notFound */
        $arrayy->Lars = ['lastname' => 'Mueller2'];

        $resultTmp = $arrayy->get('Lars');
        static::assertSame(['lastname' => 'Mueller2'], $resultTmp->getArray());
        $resultTmp = $arrayy->get('Lars.lastname');
        static::assertSame('Mueller2', $resultTmp);

        // set an new "null"-value, again - via object-syntax
        $arrayy->Lars = ['lastname' => null];

        $resultTmp = $arrayy->get('Lars');
        static::assertSame(['lastname' => null], $resultTmp->getArray());
        $resultTmp = $arrayy->get('Lars.lastname');
        static::assertNull($resultTmp);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testShift(array $array): void
    {
        $arrayy = new A($array);
        $shiftedValue = $arrayy->shift();
        $resultArray = $array;
        $shiftedArrayValue = \array_shift($resultArray);

        static::assertSame($shiftedArrayValue, $shiftedValue);
        static::assertSame($resultArray, $arrayy->toArray());
    }

    public function testShuffle(): void
    {
        $arrayy = A::create([1 => 'bar', 'foo' => 'foo'])->shuffle();

        static::assertContains('bar', $arrayy->getArray());
        static::assertContains('foo', $arrayy->getArray());

        // ---

        $arrayy = A::create([1 => 'bar', 'foo' => 'foo'])->shuffle(true);

        static::assertContains('bar', $arrayy->getArray());
        static::assertContains('foo', $arrayy->getArray());
    }

    public function testSimpleAt(): void
    {
        $result = A::create();
        $closure = static function ($value, $key) use ($result) {
            $result[$key] = ':' . $value . ':';
        };

        A::create(['foo', 'bar' => 'bis'])->at($closure);
        static::assertSame(A::create([':foo:', 'bar' => ':bis:'])->getArray(), $result->getArray());
    }

    public function testSizeIs(): void
    {
        $a = A::create([1, 2]);

        static::assertTrue($a->sizeIs(2));
        static::assertFalse($a->sizeIs(3));
        static::assertFalse($a->sizeIs(0));
    }

    public function testSizeIsLessThen(): void
    {
        $a = A::create([1, 2]);

        static::assertFalse($a->sizeIsLessThan(0));
        static::assertFalse($a->sizeIsLessThan(2));
        static::assertTrue($a->sizeIsLessThan(3));
    }

    public function testSizeIsGreaterThan(): void
    {
        $a = A::create([1, 2]);

        static::assertFalse($a->sizeIsGreaterThan(2));
        static::assertTrue($a->sizeIsGreaterThan(1));
        static::assertTrue($a->sizeIsGreaterThan(0));
    }

    public function testSizeIsBetween(): void
    {
        $a = A::create([1, 2]);

        static::assertTrue($a->sizeIsBetween(1, 3));
        static::assertFalse($a->sizeIsBetween(3, 4));
        static::assertFalse($a->sizeIsBetween(0, 0));
        static::assertTrue($a->sizeIsBetween(3, 1));
    }

    public function testSimpleEach(): void
    {
        $closure = static function ($value) {
            return ':' . $value . ':';
        };

        $result = A::create(['foo', 'bar' => 'bis'])->each($closure);
        static::assertSame([':foo:', 'bar' => ':bis:'], $result->getArray());
    }

    public function testSimpleRandom(): void
    {
        $testArray = [-8 => -9, 1, 2 => false];
        $arrayy = A::create($testArray);
        $result = $arrayy->randomMutable(3);
        static::assertSame($arrayy, $result);
        static::assertSame($arrayy, $result);
        static::assertCount(3, $result);

        $testArray = [-8 => -9, 1, 2 => false];
        $arrayy = A::create($testArray);
        $result = $arrayy->randomMutable();
        static::assertSame($arrayy, $result);
        static::assertSame($arrayy, $result);
        static::assertCount(1, $result);

        $testArray = [-8 => -9, 1, 2 => false];
        $arrayy = A::create($testArray);
        $result = $arrayy->randomImmutable(3);
        static::assertNotSame($arrayy->getArray(), $result->getArray());
        static::assertSame($arrayy->sort()->getArray(), $result->sort()->getArray());
        static::assertCount(3, $result);

        $testArray = [-8 => -9, 1, 2 => false];
        $arrayy = A::create($testArray);
        $result = $arrayy->randomImmutable(3);
        static::assertNotSame($arrayy, $result);
        static::assertSame($arrayy->sort()->getArray(), $result->sort()->getArray());
        static::assertCount(3, $result);
    }

    public function testSimpleRandomWeighted(): void
    {
        $testArray = ['foo', 'bar'];
        $result = A::create($testArray)->randomWeighted(['bar' => 2]);
        static::assertCount(1, $result);

        $testArray = ['foo', 'bar', 'foobar'];
        $result = A::create($testArray)->randomWeighted(['foobar' => 3], 2);
        static::assertCount(2, $result);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testSlice(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->slice(1, 1);
        $resultArray = \array_slice($array, 1, 1);

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArray);
    }

    public function testSort(): void
    {
        $testArray = [5, 3, 1, 2, 4];
        $under = A::create($testArray)->sorter(null, 'desc');
        static::assertSame([5, 4, 3, 2, 1], $under->getArray());

        // ---

        $testArray = [5, 3, 1, 2, 4];
        $under = A::create($testArray)->sorter(null, 'asc');
        static::assertSame([1, 2, 3, 4, 5], $under->getArray());

        // ---

        $testArray = ['foo' => 5, 'bar' => 3, 'lll' => 1, 2, 4];
        $under = A::create($testArray)->sorter('lll', 'desc');
        static::assertSame(['lll' => 1, 0 => 2, 'bar' => 3, 1 => 4, 'foo' => 5], $under->getArray());

        // ---

        $testArray = ['foo' => 5, 'bar' => 3, 'lll' => 1, 2, 4];
        $under = A::create($testArray)->sorter(3, 'desc');
        static::assertSame(['bar' => 3, 'lll' => 1, 0 => 2, 1 => 4, 'foo' => 5], $under->getArray());

        // ---

        $testArray = ['foo' => 5, 'bar' => 3, 'lll' => 1, 2, 4];
        $under = A::create($testArray)->sorter(3, 'asc');
        static::assertSame(['lll' => 1, 0 => 2, 1 => 4, 'foo' => 5, 'bar' => 3], $under->getArray());

        // ---

        $testArray = \range(1, 5);
        $under = A::create($testArray)->sorter(
            static function ($value) {
                if ($value % 2 === 0) {
                    return -1;
                }

                return 1;
            }
        );
        static::assertSame([2, 4, 1, 3, 5], $under->getArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testSortAscWithPreserveKeys(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->sort(\SORT_ASC, \SORT_REGULAR, true);
        $resultArray = $array;
        \asort($resultArray, \SORT_REGULAR);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);

        // ---

        $arrayy = new A($array);
        $resultArrayy = $arrayy->sort(\SORT_ASC, \SORT_REGULAR, true);
        $arrayV2 = new A($array);
        $resultArrayV2 = $arrayV2->asort();

        self::assertMutable($arrayy, $resultArrayy, $resultArrayV2->getArray());

        // ---

        $arrayy = new A($array);
        $resultArrayy = $arrayy->sortImmutable(\SORT_ASC, \SORT_REGULAR, true);
        $arrayV2 = new A($array);
        $resultArrayV2 = $arrayV2->asortImmutable();

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArrayV2->getArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testSortAscWithoutPreserveKeys(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->sort(\SORT_ASC, \SORT_REGULAR, false);
        $resultArray = $array;
        \sort($resultArray, \SORT_REGULAR);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);

        // ---

        $arrayy = new A($array);
        $resultArrayy = $arrayy->sort();
        $resultArray = $array;
        \sort($resultArray, \SORT_REGULAR);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testSortDescWithPreserveKeys(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->sort(\SORT_DESC, \SORT_REGULAR, true);
        $resultArray = $array;
        \arsort($resultArray, \SORT_REGULAR);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);

        // ---

        $arrayy = new A($array);
        $resultArrayy = $arrayy->sort(\SORT_DESC, \SORT_REGULAR, true);
        $arrayV2 = new A($array);
        $resultArrayV2 = $arrayV2->arsort();

        self::assertMutable($arrayy, $resultArrayy, $resultArrayV2->getArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testSortImmutableDescWithPreserveKeys(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->sortImmutable(\SORT_DESC, \SORT_REGULAR, true);
        $resultArray = $array;
        \arsort($resultArray, \SORT_REGULAR);

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArray);

        // ---

        $arrayy = new A($array);
        $resultArrayy = $arrayy->sortImmutable(\SORT_DESC, \SORT_REGULAR, true);
        $arrayV2 = new A($array);
        $resultArrayV2 = $arrayV2->arsortImmutable();

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArrayV2->getArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testSortDescWithoutPreserveKeys(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->sort(\SORT_DESC, \SORT_REGULAR, false);
        $resultArray = $array;
        \rsort($resultArray, \SORT_REGULAR);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);

        // ---

        $arrayy = new A($array);
        $resultArrayy = $arrayy->sort(\SORT_DESC, \SORT_REGULAR, false);
        $arrayV2 = new A($array);
        $resultArrayV2 = $arrayV2->rsort();

        self::assertMutable($arrayy, $resultArrayy, $resultArrayV2->getArray());

        // ---

        $arrayy = new A($array);
        $resultArrayy = $arrayy->sortImmutable(\SORT_DESC, \SORT_REGULAR, false);
        $arrayV2 = new A($array);
        $resultArrayV2 = $arrayV2->rsortImmutable();

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArrayV2->getArray());
    }

    /**
     * @dataProvider sortKeysProvider()
     *
     * @param array  $array
     * @param array  $result
     * @param string $direction
     */
    public function testSortKeys($array, $result, $direction = 'ASC'): void
    {
        $arrayy = A::create($array)->sortKeys($direction);

        static::assertSame($result, $arrayy->getArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testSortKeysAsc(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->sortKeys(\SORT_ASC, \SORT_REGULAR);
        $resultArray = $array;
        \ksort($resultArray, \SORT_REGULAR);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);

        // ---

        $arrayy = new A($array);
        $resultArrayy = $arrayy->sortKeys(\SORT_ASC, \SORT_REGULAR);
        $arrayV2 = new A($array);
        $resultArrayV2 = $arrayV2->ksort();

        self::assertMutable($arrayy, $resultArrayy, $resultArrayV2->getArray());

        // ---

        $arrayy = new A($array);
        $resultArrayy = $arrayy->sortKeysImmutable(\SORT_ASC, \SORT_REGULAR);
        $arrayV2 = new A($array);
        $resultArrayV2 = $arrayV2->ksortImmutable();

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArrayV2->getArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testNatcasesort(array $array): void
    {
        \natcasesort($array);
        $arrayy = new A($array);
        $arrayyResult = $arrayy->natcasesort();
        $arrayResult = $arrayyResult->getArray();

        static::assertSame($array, $arrayResult);
        self::assertMutable($arrayy, $arrayyResult, $arrayResult);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testNatsortImmutable(array $array): void
    {
        \natsort($array);
        $arrayy = new A($array);
        $arrayyResult = $arrayy->natsortImmutable();
        $arrayResult = $arrayyResult->getArray();

        static::assertSame($array, $arrayResult);
        self::assertImmutable($arrayy, $arrayyResult, $array, $arrayResult);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testNatsort(array $array): void
    {
        \natsort($array);
        $arrayy = new A($array);
        $arrayyResult = $arrayy->natsort();
        $arrayResult = $arrayyResult->getArray();

        static::assertSame($array, $arrayResult);
        self::assertMutable($arrayy, $arrayyResult, $arrayResult);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testNatcasesortImmutable(array $array): void
    {
        \natcasesort($array);
        $arrayy = new A($array);
        $arrayyResult = $arrayy->natcasesortImmutable();
        $arrayResult = $arrayyResult->getArray();

        static::assertSame($array, $arrayResult);
        self::assertImmutable($arrayy, $arrayyResult, $array, $arrayResult);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testUasort(array $array): void
    {
        $function = static function ($a, $b) {
            if ($a == $b) {
                return 0;
            }

            return ($a < $b) ? -1 : 1;
        };
        \uasort($array, $function);
        $arrayy = new A($array);
        $arrayyResult = $arrayy->uasort($function);
        $arrayResult = $arrayyResult->getArray();

        static::assertSame($array, $arrayResult);
        self::assertMutable($arrayy, $arrayyResult, $arrayResult);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testUasortImmutable(array $array): void
    {
        $function = static function ($a, $b) {
            if ($a == $b) {
                return 0;
            }

            return ($a < $b) ? -1 : 1;
        };
        \uasort($array, $function);
        $arrayy = new A($array);
        $arrayyResult = $arrayy->uasortImmutable($function);
        $arrayResult = $arrayyResult->getArray();

        static::assertSame($array, $arrayResult);
        self::assertImmutable($arrayy, $arrayyResult, $array, $arrayResult);
    }

    public function testUasortRejectsInvalidCallbackWithHistoricalException(): void
    {
        $arrayy = new A([3, 1, 2]);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Passed function must be callable');

        $arrayy->uasort('not_a_callable');
    }

    public function testUasortImmutableRejectsInvalidCallbackWithHistoricalException(): void
    {
        $arrayy = new A([3, 1, 2]);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Passed function must be callable');

        $arrayy->uasortImmutable('not_a_callable');
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testSortKeysDesc(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = $arrayy->sortKeys(\SORT_DESC, \SORT_REGULAR);
        $resultArray = $array;
        \krsort($resultArray, \SORT_REGULAR);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);

        // ---

        $arrayy = new A($array);
        $resultArrayy = $arrayy->sortKeys(\SORT_DESC, \SORT_REGULAR);
        $arrayV2 = new A($array);
        $resultArrayV2 = $arrayV2->krsort();

        self::assertMutable($arrayy, $resultArrayy, $resultArrayV2->getArray());

        // ---

        $arrayy = new A($array);
        $resultArrayy = $arrayy->sortKeysImmutable(\SORT_DESC, \SORT_REGULAR);
        $arrayV2 = new A($array);
        $resultArrayV2 = $arrayV2->krsortImmutable();

        self::assertImmutable($arrayy, $resultArrayy, $array, $resultArrayV2->getArray());
    }

    public function testSortV2(): void
    {
        $array = [
            1   => 'hcd',
            3   => 'bce',
            2   => 'bcd',
            100 => 'abc',
            99  => 'aaa',
        ];

        $arrayy = A::create($array)->sort(\SORT_ASC, \SORT_REGULAR, false);
        $result = $arrayy->getArray();

        $expected = [
            0 => 'aaa',
            1 => 'abc',
            2 => 'bcd',
            3 => 'bce',
            4 => 'hcd',
        ];

        static::assertSame($expected, $result);
    }

    /**
     * @dataProvider lazyArrayyProvider
     */
    public function testNth(\Closure $create): void
    {
        $array = ['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5];

        static::assertSame($array, $create($array)->nth(1)->toArray());
        static::assertSame(['a' => 1, 'c' => 3, 'e' => 5], $create($array)->nth(2)->toArray());
        static::assertSame(['b' => 2, 'd' => 4], $create($array)->nth(2, 1)->toArray());
        static::assertSame(['a' => 1], $create($array)->nth(9)->toArray());
        static::assertSame([], $create([])->nth(2)->toArray());
    }

    /**
     * @return array<string, array{0: \Closure(A<int, int, array<int, int>>): mixed, 1: string}>
     */
    public function sizeBelowOneProvider(): array
    {
        return [
            'nth(0)'          => [static fn (A $arrayy): A => $arrayy->nth(0), '$step'],
            'nth(-2)'         => [static fn (A $arrayy): A => $arrayy->nth(-2), '$step'],
            'split(0)'        => [static fn (A $arrayy): A => $arrayy->split(0), '$numberOfPieces'],
            'split(-2)'       => [static fn (A $arrayy): A => $arrayy->split(-2), '$numberOfPieces'],
            'split(0, true)'  => [static fn (A $arrayy): A => $arrayy->split(0, true), '$numberOfPieces'],
            'split(-2, true)' => [static fn (A $arrayy): A => $arrayy->split(-2, true), '$numberOfPieces'],
            'chunk(0)'        => [static fn (A $arrayy): A => $arrayy->chunk(0), '$size'],
            'chunk(-1)'       => [static fn (A $arrayy): A => $arrayy->chunk(-1), '$size'],
            'chunk(0, true)'  => [static fn (A $arrayy): A => $arrayy->chunk(0, true), '$size'],
        ];
    }

    /**
     * The call itself fails, not a later read of the lazy result.
     *
     * @dataProvider sizeBelowOneProvider
     */
    public function testSizeBelowOne(\Closure $call, string $parameter): void
    {
        foreach ([[1, 2, 3], []] as $array) {
            try {
                $call(A::create($array));
                static::fail('An InvalidArgumentException was expected.');
            } catch (\InvalidArgumentException $exception) {
                static::assertSame('The ' . $parameter . ' parameter can only contain positive values.', $exception->getMessage());
            }
        }
    }

    /**
     * The number is the number of pieces, as up to version 7.8.0. From 7.8.1 to 7.12.0 it was the size of a piece.
     *
     * @return array<string, array{0: array<array-key, int>, 1: int, 2: array<int, array<array-key, int>>, 3?: array<int, array<array-key, int>>}>
     */
    public function numberOfPiecesProvider(): array
    {
        return [
            // array, number of pieces, pieces without keys, pieces with keys (if they differ)
            '5 in 2: the first piece is bigger'  => [[1, 2, 3, 4, 5], 2, [[1, 2, 3], [4, 5]], [[0 => 1, 1 => 2, 2 => 3], [3 => 4, 4 => 5]]],
            '5 in 3'                             => [[1, 2, 3, 4, 5], 3, [[1, 2], [3, 4], [5]], [[0 => 1, 1 => 2], [2 => 3, 3 => 4], [4 => 5]]],
            '5 in 4: only 3 pieces'              => [[1, 2, 3, 4, 5], 4, [[1, 2], [3, 4], [5]], [[0 => 1, 1 => 2], [2 => 3, 3 => 4], [4 => 5]]],
            '6 in 2'                             => [[1, 2, 3, 4, 5, 6], 2, [[1, 2, 3], [4, 5, 6]], [[0 => 1, 1 => 2, 2 => 3], [3 => 4, 4 => 5, 5 => 6]]],
            '10 in 4: the last piece is smaller' => [\range(1, 10), 4, [[1, 2, 3], [4, 5, 6], [7, 8, 9], [10]], [[0 => 1, 1 => 2, 2 => 3], [3 => 4, 4 => 5, 5 => 6], [6 => 7, 7 => 8, 8 => 9], [9 => 10]]],
            '3 in 1: everything in one piece'    => [[1, 2, 3], 1, [[1, 2, 3]]],
            '3 in 3'                             => [[1, 2, 3], 3, [[1], [2], [3]], [[0 => 1], [1 => 2], [2 => 3]]],
            '3 in 5: only 3 pieces'              => [[1, 2, 3], 5, [[1], [2], [3]], [[0 => 1], [1 => 2], [2 => 3]]],
            'string keys'                        => [['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5], 2, [[1, 2, 3], [4, 5]], [['a' => 1, 'b' => 2, 'c' => 3], ['d' => 4, 'e' => 5]]],
            'integer keys with gaps'             => [[7 => 1, 3 => 2, 9 => 3], 2, [[1, 2], [3]], [[7 => 1, 3 => 2], [9 => 3]]],
            'empty in 1'                         => [[], 1, []],
            'empty in 2'                         => [[], 2, []],
        ];
    }

    /**
     * @param array<array-key, int>                  $array
     * @param array<int, array<array-key, int>>      $pieces
     * @param array<int, array<array-key, int>>|null $piecesWithKeys
     *
     * @dataProvider numberOfPiecesProvider
     */
    public function testSplitGivesTheNumberOfPieces(array $array, int $numberOfPieces, array $pieces, ?array $piecesWithKeys = null): void
    {
        $lazy = A::createFromGeneratorFunction(static function () use ($array): \Generator {
            yield from $array;
        });

        foreach (['array' => A::create($array), 'lazy data' => $lazy] as $name => $arrayy) {
            static::assertSame($pieces, $arrayy->split($numberOfPieces)->toArray(), $name);
            static::assertSame($piecesWithKeys ?? $pieces, $arrayy->split($numberOfPieces, true)->toArray(), $name . ', keys kept');
            static::assertSame($array, $arrayy->toArray(), $name . ' is not changed');
        }
    }

    public function testSplitWithoutArgumentsGivesTwoPieces(): void
    {
        static::assertSame([[1, 2, 3], [4, 5, 6]], A::create([1, 2, 3, 4, 5, 6])->split()->toArray());
    }

    public function testSplitKeepsValuesWithTheSameKeyOfAGenerator(): void
    {
        $arrayy = A::createFromGeneratorFunction(static function (): \Generator {
            yield 'x' => 1;
            yield 'x' => 2;
            yield 'x' => 3;
        });

        static::assertSame([[1, 2], [3]], $arrayy->split(2)->toArray());
    }

    public function testSplitKeepsTheClass(): void
    {
        $pieces = (new \Arrayy\Type\StringCollection(['a', 'b', 'c']))->split(2);

        static::assertInstanceOf(\Arrayy\Type\StringCollection::class, $pieces);
        static::assertSame([['a', 'b'], ['c']], $pieces->toArray());
    }

    public function testSplit(): void
    {
        self::assertArrayy(A::create()->split());

        static::assertSame(
            A::create([['a', 'b'], ['c', 'd']])->getArray(),
            A::create(['a', 'b', 'c', 'd'])->split()->getArray()
        );

        static::assertSame(
            A::create([['a' => 1, 'b' => 2], ['c' => 3, 'd' => 4]])->getArray(),
            A::create(['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4])->split(2, true)->getArray()
        );

        static::assertSame(
            A::create([[1, 2], [3]])->getArray(),
            A::create(['a' => 1, 'b' => 2, 'c' => 3])->split(2, false)->getArray()
        );

        static::assertSame(
            A::create([['a' => 1, 'b' => 2], ['c' => 3]])->getArray(),
            A::create(['a' => 1, 'b' => 2, 'c' => 3])->split(2, true)->getArray()
        );

        static::assertSame(
            A::create(
                [
                    0 => [
                        0 => 1,
                        1 => 2,
                    ],
                    1 => [
                        0 => 3,
                    ],
                ]
            )->getArray(),
            A::create(
                [
                    'a' => 1,
                    'b' => 2,
                    'c' => 3,
                ]
            )->split(2, false)->getArray()
        );
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testStaticCreate(array $array): void
    {
        $arrayy = new A($array);
        $resultArrayy = A::create($array);

        self::assertImmutable($arrayy, $resultArrayy, $array, $array);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testStaticCreateFromGeneratorImmutableFromArray(array $array): void
    {
        $arrayy = A::create($array);
        $generator = $arrayy->getGenerator();
        $resultArrayy = A::createFromGeneratorImmutable($generator);

        self::assertImmutable($arrayy, $resultArrayy, $array, $array);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     * @param int   $count
     */
    public function testStaticCreateFromGeneratorFunctionFromArray(array $array, int $count): void
    {
        $arrayy = A::create($array);
        $resultArrayy = A::createFromGeneratorFunction(
            static function () use ($arrayy) {
                yield from $arrayy->getArray();
            }
        );

        static::assertSame($count, $resultArrayy->count());

        self::assertImmutable($arrayy, $resultArrayy, $array, $array);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testStaticCreateFromJson(array $array): void
    {
        $json = (string) \json_encode($array);

        $arrayy = A::create($array);
        $resultArrayy = A::createFromJson($json);

        self::assertImmutable($arrayy, $resultArrayy, $array, $array);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testStaticCreateFromObject(array $array): void
    {
        $arrayy = A::create($array);
        $resultArrayy = A::createFromObject($arrayy);

        self::assertImmutable($arrayy, $resultArrayy, $array, $array);
    }

    public function testCustomMerge(): void
    {
        $arr = [
            0 => ['title' => 'A', 'quantity' => 2],
            1 => ['title' => 'B', 'quantity' => 3],
            2 => ['title' => 'A', 'quantity' => 4],
        ];

        $resultArrayy = A::create();
        $callable = static function ($value, $key) use (&$resultArrayy) {
            if (!isset($resultArrayy[$value['title']])) {
                $resultArrayy[$value['title']] = $value;
            } else {
                $resultArrayy[$value['title']]['quantity'] += $value['quantity'];
            }
        };
        (new Arrayy($arr))->at($callable);

        static::assertSame(
            [
                0 => ['title' => 'A', 'quantity' => 6],
                1 => ['title' => 'B', 'quantity' => 3],
            ],
            \array_values($resultArrayy->getArray())
        );
    }

    public function testCreateFromObjectAndDot(): void
    {
        $s = new \stdClass();
        $s->foo = 'bar';

        $a = new \stdClass();
        $a->number = 22;
        $a->protocol = 'tcp';
        $a->service = $s;

        $b = new \stdClass();
        $b->number = 8080;
        $b->protocol = 'udp';
        $b->service = $s;

        $arrayy = new A();
        $arrayy->add($a);
        $arrayy->add($b);
        $arrayy->add($a);

        $services = $arrayy->get('*.service');

        $expected = [
            $s,
            $s,
            $s,
        ];

        static::assertSame($expected, $services->getArray());
    }

    /**
     * @return array<string, array{0: array<mixed>, 1: string, 2: mixed}>
     */
    public static function pathWithAStarProvider(): array
    {
        $object = static function (array $properties): \stdClass {
            return (object) $properties;
        };
        $names = [['user' => ['name' => 'Lars']], ['user' => ['name' => 'Sven']]];

        return [
            'arrays, one part'             => [[['p' => 1], ['p' => 2]], '*.p', [1, 2]],
            'arrays, two parts'            => [$names, '*.user.name', ['Lars', 'Sven']],
            'arrays, three parts'          => [[['p' => ['q' => ['r' => 1]]]], '*.p.q.r', [1]],
            'arrays, own keys'             => [['x' => ['p' => ['q' => 1]], 'y' => ['p' => ['q' => 2]]], '*.p.q', [1, 2]],
            'arrays, int key'              => [[['a', ['b', 'c']], ['d', ['e', 'f']]], '*.1.0', ['b', 'e']],
            'arrays, some without it'      => [[['p' => ['q' => 1]], ['p' => 2], 3, [], ['p' => ['q' => 4]]], '*.p.q', [1, 4]],
            'arrays, falsy values'         => [[['p' => ['q' => 0]], ['p' => ['q' => false]], ['p' => ['q' => '']]], '*.p.q', [0, false, '']],
            'arrays, null'                 => [[['p' => ['q' => null]], ['p' => ['q' => 1]]], '*.p.q', [1]],
            'arrays, array as value'       => [[['p' => ['q' => [1, 2]]]], '*.p.q', [[1, 2]]],
            'arrays, nothing'              => [$names, '*.user.age', 'fallback'],
            'arrays, only the first part'  => [$names, '*.user.name.x', 'fallback'],
            'Arrayy objects'               => [[new A(['p' => ['q' => 1]]), new A(['p' => ['q' => 2]])], '*.p.q', [1, 2]],
            'Arrayy objects, some without' => [[new A(['p' => ['q' => 1]]), new A(['p' => 2])], '*.p.q', [1, null]],
            'Arrayy object in an array'    => [[['p' => new A(['q' => 1])]], '*.p.q', [1]],
            'ArrayObject'                  => [[new \ArrayObject(['p' => ['q' => 1]])], '*.p.q', [1]],
            'objects'                      => [[$object(['p' => $object(['q' => 1])]), $object(['p' => ['q' => 2]])], '*.p.q', [1, 2]],
            'mixed'                        => [[$object(['p' => ['q' => 1]]), ['p' => ['q' => 2]], new A(['p' => ['q' => 3]])], '*.p.q', [1, 2, 3]],
            'only a star'                  => [$names, '*', 'fallback'],
            'star as last part'            => [$names, '*.*', 'fallback'],
        ];
    }

    /**
     * @dataProvider pathWithAStarProvider
     *
     * @param array<mixed> $array
     * @param string       $path
     * @param mixed        $expected
     */
    public function testGetWithAStar(array $array, string $path, $expected): void
    {
        $arrayy = new A($array);
        $before = $arrayy->getArray();

        $result = $arrayy->get($path, 'fallback');
        static::assertSame($expected, $result instanceof A ? $result->getArray() : $result);
        static::assertSame($expected !== 'fallback', $arrayy->has($path));
        static::assertSame($before, $arrayy->getArray());

        // The same with another separator, and with a given array.
        $result = (new A($array))->changeSeparator('/')->get(\str_replace('.', '/', $path), 'fallback');
        static::assertSame($expected, $result instanceof A ? $result->getArray() : $result);

        $result = (new A([['p' => ['q' => 'other']]]))->get($path, 'fallback', $array);
        static::assertSame($expected, $result instanceof A ? $result->getArray() : $result);
    }

    public function testGetWithAStarAndAKeyWithADot(): void
    {
        $arrayy = new A([['p.q' => 1, 'p' => ['q' => 2]], ['p' => ['q' => 3]]]);

        static::assertSame([1, 3], $arrayy->get('*.p.q')->getArray());
    }

    public function testGetWithMoreThanOneStar(): void
    {
        $expected = [[1, 2], [3]];
        $arrays = [[['p' => ['q' => 1]], ['p' => ['q' => 2]]], [['p' => ['q' => 3]]], [['x' => 4]], 5];

        static::assertSame($expected, (new A($arrays))->get('*.*.p.q')->toArray(true));
        static::assertSame($expected, (new A([new A($arrays[0]), new A($arrays[1])]))->get('*.*.p.q')->toArray(true));
        static::assertNull((new A($arrays))->get('*.*.nope'));
    }

    public function testGetWithAStarAndNestedSeparators(): void
    {
        $create = static function (string $separator, array $array): A {
            return (new A($array))->changeSeparator($separator);
        };
        $slash = $create('/', ['p' => ['q' => 1]]);
        $dot = $create('.', ['p' => ['q' => 2]]);

        static::assertSame([1, 2], $create('/', [$slash, $dot])->get('*/p/q')->getArray());
        static::assertSame([1, 2], $create('.', [$slash, $dot])->get('*.p.q')->getArray());

        // A key that is the same as the path comes first.
        $slash->set('p.q', 3);
        static::assertSame(['p' => ['q' => 1], 'p.q' => 3], $slash->getArray());
        static::assertSame([3, 2], $create('.', [$slash, $dot])->get('*.p.q')->getArray());
        static::assertSame([1, 2], $create('/', [$slash, $dot])->get('*/p/q')->getArray());
    }

    public function testGetWithAStarAndPropertiesThatAreNotPublic(): void
    {
        $object = new class() {
            /** @var int */
            public $open = 1;

            /** @var int */
            private $hidden = 2;

            public function getHidden(): int
            {
                return $this->hidden;
            }
        };

        static::assertSame([1], (new A([$object]))->get('*.open')->getArray());
        static::assertSame('fallback', (new A([$object]))->get('*.hidden', 'fallback'));
        static::assertSame(2, $object->getHidden());
    }

    public function testInternalPropertiesAreNoData(): void
    {
        $nested = new class(['kept' => 7]) extends A {
            /** @var int */
            public $open = 5;

            /** @var int */
            protected $hidden = 6;
        };

        foreach (['array', 'properties', 'pathSeparator', 'iteratorClass', 'hidden', 'nope'] as $key) {
            $arrayy = new A(['p' => $nested, 'q' => new A(['kept' => 7])]);

            foreach (['p.' . $key, 'q.' . $key] as $path) {
                static::assertSame('fallback', $arrayy->get($path, 'fallback'), $path);
                static::assertFalse($arrayy->has($path), $path);
                static::assertFalse(isset($arrayy[$path]), $path);
            }

            static::assertSame('fallback', (new A([['p' => $nested]]))->get('*.p.' . $key, 'fallback'), $key);
        }

        static::assertSame(5, $arrayy->get('p.open'));
        static::assertSame(7, $arrayy->get('p.kept'));
        static::assertSame('data', (new A(['p' => new A(['array' => 'data'])]))->get('p.array'));
    }

    public function testGetWithAStarInATypedCollection(): void
    {
        $create = static function (string $name): \stdClass {
            return (object) ['name' => $name, 'address' => (object) ['city' => 'city of ' . $name]];
        };
        $collection = \Arrayy\Collection\Collection::construct(\stdClass::class, [$create('a'), $create('b')]);

        static::assertSame(['a', 'b'], $collection->get('*.name')->getArray());
        static::assertSame(['city of a', 'city of b'], $collection->get('*.address.city')->getArray());
        static::assertTrue($collection->has('*.address.city'));
        static::assertFalse($collection->has('*.address.street'));

        $strings = (new \Arrayy\Type\StringCollection())->get('*.x', null, [['x' => 1]]);
        static::assertSame([1], $strings->getArray());

        // The type still counts for values that are added later.
        $this->expectException(\TypeError::class);
        $strings->add(2);
    }

    public function testStaticCreateFromObjectVars(): void
    {
        $a = new \stdClass();
        $a->x = 42;
        $a->y = ['lall', 'foo'];
        $a->z = 'bar';

        $resultArrayy = A::createFromObjectVars($a);

        static::assertSame((array) $a, $resultArrayy->getArray());

        // ---

        $object = new \stdClass();
        $object->x = 42;
        $arrayy = A::createFromObjectVars($object);
        static::assertSame(['x' => 42], $arrayy->getArray());
    }

    /**
     * @dataProvider stringWithSeparatorProvider
     *
     * @param string                $string
     * @param non-empty-string|null $separator
     */
    public function testStaticCreateFromString($string, $separator): void
    {
        if ($separator !== null) {
            $array = \explode($separator, $string);
        } else {
            $array = [$string];
        }
        \assert(\is_array($array));

        $arrayy = A::create($array);
        $resultArrayy = A::createFromString($string, $separator);

        self::assertImmutable($arrayy, $resultArrayy, $array, $array);
    }

    public function testStripEmpty(): void
    {
        $arrayy = new A(['id' => 999, 'name' => 'flux', 'group' => null, 'value' => 6868, 'when' => '2015-01-01']);
        $arrayyResult = new A(['id' => 999, 'name' => 'flux', 'value' => 6868, 'when' => '2015-01-01']);

        static::assertSame($arrayyResult->toString(), $arrayy->stripEmpty()->toString());
    }

    public function testStripEmptyWithNestedArraysAndObjects(): void
    {
        $keep = [
            'filled array'           => ['a' => ''],
            'filled Arrayy'          => new A([0]),
            'object without text'    => new \stdClass(),
            'countable without text' => new \ArrayObject(),
            'object with text'       => new \Exception('x'),
            'text'                   => 'x',
            'number'                 => 5,
            'true'                   => true,
        ];
        $textIsEmpty = new class() {
            public function __toString(): string
            {
                return '';
            }
        };
        $remove = [
            'empty array'            => [],
            'empty Arrayy'           => new A([]),
            'object with empty text' => $textIsEmpty,
            'empty text'             => '',
            'space'                  => ' ',
            'zero as text'           => '0',
            'zero'                   => 0,
            'false'                  => false,
            'null'                   => null,
        ];

        // PHPUnit turns a warning such as "Array to string conversion" into a failure.
        static::assertSame($keep, (new A($remove + $keep))->stripEmpty()->getArray());

        // The check does not move the position of a nested object with lazy data.
        $lazy = A::createFromGeneratorFunction(static function () {
            yield 'x' => 1;
            yield 'y' => 2;
        });
        static::assertSame(['a' => $lazy], (new A(['a' => $lazy, 'b' => '']))->stripEmpty()->getArray());
        static::assertSame('x', $lazy->key());
        static::assertSame(1, $lazy->current());
    }

    public function testSwap(): void
    {
        $arrayy = new A(['id' => 999, 'name' => 'flux', 'group' => null, 'value' => 6868, 'when' => '2015-01-01']);
        $arrayyResult = new A(
            [
                'id'    => 999,
                'name'  => 'flux',
                'group' => null,
                'value' => '2015-01-01',
                'when'  => 6868,
            ]
        );

        static::assertSame($arrayyResult->toString(), $arrayy->swap('value', 'when')->toString());
    }

    /**
     * @dataProvider lazyArrayyProvider
     */
    public function testSwapWithMissingKey(\Closure $create): void
    {
        $array = ['a' => 1, 'b' => null, 'c' => ['id' => 2]];

        foreach ([['a', 'x'], ['x', 'a'], ['x', 'y'], ['x', 'x'], ['c', 7]] as [$swapA, $swapB]) {
            $arrayy = $create($array);
            static::assertSame($array, $arrayy->swap($swapA, $swapB)->toArray(), $swapA . ' <-> ' . $swapB);
            static::assertSame($array, $arrayy->toArray());
        }

        // a key with the value null exists
        static::assertSame(['a' => null, 'b' => 1, 'c' => ['id' => 2]], $create($array)->swap('a', 'b')->toArray());
    }

    /**
     * @dataProvider diffReverseProvider()
     *
     * @param array $array
     * @param array $arrayNew
     * @param array $result
     */
    public function testTestdiffReverse($array, $arrayNew, $result): void
    {
        $arrayy = A::create($array)->diffReverse($arrayNew);

        static::assertSame($result, $arrayy->getArray(), 'tested:' . \print_r($array, true));
    }

    /**
     * @dataProvider isMultiArrayProvider()
     *
     * @param array $array
     * @param bool  $result
     */
    public function testTestisMultiArray($array, $result): void
    {
        $resultTmp = A::create($array)->isMultiArray();

        static::assertSame($result, $resultTmp);
    }

    /**
     * @dataProvider toStringProvider()
     *
     * @param string $expected
     * @param array  $array
     */
    public function testToString($expected, $array): void
    {
        static::assertSame($expected, (string) new A($array));
    }

    /**
     * @dataProvider uniqueProvider()
     *
     * @param array $array
     * @param array $result
     */
    public function testUnique($array, $result): void
    {
        $arrayy = A::create($array)->unique();
        static::assertSame($result, $arrayy->getArray());

        $arrayy = A::create($array)->uniqueNewIndex();
        static::assertSame($result, $arrayy->getArray());
    }

    /**
     * @dataProvider uniqueProviderKeepIndex()
     *
     * @param array $array
     * @param array $result
     */
    public function testUniqueKeepIndex($array, $result): void
    {
        $arrayy = A::create($array)->uniqueKeepIndex();
        static::assertSame($result, $arrayy->getArray());
    }

    public function testUnset(): void
    {
        $arrayy = new A(['foo bar', 'öäü']);
        unset($arrayy[1]);
        self::assertArrayy($arrayy);
        static::assertSame('foo bar', $arrayy[0]);
        static::assertNull($arrayy[1]);
    }

    public function testUnsetSimple(): void
    {
        $arrayy = new A([1 => 1, 2 => 2, 3 => 3]);
        unset($arrayy[2]);
        static::assertSame([1 => 1, 3 => 3], $arrayy->getArray());

        // ---

        $arrayy = new A(['Lars' => ['lastname' => 'Moelleken', 'status' => 'foo']]);
        unset($arrayy['Lars.status']);
        static::assertSame(['Lars' => ['lastname' => 'Moelleken']], $arrayy->getArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testUnshift(array $array): void
    {
        $newElement1 = 5;
        $newElement2 = 10;

        $arrayy = new A($array);
        $resultArrayy = $arrayy->unshift($newElement1, $newElement2);
        $resultArray = $array;
        \array_unshift($resultArray, $newElement1, $newElement2);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);
    }

    public function testValues(): void
    {
        $arrayyTmp = A::create([1 => 'foo', 2 => 'foo2', 3 => 'bar']);
        $values = $arrayyTmp->values();

        $matcher = [0 => 'foo', 1 => 'foo2', 2 => 'bar'];
        static::assertSame($matcher, $values->getArray());
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testWalk(array $array): void
    {
        $callable = static function (&$value, $key) {
            $value = $key;
        };

        $arrayy = new A($array);
        $resultArrayy = $arrayy->walk($callable);
        $resultArray = $array;
        \array_walk($resultArray, $callable);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);
    }

    /**
     * @dataProvider simpleArrayProvider
     *
     * @param array $array
     */
    public function testWalkRecursively(array $array): void
    {
        $callable = static function (&$value, $key) {
            $value = $key;
        };

        $arrayy = new A($array);
        $resultArrayy = $arrayy->walk($callable, true);
        $resultArray = $array;
        \array_walk_recursive($resultArray, $callable);

        self::assertMutable($arrayy, $resultArrayy, $resultArray);
    }

    public function testWalkSimple(): void
    {
        $callable = static function (&$value, $key) {
            $value = $key;
        };

        $array = [1, 2, [3, 4, [5, 6]]];
        $arrayy = new A($array);
        $resultArrayy = $arrayy->walk($callable);

        $expected = [0, 1, 2];
        static::assertSame($expected, $resultArrayy->getArray());
    }

    public function testWalkSimpleRecursively(): void
    {
        $callable = static function (&$value, $key) {
            $value = $key;
        };

        $array = [1, 2, [3, 4, [5, 6]]];
        $arrayy = new A($array);
        $resultArrayy = $arrayy->walk($callable, true);

        $expected = [0, 1, [0, 1, [0, 1]]];
        static::assertSame($expected, $resultArrayy->getArray());
    }

    /**
     * @return array<string, array{0: string, 1: mixed, 2: int[]}>
     */
    public function whereProvider(): array
    {
        return [
            'public property'                => ['name', 'Lars', [0]],
            'public method'                  => ['getCity', 'Berlin', [1]],
            'private property is not usable' => ['secret', 'x', []],
            'protected method is not usable' => ['getSecret', 'x', []],
        ];
    }

    /**
     * @dataProvider whereProvider()
     *
     * @param string $keyOrPropertyOrMethod
     * @param mixed  $value
     * @param int[]  $expectedKeys
     */
    public function testWhere(string $keyOrPropertyOrMethod, $value, array $expectedKeys): void
    {
        $objects = [
            new class('Lars', 'Düsseldorf') {
                /**
                 * @var string
                 */
                public $name;

                /**
                 * @var string
                 */
                private $city;

                /**
                 * @var string
                 */
                private $secret = 'x';

                public function __construct(string $name, string $city)
                {
                    $this->name = $name;
                    $this->city = $city;
                }

                public function getCity(): string
                {
                    return $this->city;
                }

                protected function getSecret(): string
                {
                    return $this->secret;
                }
            },
            new class('Foo', 'Berlin') {
                /**
                 * @var string
                 */
                public $name;

                /**
                 * @var string
                 */
                private $city;

                public function __construct(string $name, string $city)
                {
                    $this->name = $name;
                    $this->city = $city;
                }

                public function getCity(): string
                {
                    return $this->city;
                }
            },
        ];

        if ($expectedKeys === []) {
            $this->expectException(\InvalidArgumentException::class);
        }

        $result = (new A($objects))->where($keyOrPropertyOrMethod, $value)->getArray();

        static::assertSame($expectedKeys, \array_keys($result));
    }

    /**
     * @return array
     */
    public function toStringProvider(): array
    {
        return [
            ['', [0 => null]],
            ['', [0 => false]],
            ['1', [0 => true]],
            ['-9,1,0,', [0 => -9, 1 => 1, 2 => 0, false]],
            ['1.18', [0 => 1.18]],
            [' string  ,foo', [0 => ' string  ', 1 => 'foo']],
        ];
    }

    /**
     * @return array
     */
    public function uniqueProvider(): array
    {
        $a = new \stdClass();
        $a->x = 42;

        $b = new \stdClass();
        $b->y = 42;

        $c = new \stdClass();
        $c->x = 43;

        return [
            [[], []],
            [[0 => false], [false]],
            [[0 => true], [true]],
            [[0 => -9, 1 => -9], [-9]],
            [[0 => null, 1 => 0], [null, 0]],
            [[0 => -9, 1 => 1, 2 => 2], [0 => -9, 1 => 1, 2 => 2]],
            [[0 => 1.18, 1 => 1.5], [0 => 1.18, 1 => 1.5]],
            [
                [
                    3 => 'string',
                    4 => 'foo',
                    5 => 'lall',
                    6 => 'foo',
                ],
                [
                    0 => 'string',
                    1 => 'foo',
                    2 => 'lall',
                ],
            ],
            [
                [2 => 1, 3 => 2, 4 => 2],
                [0 => 1, 1 => 2],
            ],
            [
                [
                    $a,
                    $a,
                    $b,
                    $b,
                    $c,
                    $c,
                ],
                [
                    $a,
                    $b,
                    $c,
                ],
            ],
        ];
    }

    /**
     * @return array
     */
    public function uniqueProviderKeepIndex(): array
    {
        $a = new \stdClass();
        $a->x = 42;

        $b = new \stdClass();
        $b->y = 42;

        $c = new \stdClass();
        $c->x = 43;

        return [
            [[], []],
            [[0 => false], [false]],
            [[0 => true], [true]],
            [[0 => -9, 1 => -9], [-9]],
            [[0 => null, 1 => 0], [null, 0]],
            [[0 => -9, 1 => 1, 2 => 2], [0 => -9, 1 => 1, 2 => 2]],
            [[0 => 1.18, 1 => 1.5], [0 => 1.18, 1 => 1.5]],
            [
                [
                    3 => 'string',
                    4 => 'foo',
                    5 => 'lall',
                    6 => 'foo',
                ],
                [
                    3 => 'string',
                    4 => 'foo',
                    5 => 'lall',
                ],
            ],
            [
                [2 => 1, 3 => 2, 4 => 2],
                [2 => 1, 3 => 2],
            ],
            [
                [
                    $a,
                    $a,
                    $b,
                    $b,
                    $c,
                    $c,
                ],
                [
                    0 => $a,
                    2 => $b,
                    4 => $c,
                ],
            ],
        ];
    }

    /**
     * @param A<int|string,mixed,array<int|string,mixed>>                            $arrayzy
     * @param A<int,mixed,array<int,mixed>>|A<int,string,array<int,string>>|A<int|string,mixed,array<int|string,mixed>> $resultArrayzy
     * @param array                                          $array
     * @param array                                          $resultArray
     */
    protected static function assertImmutable(A $arrayzy, A $resultArrayzy, array $array, array $resultArray): void
    {
        static::assertNotSame($arrayzy, $resultArrayzy);
        static::assertSame($array, $arrayzy->toArray());
        static::assertSame($resultArray, $resultArrayzy->toArray());
    }

    /**
     * @param A<array-key,mixed,array<array-key,mixed>> $arrayzy
     * @param A<array-key,mixed,array<array-key,mixed>> $resultArrayzy
     * @param array              $resultArray
     */
    protected static function assertMutable(A $arrayzy, A $resultArrayzy, array $resultArray): void
    {
        static::assertSame($arrayzy, $resultArrayzy);
        static::assertSame($resultArray, $arrayzy->toArray());
        static::assertSame($resultArray, $resultArrayzy->toArray());
    }
}
