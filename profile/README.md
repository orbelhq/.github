# Orbel

**Ship APIs at the speed of thought.**

Orbel is an open source, API-first micro framework. Describe your resources, version your routes and
ship a clean JSON API in minutes, with strict quality rules from the first commit and tooling made for
AI coding agents.

```bash
composer create-project orbel/php my-api
cd my-api && ./orbel up    # http://localhost:8000
```

## Packages

| Package | What it does |
| --- | --- |
| [php-framework](https://github.com/orbelhq/php-framework) | The PHP core: versioned routing, PSR-7/15, RFC 9457 errors, FrankenPHP worker mode, `orbel` CLI |
| [php](https://github.com/orbelhq/php) | The skeleton of a new Orbel project |
| [capsule](https://github.com/orbelhq/capsule) | Docker environment: choose the PHP version, add PostgreSQL, MySQL or Redis |

Go and Rust versions follow the same design.

## Community

The Orbel community are the **Orbiters**. Questions, bugs and ideas go to the
[issues of the core](https://github.com/orbelhq/php-framework/issues). Before contributing, read the
`CONTRIBUTING.md` of the repository and our [code of conduct](https://github.com/orbelhq/.github/blob/main/CODE_OF_CONDUCT.md).
Security issues are reported privately, as described in the [security policy](https://github.com/orbelhq/php-framework/security/policy).

Orbel is released under the MIT license.
