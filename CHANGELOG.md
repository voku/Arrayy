# Changelog

### 7.13.6 (unreleased)

#### Fixed

- `foreach` works with an own iterator class that extends `ArrayyIterator` if the array has nested arrays (PR #228). It was an `Error: Class "" not found`, also for `new ArrayyIterator($array)` without a class.

### 7.13.5 (2026-12-26)

#### Fixed

- `foreach` over the parts of a collection, e.g. from `chunk()`, `split()` or `group()`, keeps a type that is only given at runtime (PR #227).
  - `Collection::construct()` and `collection()`: the parts had no type, so `add()` was a `TypeError` for every value.
  - `InstanceCollection` and `InstancesCollection`: the loop itself was a `TypeError`.

### 7.13.4 (2026-12-26)

#### Fixed

- A collection with a type that is only given at runtime no longer loses this type (PR #226). The result of a method like `filter()`, `map()` or `slice()` had no type, so `add()` was a `TypeError` for every value.
  - `Collection::construct()` and `collection()`: the methods now give the same result as for an own class with `getType()`. `stripEmpty()` and `reduce_dimension()` were a `TypeError`.
  - `InstanceCollection`: methods like `filter()` and `map()` were a `TypeError`.
  - `InstancesCollection`: also `InstancesCollection::construct()` was a `TypeError`, although the README shows it.
  - `DetectFirstValueTypeCollection`: the result of methods like `filter()` and `map()` had an internal `\Closure` in it, and not the values.
- `Collection::construct()` works with a generator or an iterator as data.
- `get()`, `has()` and `isset()` no longer find internal properties of a nested `Arrayy` object: `a(['p' => a(['x' => 1])])->get('p.array')` gives the fallback. It gave the data of the nested object.
- `filterBy()` and `findBy()` work for typed collections of arrays or objects. They were a `TypeError`, because every array was checked against the type of the collection.

### 7.13.3 (2026-12-26)

#### Fixed

- `get()` with a path like `'*.user.name'` no longer loses values (PR #225). After the `*`, only a path with one part worked for arrays and other objects, a longer one gave the fallback.
  - `a([['user' => ['name' => 'Lars']]])->get('*.user.name')` gives `Arrayy['Lars']`. It gave `null`.
  - It also works if nested `Arrayy` objects use another separator, see `changeSeparator()`. They gave `null` for every element.
  - With another separator, `'*/a/b'` no longer finds the key `'a.b'`, only `'a/b'`.
  - `get('*.name', null, $array)` uses the given array. It used the data of the object.
  - For a typed collection, `get('*.name')` was a `TypeError`, because the names were checked against the type of the collection.
  - A property that is not public is left out. It was an error.

### 7.13.2 (2026-12-25)

#### Fixed

- `new Arrayy()`, `create()` and `createFromObject()` no longer lose the value of a key with a dot if a shorter key comes later (PR #224). The order of the keys makes no difference now.
  - Arrays are put together: `['a.b' => 1, 'a' => ['c' => 2]]` gives `['a' => ['c' => 2, 'b' => 1]]`. It gave `['a' => ['c' => 2]]`.
  - If the shorter key holds a value that is no array, both keys are kept: `['a.b' => 1, 'a' => 2]` gives `['a' => 2, 'a.b' => 1]`. It gave `['a' => 2]`, and `['a' => 2, 'a.b' => 1]` was a `RuntimeException`.
  - If both have a value for the same path, the later one still replaces the other one. `set()` works as before.

### 7.13.1 (2026-12-25)

#### Fixed

- `stripEmpty()` works with nested arrays and with objects that have no text form (PR #220). `a(['a' => [], 'b' => [0], 'c' => new stdClass()])->stripEmpty()` removes only `'a'`.
  - An empty array is removed and a filled one is kept, without looking at its content. Every array was kept, with the warning "Array to string conversion".
  - An object without `__toString()` is kept. It was a fatal error.
  - A nested `Arrayy` object is treated like an array. It was also removed when its text was empty or `'0'`, for example `a([0])`.

#### Documentation

- The README explains when a key with a dot is nested and when it is kept (PR #221). `new Arrayy(['a.b' => 1])` gives `['a' => ['b' => 1]]`. To keep the key `'a.b'`, extend the class and set another separator.

### 7.13.0 (2026-12-25)

#### Compatibility

- **`split()` cuts the array into the given number of pieces again**, as its documentation says and as up to 7.8.0 (PR #214). From 7.8.1 to 7.12.0 the number was the size of a piece. `a([1, 2, 3, 4, 5])->split(2)` gives `[[1, 2, 3], [4, 5]]`. It gave `[[1, 2], [3, 4], [5]]`.
  - If you need pieces of a given size, use `chunk()`: `chunk(2)` gives what `split(2)` gave.
  - All pieces have the same size, only the last one can be smaller. So you can get fewer pieces: 5 values in 4 pieces are 2, 2 and 1 values.
  - `split()` reads all lazy data when you call it, because the size of a piece depends on the number of elements.
- `chunk()`, `nth()` and `split()` throw an `InvalidArgumentException` for a number below 1, also for an empty array (PR #213, PR #215). `chunk(0)` returned everything as one chunk. `nth(0)` and `split(0)` threw a `DivisionByZeroError`, but only when the result was read. Negative numbers gave results without a meaning.
- The parameter `$size` of `chunk()` has the native type `int` (PR #215). The string `'2'` is read as 2, where it returned everything as one chunk. In a file with `strict_types=1` it is a `TypeError`. A subclass that overrides `chunk($size, …)` without a type still works.

#### Fixed

- A copy no longer shares the array of `createByReference()` (PR #216). `clone`, `get()` without a key and the sort methods whose name ends in `Immutable`, for example `sortImmutable()`, gave a copy that changed the original object and the array of the caller. The object itself still writes into the array of the caller.
- `swap()` returns the array unchanged if one of the keys does not exist (PR #213). It raised a warning and lost a value: `a(['a' => 1])->swap('a', 'x')` gave `['a' => null, 'x' => 1]`. The same applies to a path such as `'a.b'`, because `swap()` does not read paths. Below a nested `Arrayy` object a path threw a `RuntimeException`.

#### Documentation

- `add()` and `getRandomValues()` are marked as mutable, because they change the object (PR #217).
- The examples of `createByReference()` and `toJson()` are correct (PR #213, PR #217).

### 7.12.0 (2026-12-22)

This release changes PHPStan types only. Nothing changes at runtime.

#### Compatibility

- **PHPStan 2.4 or newer is needed.** Older versions wrongly report the short form `Arrayy<int, string>` with `generics.notSubtype`, because they do not use the first two type arguments for the omitted third one. Update PHPStan, or ignore this identifier until then.
- PHPStan reports a third type argument whose keys or values do not match the first two (issue #192):
  - It can be contradictory, for example `Arrayy<int, string, array{id: int, name: string}>`.
  - It can also be too wide, for example `Arrayy<int, User, User[]>`, because `User[]` allows string keys. Use `array<int, User>`, `list<User>` or the short form `Arrayy<int, User>`.
- A subclass that passes on three type arguments of its own needs the new bound, too: `@template TData of array<TKey, T>`. With the old bound `array<array-key, mixed>`, PHPStan still accepts contradictory arguments for this subclass.

#### Tests and tooling

- CI checks that PHPStan reports exactly the expected errors for wrong type arguments. Development requires PHPStan 2.4.

### 7.11.2 (2026-12-22)

These fixes are mostly about lazy data: an `Arrayy` whose data comes from a generator, for example after `filter()` or `map()`.

#### Fixed

- A loop over lazy data no longer changes the object (issue #206):
  - Nested loops over the same object visit every combination. A loop that reads or changes the object, for example with `count()`, `find()` or `pop()`, visits every element. Before, such a loop could end early or never end.
  - After a loop, methods such as `pop()`, `find()`, `toList()` and `map()` see nested arrays as arrays again. They got `Arrayy` objects.
  - `group()` with a key instead of a callback no longer keeps only the first element of lazy data.
- `prependImmutable()` no longer loses the new value when its key is already taken (PR #208). `a([3, 1])->prependImmutable(9)` gives `[9, 3, 1]`. It gave `[3, 1]`.
- Looping over a row works when the row comes from a loop over lazy data. It threw a `TypeError` (PR #208).
- `end()` returns the last element of lazy data. It returned `false` (PR #208).

#### Compatibility

- `current()`, `key()` and `next()` have their own position, which a loop over lazy data does not move, as for data passed as an array. In or after a loop they no longer continue at its position.
- `prependImmutable()` without a key counts integer keys again only from the element on that already has key `0`. All other keys stay the same.
- `prependImmutable()` with a key that is already taken replaces the old value, as `prepend()` does. `toList()`, `values()` and loops returned both values before.
- `end()` on lazy data reads all of it into an array, as `last()` does.

### 7.11.1 (2026-12-22)

#### Compatibility

- PHPStan knows that `$a->first()`, `last()`, `randomValue()` and `getRandomValue()` return an `Arrayy` object for an array element, as at runtime and as it already does for `$a[0]`. There is no runtime change, but new PHPStan errors are possible (PR #204):
  - `$rows->first()['name']` can be null, like `$rows[0]['name']`.
  - Code that expects the plain array gets an error, because it receives an `Arrayy` object. The same applies to a generic function or class whose element type can be an array, and to a callback that returns such a result through a generic function.
  - A subclass with array elements that overrides one of these methods to return a plain array needs its own `@return array{...}|null`. Without it, callers see an `Arrayy` object.
- Inside a subclass, `$this->first()` still has the plain element type.

#### Improved

- The Intelephense language server shows the key and value types of an array passed to `Arrayy\create()`, as PHPStan already does. For other input it shows the same types as before (issue #194).
- The normal PHPDoc of methods such as `first()`, `pop()`, `find()`, `firstKey()`, `toList()` and `getAll()` names the key and value types. Editors that do not read the PHPStan tags showed `mixed` or `array` (PR #204).

#### Tests and tooling

- CI checks that the generated README is current, and that PHPStan infers the types of these methods.

### 7.11.0 (2026-12-22)

#### Compatibility and behavior

- Property validation now supports native PHP property types, union/intersection types and PHPDoc array shapes, including optional keys and inherited properties. `Foo[]` validates every element instead of accepting an array when only one matches; empty arrays are accepted. Previously tolerated invalid input can now raise `TypeError`.
- `changeKeyCase()` uses Unicode simple case mapping where available for consistent results across PHP 8.0–8.5. Certain characters with multi-character case mappings may yield different keys.
- `remove()` no longer coerces null or floating-point removal keys into other key types. For example, removing key `1.5` no longer deletes integer key `1`; callers relying on that implicit conversion will observe different behavior.
- `containsOnly($value, true)` is true only when every value at every depth matches. It returned true as soon as one matched, like `contains()`.
- `moveElementToFirstPlace()` and `moveElementToLastPlace()` keep a moved nested array an array. They turned it into an `Arrayy` object.
- `remove()` and `unset($a->{'n.q'})` with a path remove only that entry. They dropped everything outside the container `n`, in the original object too. They also remove a key that contains the separator itself, such as `'a.b'`. All of this applies to the old key of `replace()` as well. Below a scalar or another object they change nothing, where they threw an `Error`.
- `delete()`, `pull()`, `clear()` and `unset($a['n.q'])` with a path keep `n` when it is a scalar or an object. They replaced it with null. A nested `Arrayy` or other `ArrayAccess` object now loses only the entry.
- The string `'24'` finds the integer key `24`, as in a PHP array, in `$a['24']`, `isset()`, `offsetExists()`, `containsKey()`, `keyExists()`, `searchValue()`, `moveElementToFirstPlace()` and `moveElementToLastPlace()`, and in `where()` and `column()` for `Arrayy` items. They did not find it; `where()` and `column()` threw an `InvalidArgumentException`. The integer `24` also finds a string `'24'` that a generator yields.
- `getColumn('24')` returns the values with the integer key `24`, and `getColumn('name', '24')` uses them as keys of the result, as `array_column()` does. They returned whole rows and a result without these keys.
- `getColumn('name')` and `getColumn('name', 'id')` skip a row without the column `name`, and a row that is neither an array nor an object, as `array_column()` does. The whole row was part of the result, for the second kind with a warning. `getColumn(null, 'id')` still returns whole rows.
- `getColumn('name')` and `getColumn('name', 'id')` also read properties that an object only has through `__isset()` and `__get()`, and properties of built-in classes such as DOM nodes. The whole object was part of the result, and its `id` was ignored.
- `getColumn('name', 'id')` and `getColumn(null, 'id')` count on from an `id` that is a numeric string, a bool or a float when a later row has no `id`, as `array_column()` does. After the id `'0'`, the next row also got the key 0, and the first row was lost. After the id `'5'`, the next row now gets the key 6 instead of 0.
- Every method that reads by path finds an integer key of a nested `Arrayy` object, for example `get('n.0')`, `has()`, `isEmpty()`, `pull()`, `setAndGet()`, `group()`, `filterBy()`, `findBy()` and `$a->{'n.0'}`. Writing by path directly below such an entry, for example `set('n.0.q', …)`, `add()`, `swap()` and `$a['n.0.q'] = …`, behaves as for string keys: it throws a `RuntimeException` where the value was lost without an error.
- `isEmpty($keys)` is true for a key with an empty nested array or `Arrayy` object. It was false.
- `moveElement()` with a string key keeps the integer keys of the other elements. It renumbered them from 0.
- `moveElement()` returns the array unchanged for a missing string key. It raised a warning and could add the key with the value null.

#### Added and improved

- Introduce an optional third PHPStan generic `TData` on `Arrayy<TKey, T, TData>` for precise array-shape and offset types. Existing `Arrayy<TKey, T>` annotations remain supported by a default; native public method signatures are unchanged.
- PHPStan keeps the key and value types of an array passed to `Arrayy\create()`: for an `array<string, Foo>`, `create($map)->first()` is `Foo|null` instead of `mixed`. Other input is inferred as before (PR #195).
- PHPStan infers a nested array read with `$a['user']` as an `Arrayy` object, as at runtime, and keeps its shape (PR #198).
- Add opt-in PHPStan dynamic return-type inference for `Arrayy::meta()`, with an example service registration in the README.
- Expand reflection-based parsing for native properties and PHPDoc types with `TypeCheckPhpDoc` helpers.
- Improve JSON mapping for simple-typed members in Arrayy collections and ordinary object input.

#### Fixed

- `moveElement()` no longer loses the element when a string key moves to the last position, beyond it or to a negative position. Positions now count as for integer keys.
- `intersection($search, true)` returns every identical value. It could miss matches, depending on the order of the values.
- `initial()` returns an empty array when it drops more items than exist. It returned some of them.
- `isEmpty($keys)` checks the given keys also for data that still comes from a generator, for example after `filter()`. It ignored them.
- `$a['n.q']`, `isset()`, `offsetExists()`, `containsKey()`, `moveElementToFirstPlace()` and `moveElementToLastPlace()` no longer throw a `TypeError` when `n` is a scalar or an object. Except for wildcard paths they find every entry that `has()` finds.
- `has()`, `get()`, `pull()` and `isEmpty()` no longer throw for `'n.q'` when `n` is an object with a property `q` that is not public or not initialized, or an object that rejects such offsets, such as `SplObjectStorage`. `'n.0'` finds and removes the first entry of a `SplQueue`.
- `searchValue('n.q')` returns the value. It returned null with a warning, or threw a `TypeError` for an object `n`.
- Avoid PHP 8 errors in `average()` for non-numeric entries; those entries contribute zero to the sum and remain in the divisor.
- Preserve the historical `InvalidArgumentException` for invalid `uasort()` callbacks, including immutable sorting.
- Restrict object property/method extraction to accessible, initialized properties and callable methods.
- Guard undefined-property JSON handlers and nullable-type handling before invocation.
- Remove obsolete compatibility paths for unsupported PHP versions. Minimum supported PHP version remains `>=8.0.0`.

#### Tests and tooling

- the Composer dist archive no longer ships "phpstan-fixtures.neon"
- Expand PHPUnit regression coverage for native and PHPDoc property validation, array shapes, JSON mapping, collections and Unicode case conversion.
- Verify both legacy two-argument and explicit three-argument `Arrayy` generics with PHPStan in CI.
- Reject invalid generic consumer arguments with exact PHPStan `argument.type` diagnostic assertions (PR #190); the stricter `TData` bound remains deferred (issue #192).
- Run PHPUnit across PHP 8.0–8.5, including a lowest-dependency PHP 8.0 build.
- Enforce Infection mutation gates in a dedicated CI job (MSI >=65%, covered MSI >=75%, timeouts counted as escapes).
- Update CI actions, development documentation and the development-only PHPStan constraint.

### 7.10.0 (2026-04-24)

- add `findKey()` — find the key/index of the first element matching a predicate callable
- fix deprecated PHP patterns: implicit nullable parameters, dynamic properties, deprecated callable syntax
- update PHP requirement to `>=8.0.0` (drop PHP 7.x support)
- update PHPStan to v2, migrate to inline `@phpstan-ignore` identifiers
- update `phpdocumentor/reflection-docblock` to v6

### 7.9.6 (2022-12-27)

- "Json"-Mapper: support objects in "Arrayy"-collections

### 7.9.5 (2022-10-13)

- try to optimize autocompletion for PhpStorm

### 7.9.4 (2022-09-06)

- try to fix phpstan (1.8.4) reported issues

### 7.9.3 (2022-07-06)

- "Collection" -> fix phpstan check for offset

### 7.9.2 (2022-07-05)

- optimize some phpdocs (phpstan)
- simplify some code

### 7.9.1 (2022-03-08)

- "To people of Russia": There is a war in Ukraine right now. The forces of the Russian Federation are attacking civilians.
- fix phpdocs for "chunk()"
- try to optimize support for PhpStorm auto-completion

### 7.9.0 (2022-02-15)

- remove "gitbook" from "dev-dependencies"
- add "containsOnly()"
- add "getBackwardsGenerator()"
- add "reverseKeepIndex()"

### 7.8.14 (2021-12-21)

- add more support for Generics + phpstan checks
- fix PHP 8.1 compatibility -> thanks @frenchcomp

### 7.8.13 (2021-10-23)

- add "NonEmptyString"-Collections (accepts "non-empty-string")
- add "Numeric"-Collections (accepts "numeric" e.g.: 1, '1', 1.1, '1.1')
- add "NumericString"-Collections (accepts "numeric" e.g.: '1', '1.1')

### 7.8.12 (2021-10-18)

- fix "Float"-Collections (only accepts "float" now)
- add "FloatInt"-Collections (accepts "float" and "int")

### 7.8.11 (2021-08-08)

- fix fatal error from "ArrayyRewindableExtendedGenerator"

### 7.8.10 (2021-06-19)

- add more support for Generics + phpstan checks

### 7.8.9 (2021-03-29)

- fix code style
- use Github Actions

### 7.8.8 (2021-03-09)

- add more support for Generics + phpstan checks

### 7.8.7 (20201-01-30)

- optimize Json Mapper with nested Arrayy elements

### 7.8.6 (2020-12-06)

- add more support for Generics + phpstan checks

### 7.8.5 (2020-11-02)

- use more Generators v3.1
- add more support for Generics + phpstan checks
- auto-generate the README

### 7.8.4 (2020-09-06)

- fix some internal Generator usage
- add more support for Generics + phpstan checks

### 7.8.3 (2020-08-22)

- use more Generators v3
- auto-generate the README
- use property type check for "Arrayy->unshift(...)"

### 7.8.2 (2020-07-28)

- use more Generators v2
- auto-generate the README

### 7.8.1 (2020-07-15)

- use more Generators
- auto-generate the README

### 7.8.0 (2020-07-11)

- search for PhpDoc @property in parent classes
  -> this is working for "Arrayy" classes and "ArrayyMeta" classes

### 7.7.0 (2020-07-05)

- add "prependImmutable()"
- add "appendImmutable()"
- add prefix for "implode()"
- use more Generators
- add more tests

### 7.6.0 (2020-06-19)

- fix "offsetGet()" usage
  -> now e.g. $a['foo'] will return a reference instead of a new variable,
  so that we can overwrite the key of an array like this $a['foo']['counter'] += 1 

### 7.5.0 (2020-04-06)

- add support for "A->get('*.key)"

### 7.4.0 (2020-03-22)

- add support for JSON-Mappings

### 7.3.2 (2020-03-10)

- add "JsonSerializable"-Collection

### 7.3.1 (2020-03-01)

- add "Callable"-Collections
- add "Object"-Collections
- add "Resource"-Collections
- add "Scalar"-Collections

### 7.3.0 (2020-02-23)

- add & use "Arrayy->getGeneratorByReference()"
- update "phpdocumentor/reflection-docblock"

### 7.2.0 (2020-01-31)

- fix "Arrayy->offsetUnset()" -> unset of non array values + fix phpdoc
- fix "Arrayy->merge*" -> now accepts also Arrayy elements in the array
- update "Arrayy->has()" -> now you can check multiple keys
- add "$key" for "Arrayy->clear()"
- add "Arrayy->flatten()"
- add "Arrayy->createFromArray()"

### 7.1.5 (2020-01-24)

- fix check for "\Arrayy\collection()"

### 7.1.4 (2020-01-24)

- use generics for "\Arrayy\array_first()" & "\Arrayy\array_last()"

### 7.1.3 (2020-01-06)

- fix phpdoc from "toPermutation()"

### 7.1.2 (2020-01-04)

- fix "@psalm-mutation-free" - via psalm

### 7.1.1 (2020-01-04)

- fix generics support - via psalm

### 7.1.0 (2020-01-04)

- more generics support - via psalm + phpstan
- add some more "Immutable" versions of sort methods
- fix "createFromObject()" -> will return static instead of self

### 7.0.3 (2019-12-30)

- fix more phpdocs

### 7.0.2 (2019-12-30)

- add "@psalm-mutation-free" - via psalm
- fix more phpdocs

### 7.0.1 (2019-12-16)

- more generics support - via phpstan (>= 0.12)

### 7.0.0 (2019-12-13)

- normalize $closure (value => key instead of key => value) for "forAll()"
- normalize $closure (value => key instead of key => value) for "partition()"
- rename "forAll()" into "validate()"
- use "iterator_count()" if possible
- add "nth()"
- add "toPermutation()"

### 6.1.1

- fix phpstan (0.12) generic support

### 6.1.0

- use phpstan (0.12) generic support
- split "InstanceCollection" into "InstancesCollection" && "InstanceCollection"

### 6.0.0

- instance of "InvalidArgumentException" we now use "TypeError" for type errors
- add "Arrayy->checkPropertiesMismatch"
- add pre-defined typified collections (TypeInterface)
- merge type check from Arrayy & Collection
- add "TypeCheckInterface"
- fix type checks

### 5.15.0

- fix serialization of "Arrayy" + "Property" (Property !== instance of ReflectionProperty anymore)
- fix for php 7.4 (ArrayObject use __serialize + __unserialize)

### 5.14.2 (2019-10-06)

- fix "Arrayy->keys()" -> use strict and non-strict comparision 

### 5.14.1 (2019-09-16)

- optimize "array_last"-polyfill (php < 7.3)

### 5.14.0 (2019-09-13)

- add "Arrayy->diffKey" + "Arrayy->diffKeyAndValue"
- add more test cases
- update "phpdocumentor/reflection-docblock"

### 5.13.2 (2019-08-01)

- fix "array_first()" + "array_last()" (move from global namespace into Arrayy)

### 5.13.1 (2019-07-19)

- fix return type of "Arrayy->internalGetArray()"

### 5.13.0 (2019-07-19)

- add Arrayy->moveElementToFirstPlace()
- add Arrayy->moveElementToLastPlace()

### 5.12.1 (2019-07-03)

- fix for php >= 7.3

### 5.12.0 (2019-07-03)

- add new array key functions + most value functions 

   -> "Arrayy->firstKey()", "Arrayy->lastKey()", "Arrayy->mostUsedValue()", "Arrayy->mostUsedValues()"

### 5.11.1 (2019-06-25)

- Collection -> fix some string methods from the parent "Arrayy"-class

### 5.11.0 (2019-06-25)

- AbstractCollection -> accept collections (self) as valid source + fix phpdoc

### 5.10.0 (2019-06-21)

- add "keyExists()" / "delete()" / "pull()"

### 5.9.1 (2019-05-03)

- "first()" / "last()" -> fix -> do not change the current array, if it's not needed 

### 5.9.0 (2019-05-03)

- "group()" / "sorter()" -> fix phpdoc
- "keys()" / "values()" -> optimize generator usage
- "replace()" -> fix immutable of the input
- "sizeIs()" / "sizeIsLessThan()" / "sizeIsGreaterThan()" / "sizeIsBetween()" -> added
- "invoke()" -> improve generator usage + fix phpdoc
- "map()" -> allow to use the key, in the callable + additional parameter
- "containsCaseInsensitive()" -> optimize for generator usage

### 5.8.1 (2019-04-30)
- optimize performance from "Arrayy->unshift()"
- optimize performance from "Arrayy->push()"

### 5.8.0 (2019-04-20)
- add a simple "Collection" implementation + function alias \Arrayy\collection()
- fix errors reported by phpstan (level 7)
- improve performance (use "dot-notation" internally only if needed)
- improve "dot-notation" handling for non "Arrayy" objects

### 5.7.1 (2019-04-18)
- "AbstractCollection" -> optimize foreach usage
- "AbstractCollection" -> fix merge && where methods

### 5.7.0 (2019-04-17)
- optimize property check in the constructor
- better support for PhpDoc @property checks
- allow callable<mixed, \Generator> as input (Arrayy::createFromGeneratorFunction())
- add a abstract "Collection" implementation

### 5.6.3 (2019-01-11)
- "ramsey/array_column" is not needed anymore
- use autoloader also for the tests 

### 5.6.2 (2019-01-02)
- fix issue when requiring float types
- update phpcs fixer config

### 5.6.1 (2018-12-20)
- update "require-dev"
- optimize the "constructor"
- use the "JsonSerializable" interface
- fix fallback for "this->shuffle()"

### 5.6.0 (2018-12-20)
- use phpstan + fixes (level 5)
- use phpcs fixer

### 5.5.0 (2018-12-07)
- replace "UTF8" with "mbstring"
  -> Warning: is you need the "UTF8" class, please add it separately in you composer.json 
  -> "voku/portable-utf8": "~5.0"

### 5.4.0 (2018-12-07)

- fix "checkForMissingPropertiesInConstructor" with arrays 
  -> new parameter in the constructor
- fix internal "ArrayyIterator" handling

### 5.3.2 (2018-11-10)

- use generators for for-each loops
- add "Arrayy->getGenerator()" + tests

### 5.3.1 (2018-11-05)

- test the tests via "infection" (Mutation Code Coverage: 91%)
- optimize performance

### 5.3.0 (2018-11-03)

- add "type checking for @property"

### 5.2.0 (2018-09-08)

- add Arrayy->appendArrayValues()
- fix usage of set() with nested dot-notation

### 5.1.0 (2018-06-08)

- add Arrayy->fillWithDefaults()
- fix usage of "count()" + COUNT_RECURSIVE if needed

### 5.0.0 (2017-12-23)

- update "Portable UTF8" from v4 -> v5
  
  -> this is a breaking change without API-changes - but the requirement from 
  "Portable UTF8" has been changed (it no longer requires all polyfills from Symfony)

### 4.0.0 (2017-11-14)

- "php": ">=7.0" 
  * drop support for PHP < 7.0
  * use "strict_types"

### 3.8.0 (2017-09-23)

- add some pre- / append methods + tests

### 3.7.0 (2017-08-11)

- add "Arrayy::createFromObjectVars()"
- fix internal __toString() / Arrayy->implode()
- fix in_array() usage for multidimensional array

### 3.6.0 (2017-05-09)

- add flag-parameter for "Arrayy->filter()" + polyfill for old php versions (< 5.6 || HHVM) 
- add "Arrayy->countValues()"-method

### 3.5.1 (2017-04-11)

- fix "offsetGet() must be compatible with that of ArrayAccess::offsetGet()"

### 3.5.0 (2017-04-10)

- more information via "InvalidArgumentException"
- re-use the "Arrayy->customSortKeys()"-method
- add more "sort"-methods + tests

### 3.4.0 (2017-04-09)

- overwrite "ArrayObject"-methods
- dependency injection for the "Iterator" via __constructor
- fix serialize() + unserialize() -> we will process the object now, not only the array in the object
- add more tests

### 3.3.0 (2017-04-08)

- add "Arrayy->changeKeyCase()" (with UTF-8 support)

### 3.2.1 (2017-04-07)

- fix "StaticArrayy"-class -> return value from "repeat()" is always an instance of the "Arrayy"-class

### 3.2.0 (2017-04-01)

- fix php-doc (for extended classes)
- add "Array->uniqueKeepIndex()"
- fix some more php-docs

### 3.1.2

- fix "matches()" and "matchesAny()" with empty-arrays

### 3.1.1

- fix usage of "isset() / array_key_exists()" and "array()$value / array($value)"

### 3.1.0

- fix some bugs with the magic __set // __get
- fix bug from Arrayy->get()

### 3.0.0

- "Recursively return new Arrayy objects" | thx @brad-jones

### 2.2.9 (2016-12-16)

- Apply fixes from StyleCI

### 2.2.8 (2016-12-16)

- add "Arrayy->moveElement()"

### 2.2.6 (2016-12-11)
 
- add "Arrayy->containsKeys()"
- add "Arrayy->containsValues()"

### 2.2.4 (2016-11-05)

- fix for PHP 5.3

### 2.2.3 (2016-11-04)

- add Arrayy->divide()
- add Arrayy->swap()
- add Arrayy->stripEmpty()

### 2.2.2 (2016-08-12)

- use new version of "portable-utf8" (3.0)

### 2.2.0 (2016-06-20)

- add "containsCaseInsensitive()"
- add "isEqual()"
- add "isSequential()"

### 2.1.0 (2016-04-19)

- add "Arrayy->diffRecursive()"

### 2.0.1 (2016-03-21)

- use new "portable-utf8"-version

### 2.0.0 (2016-02-10)

- fixed dot-notation
- merged doublicate functions
- use "Immutable & Mutable"-methods
- use the "ArrayAccess"-Interface
- try to fix for old php-versions

### 1.2.0 (2016-02-04)

- add Arrayy->create()
- add Arrayy->flip()
- add Arrayy->reduce() | thx @formigone

### 1.1.1 (2016-01-31)

- "Fixed Countable interface description" | thx @dvdmarchetti

### 1.1.0 (2016-01-31)

- fixed Arrayy->mergePrependKeepIndex()
- fixed Arrayy->mergeAppendKeepIndex()

### 1.0.5 (2016-01-30)

- add Arrayy->getColumn()
- use the "array_column()"-polyfill

### 1.0.4 (2016-01-30)

- add Arrayy->randomWeighted()
- add Arrayy->split()

 
### 1.0.3 (2016-01-29)

- replace "self" with "static"

### 1.0.2 (2016-01-27)

- add Arrayy->isMultiArray()
- added some more documentation

### 1.0.1 (2016-01-27)

- added some more doc's 
- fixed "Arrayy->random()"

### 1.0.0 (2016-01-26)

- return a "Arrayy"-object
- fixed "replaceValue()" 
- rename "replaceValue()" -> into "replaceOneValue()"
- init
