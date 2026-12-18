<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="https://raw.githubusercontent.com/orbelhq/.github/main/profile/art/orbel-logotype-reverse.svg">
    <img src="https://raw.githubusercontent.com/orbelhq/.github/main/profile/art/orbel-logotype.svg" alt="Orbel" width="300">
  </picture>
</p>

<p align="center"><strong>Ship APIs at the speed of thought.</strong></p>

## About

Orbel is an open source framework for building APIs quickly. You describe your endpoints, Orbel takes
care of validation, responses and errors. It stays small, strict and easy to work on, for developers
and for AI coding agents alike.

Orbel follows the same design in every language it supports: PHP today, Go and Rust next.

## Projects

| Language | Framework | Starter project |
| --- | --- | --- |
| PHP | [php-framework](https://github.com/orbelhq/php-framework) | [php](https://github.com/orbelhq/php) |
| Go | Coming soon | Coming soon |
| Rust | Coming soon | Coming soon |

| Tool | Role |
| --- | --- |
| [cli](https://github.com/orbelhq/cli) | The global `orbel` command: creates projects and runs their commands |
| [capsule](https://github.com/orbelhq/capsule) | The Docker environment of Orbel projects |
| [station](https://github.com/orbelhq/station) | The desktop app that runs Orbel projects without installing PHP or Docker |

## Community

Orbel users and contributors are the **Orbiters**. Before taking part, please read our
[Code of Conduct](https://github.com/orbelhq/.github/blob/main/CODE_OF_CONDUCT.md).

## Contributing

Pick the repository that holds what you want to change:

| You want to change | Repository | Where the code is explained |
| --- | --- | --- |
| Routing, validation, responses, errors, the project commands | [php-framework](https://github.com/orbelhq/php-framework) | [`ARCHITECTURE.md`](https://github.com/orbelhq/php-framework/blob/0.x/ARCHITECTURE.md) |
| The files of a new project, the example domain, the recipes for AI agents | [php](https://github.com/orbelhq/php) | [`CONTRIBUTING.md`](https://github.com/orbelhq/php/blob/0.x/CONTRIBUTING.md) |
| The Docker image or its services | [capsule](https://github.com/orbelhq/capsule) | [`AGENTS.md`](https://github.com/orbelhq/capsule/blob/0.x/AGENTS.md) |
| The desktop app | [station](https://github.com/orbelhq/station) | [`AGENTS.md`](https://github.com/orbelhq/station/blob/0.x/AGENTS.md) |
| The global `orbel` command | [cli](https://github.com/orbelhq/cli) | [`AGENTS.md`](https://github.com/orbelhq/cli/blob/0.x/AGENTS.md) |

Every repository works the same way: fork it, branch from the default branch, run its single check
command, then open a pull request that holds one commit in [Conventional Commits](https://www.conventionalcommits.org).
A new feature starts as an issue titled `RFC: ...` on [php-framework](https://github.com/orbelhq/php-framework/issues).
Each repository details its own steps in its `CONTRIBUTING.md`.

## License

Orbel is open source software licensed under the MIT license.
