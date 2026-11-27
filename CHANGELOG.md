# Changelog

## 2.0.0 (2026-11-27)

The Poggit virion version is kept on the
[`legacy/pmmp-5.44`](https://github.com/presentkim-pm/accessor/tree/legacy/pmmp-5.44) branch.

### ⚠️ Breaking changes
- Requires **PHP 8.4+**.
- Distributed with Composer only: the Poggit virion files (`.poggit.yml`, `virion.yml`) are removed.
- Properties and method signatures are typed (`Accessor::from(object|string $value, ...)`, `ArrayProp` implements
  `ArrayAccess` with `mixed` types). Subclasses must follow.
- `Accessor::__call()` no longer swallows `ReflectionException` and returns `null`; the exception propagates.

### 🐛 Fixes
- With `FLAG_WRAP_OBJECT`, reading an object property wrapped the parent `Accessor` instead of the property value,
  which always failed.
- `ReflectionProperty::setAccessible()` and `ReflectionMethod::setAccessible()` calls (no-ops since PHP 8.1,
  deprecated in 8.5) are removed.
- `ArrayProp` declared `ArrayAccess` methods without return types (deprecated since PHP 8.1).

### 🧪 Tests
- PHPUnit tests and GitHub Actions CI on PHP 8.4 / 8.5.
