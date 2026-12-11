# Changelog

## [0.3.0](https://github.com/scalar/galaxy-php/compare/v0.2.0...v0.3.0) (2026-12-11)


### ⚠ BREAKING CHANGES

* **api:** 5 breaking changes to the SDK surface.
    - enum-values `post /celestial-bodies body.type` — enum values differ (breaking: new enum value; breaks exhaustive switches and matches)
    - request-shape `post /celestial-bodies body.orbit` — untyped on one side only (review: direction-dependent; read the hunk)
    - response-shape `post /celestial-bodies→|CelestialBodies\CelestialBody\Satellite.orbit` — untyped on one side only (review: direction-dependent; read the hunk)
    - …and 2 more breaking changes (see the commit body)

### Features

* **api:** update SDK surface (9 changes) ([cce38ae](https://github.com/scalar/galaxy-php/commit/cce38ae36db63e569e0bb077248b9f2466700dd1))


### Chores

* **api:** update SDK repository content ([0783b02](https://github.com/scalar/galaxy-php/commit/0783b021757559cf88c5b31dedf061366b5b5cb4))

## [0.2.0](https://github.com/scalar/galaxy-php/compare/v0.1.0...v0.2.0) (2026-12-02)


### Features

* **api:** initial SDK generation ([4256a99](https://github.com/scalar/galaxy-php/commit/4256a99f1192a4eb5520cb80656fbc5d8f180157))


### Chores

* **api:** update generated SDK content ([0bd3c22](https://github.com/scalar/galaxy-php/commit/0bd3c228ee66a48051bc689c45204c9232d23209))
* **api:** update generated SDK content ([97e6ef1](https://github.com/scalar/galaxy-php/commit/97e6ef182bc8dca080c9e9192848cf9c4176ed42))
* **api:** update generated SDK content ([3856257](https://github.com/scalar/galaxy-php/commit/38562576a344a64d0a0fa92a0bc5394ba38c4516))
