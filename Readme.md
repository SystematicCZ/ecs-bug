# ECS `final_internal_class` wrongly finalizes Doctrine entities

`vendor/bin/ecs check` reports that Doctrine entity *should* be made
`final`, even though `FinalInternalClassFixer` is supposed to skip classes carrying
Doctrine mapping annotations/attributes (`Entity`, `ORM\Entity`, …).

The exclusion never matches because ECS ships a **scoped** copy of `php-cs-fixer`,
and PHP-Scoper has prefixed the class-name string literals inside the fixer's
default `exclude` list with the build prefix (`ECSPrefix202606\…`). The prefixed
strings no longer match the real, un-prefixed Doctrine names on your entity, so the
class falls through the exclusion and gets flagged for `final`.

## TL;DR

- **Rule:** `final_internal_class` (`PhpCsFixer\Fixer\ClassNotation\FinalInternalClassFixer`)
- **Trigger:** a Doctrine entity
- **Cause:** scoper-prefixed entries in the fixer's `DEFAULTS['exclude']`
- **Effect:** Doctrine entities are reported as needing `final` (and finalized with `--fix`)

## Reproduce

```bash
composer install
vendor/bin/ecs check
```

## Expected behaviour

`final_internal_class` excludes Doctrine entities by default, so `ecs check`
should report **no** changes for `TheEntity`.

## Actual behaviour

`ecs check` reports a diff adding `final` to `TheEntity`

## Root cause

`FinalInternalClassFixer` decides what to skip from this default config:

```php
private const DEFAULTS = ['include' => ['internal'], 'exclude' => ['final', 'Entity', 'ECSPrefix202606\ORM\Entity', 'ECSPrefix202606\ORM\Mapping\Entity', 'ECSPrefix202606\Mapping\Entity', 'Document', 'ECSPrefix202606\ODM\Document']];
```
