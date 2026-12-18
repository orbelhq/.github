<h1 align="center">Orbel</h1>

<p align="center"><strong>Ship APIs at the speed of thought.</strong></p>

## About Orbel

Orbel is an open source micro framework for building JSON APIs. It is API first: you describe your
routes and resources, and Orbel takes care of the rest, so you can design, test and ship an API in
minutes. It gives you:

- [Versioned routing](https://github.com/orbelhq/php-framework#readme), one file per version (`routes/v1.php`, `routes/v2.php`).
- Typed controllers with input validation built in.
- JSON resources that define the public contract of your API.
- Standard error responses ([RFC 9457](https://www.rfc-editor.org/rfc/rfc9457) problem details).
- A light data layer: repositories and models backed by JSON files, ready for prototypes.
- A fast runtime: [FrankenPHP](https://frankenphp.dev) worker mode, built on PSR-7 and PSR-15.
- One command line, `orbel`, to start, list routes and check your work.
- A codebase made for AI coding agents, with an `AGENTS.md` in every project.

Orbel is small, strict and predictable: every project passes static analysis at the highest level and
its tests from the very first commit.

## Getting Started

You need PHP 8.2 or later and Composer, or only Docker.

```bash
composer create-project orbel/php my-api
cd my-api
./orbel up
```

Your API answers on http://localhost:8000. Read the [skeleton guide](https://github.com/orbelhq/php#readme)
to add your first endpoint.

## Packages

| Package | Description |
| --- | --- |
| [orbel/framework](https://github.com/orbelhq/php-framework) | The PHP core of Orbel. |
| [orbel/php](https://github.com/orbelhq/php) | The skeleton of a new Orbel project. |
| [orbel/capsule](https://github.com/orbelhq/capsule) | The Docker environment: choose your PHP version, add PostgreSQL, MySQL or Redis. |

Orbel for Go and Rust will follow, with the same design.

## Community

Orbel users and contributors are the **Orbiters**. Questions, bugs and ideas are welcome in the
[issues of the core](https://github.com/orbelhq/php-framework/issues).

## Contributing

Thank you for considering contributing to Orbel! Each repository explains how to work on it in its
`CONTRIBUTING.md`, starting with the [core contribution guide](https://github.com/orbelhq/php-framework/blob/0.x/CONTRIBUTING.md).

## Code of Conduct

To keep the Orbel community welcoming to everyone, please read and respect the
[Code of Conduct](https://github.com/orbelhq/.github/blob/main/CODE_OF_CONDUCT.md).

## Security Vulnerabilities

If you discover a security vulnerability in Orbel, please do not open a public issue: report it privately
as described in the [security policy](https://github.com/orbelhq/php-framework/security/policy).

## License

Orbel is open source software licensed under the [MIT license](https://opensource.org/licenses/MIT).
