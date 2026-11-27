<!-- PROJECT BADGES -->
<div align="center">

[![Packagist][packagist-badge]][packagist-url]
[![CI][ci-badge]][ci-url]
[![Stars][stars-badge]][stars-url]
[![License][license-badge]][license-url]

</div>


<!-- PROJECT LOGO -->
<br />
<div align="center">
  <img src="https://raw.githubusercontent.com/presentkim-pm/accessor/main/assets/icon.png" alt="Logo" width="80" height="80"/>
  <h3>accessor</h3>
  <p align="center">
    Read, write and call private or protected members as if they were public.

[Packagist][packagist-url] · [Changelog](CHANGELOG.md) · [Report a bug][issues-url] · [Request a feature][issues-url]

  </p>
</div>

```php
$accessor = Accessor::from($object);
$accessor->privateProp = 1;
echo $accessor->privateMethod();
```

-----

## 🌟 Why accessor?

Reaching a private element with `ReflectionClass` means fetching the property, making it accessible, reading it,
and writing the whole value back again after every change.
`Accessor` wraps that, so an element behaves like a public one.

- **Properties and methods** : instance or static, `private` or `protected`
- **Arrays** : an array property is wrapped in `ArrayProp`, so `$accessor->list[] = 1` really changes the original
- **Objects** : optionally wrap object properties in another `Accessor`
- **Tested** : on PHP 8.4 / 8.5

-----

## 📦 Installation

```sh
composer require presentkim/accessor
```

| Requirement | Version        |
|-------------|----------------|
| PHP         | **8.4** or newer |

> The Poggit virion version (PHP 7.3+) is kept on the
> [`legacy/pmmp-5.44`][legacy-url] branch (no longer maintained).

-----

## 🚀 Quick start

```php
use kim\present\lib\accessor\Accessor;
use function kim\present\lib\accessor\access;

$accessor = Accessor::from($object); // or access($object)

$accessor->secret;                // read a private or protected property
$accessor->secret = "new value";  // write it
$accessor->hidden(1, 2);          // call a private or protected method
isset($accessor->secret);         // whether the property exists

$accessor->list[] = "item";       // array properties are written back
unset($accessor->list["key"]);

// Static members: pass the class name
Accessor::from(SomeClass::class)->staticProp;
```

### Flags

| Flag                          | Effect                                                   |
|-------------------------------|----------------------------------------------------------|
| `Accessor::FLAG_WRAP_NONE`    | Return property values as they are                       |
| `Accessor::FLAG_WRAP_ARRAY`   | Wrap array values in `ArrayProp` (default)               |
| `Accessor::FLAG_WRAP_OBJECT`  | Wrap object values in an `Accessor`                      |
| `Accessor::FLAG_WRAP_ALL`     | Both of the above                                        |

`__getDirect()` / `__setDirect()` always read and write the raw value, `__getObject()`, `__getClass()` and
`__getReflection()` return the wrapped object, class name and reflection.

Properties declared `private` in a parent class are not visible through a child class, as with `ReflectionClass`.
`readonly` properties can only be written from inside their class.

-----

## 🧪 Development

```sh
composer install
composer test
```

-----

## 📄 License

Distributed under the **MIT** License. See [LICENSE][license-url] for more information.


[packagist-badge]: https://img.shields.io/packagist/v/presentkim/accessor.svg?style=for-the-badge

[packagist-url]: https://packagist.org/packages/presentkim/accessor

[ci-badge]: https://img.shields.io/github/actions/workflow/status/presentkim-pm/accessor/ci.yml?branch=main&style=for-the-badge

[ci-url]: https://github.com/presentkim-pm/accessor/actions/workflows/ci.yml

[stars-badge]: https://img.shields.io/github/stars/presentkim-pm/accessor.svg?style=for-the-badge

[license-badge]: https://img.shields.io/github/license/presentkim-pm/accessor.svg?style=for-the-badge

[stars-url]: https://github.com/presentkim-pm/accessor/stargazers

[issues-url]: https://github.com/presentkim-pm/accessor/issues

[license-url]: https://github.com/presentkim-pm/accessor/blob/main/LICENSE

[legacy-url]: https://github.com/presentkim-pm/accessor/tree/legacy/pmmp-5.44

