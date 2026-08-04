# Changelog — lucipher/razor

## 3.0.0 (2026-08-04)

**Major version — versioned in lockstep with lucipher/unite and lucipher/models.**

### Breaking
- Package renamed `n30/lu_razor` → `lucipher/razor` (a `replace` entry keeps the old
  names resolvable, but consumers should update their `require`).
- `composer.json` now declares real requirements: PHP ^8.2, illuminate/support ^11|^12,
  illuminate/view ^11|^12, and `lucipher/unite ^3.0` (the provider extends
  LuUniteServiceProvider — this was always a hard dependency, just undeclared).
  `lucipher/models` is suggested (needed by the model menu helpers).

### Added
- PHPUnit smoke suite (`composer test`; run locally — CI is lint-only because the
  lucipher/unite dependency lives in a private repo, resolved via a `../lu_unite` path repo).

### Staying on 2.x
Pin the `v2.0.0` tag or the `2.x` branch. Bug fixes for legacy apps land on `2.x` only.
