<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="https://raw.githubusercontent.com/orbelhq/.github/main/profile/art/orbel-logotype-reverse.svg">
    <img src="https://raw.githubusercontent.com/orbelhq/.github/main/profile/art/orbel-logotype.svg" alt="Orbel" width="300">
  </picture>
</p>

<p align="center"><strong>Production APIs, domain by domain.</strong></p>

## About

Orbel is an open source framework, with the tools around it, for JSON APIs that are built to run in production. You describe your endpoints, Orbel takes care of validation, responses, RFC-compliant errors and the OpenAPI document. An application answers JSON only, with no HTML to render.

The code of an application is organised by business domain. Each domain starts **flat** (one file per role, simple and direct) and can move to **layers** (`domain`, `application`, `infrastructure`, `http`) when the business rules grow rich — with `domain` kept 100% independent of Orbel and verified by `orbel check`, whether a developer or an AI coding agent wrote the code.

Orbel follows the same design in every language it supports: PHP, Go, Rust, TypeScript (Node.js) and Kotlin (in alpha). The documentation is on [orbelhq.com](https://orbelhq.com/docs).

## Getting Started

Install the `orbel` command with Homebrew on macOS and Linux ([other systems](https://github.com/orbelhq/cli#installation)), then create a project:

```bash
brew install orbelhq/tap/orbel

orbel new my-api                # in PHP, with PHP 8.4+ and Composer
orbel new my-api --lang=go      # or in Go, with Go 1.26+ and Git
orbel new my-api --lang=rust    # or in Rust, with rustup and Git
orbel new my-api --lang=node    # or in TypeScript, with Node.js 26+ and Git
orbel new my-api --lang=kotlin  # or in Kotlin, with JDK 21 and Git
```

In the folder of the project, `orbel up` starts the API with Docker on [http://localhost:8000](http://localhost:8000). In Kotlin, run `orbel serve` without Docker.

## Projects

| Language | Framework | Starter project | State |
| --- | --- | --- | --- |
| PHP | [php-framework](https://github.com/orbelhq/php-framework) | [php](https://github.com/orbelhq/php) | [3.x](https://orbelhq.com/php/3.x/installation) |
| Go | [go-framework](https://github.com/orbelhq/go-framework) | [go](https://github.com/orbelhq/go) | [2.x](https://orbelhq.com/go/2.x/installation) |
| Rust | [rust-framework](https://github.com/orbelhq/rust-framework) | [rust](https://github.com/orbelhq/rust) | [1.x](https://github.com/orbelhq/rust#readme), on [crates.io](https://crates.io/crates/orbel) |
| TypeScript (Node.js) | [node-framework](https://github.com/orbelhq/node-framework) | [node](https://github.com/orbelhq/node) | [1.x](https://github.com/orbelhq/node#readme), on [npm](https://www.npmjs.com/package/@orbel/framework) |
| Kotlin | [kotlin-framework](https://github.com/orbelhq/kotlin-framework) | [kotlin](https://github.com/orbelhq/kotlin) | [0.x](https://orbelhq.com/kotlin/0.x/installation), in alpha, on [Maven Central](https://central.sonatype.com/artifact/com.orbelhq/orbel) |

| Tool | Role |
| --- | --- |
| [cli](https://github.com/orbelhq/cli) | The global `orbel` command: creates projects and runs their commands |
| [capsule](https://github.com/orbelhq/capsule) | The Docker tool of Orbel projects in PHP for development: picks the PHP version, adds PostgreSQL or MySQL |
| [station](https://github.com/orbelhq/station) | The desktop app that runs Orbel projects in PHP without installing PHP or Docker, in early development |
| [docs](https://github.com/orbelhq/docs) | The documentation site, [orbelhq.com](https://orbelhq.com) |
| [homebrew-tap](https://github.com/orbelhq/homebrew-tap) | The Homebrew formula of the `orbel` command |

## Community

Orbel users and contributors are the **Orbiters**. Before taking part, please read our [Code of Conduct](https://github.com/orbelhq/.github/blob/main/CODE_OF_CONDUCT.md).

## Contributing

Pick the repository that holds what you want to change:

| You want to change | Repository | Where the code is explained |
| --- | --- | --- |
| Routing, validation, responses, errors, project commands in PHP | [php-framework](https://github.com/orbelhq/php-framework) | [`ARCHITECTURE.md`](https://github.com/orbelhq/php-framework/blob/3.x/ARCHITECTURE.md) |
| The same in Go | [go-framework](https://github.com/orbelhq/go-framework) | [`ARCHITECTURE.md`](https://github.com/orbelhq/go-framework/blob/2.x/ARCHITECTURE.md) |
| The files of a new PHP project, examples, recipes for AI agents | [php](https://github.com/orbelhq/php) | [`CONTRIBUTING.md`](https://github.com/orbelhq/php/blob/3.x/CONTRIBUTING.md) |
| The same for a new Go project | [go](https://github.com/orbelhq/go) | [`AGENTS.md`](https://github.com/orbelhq/go/blob/2.x/AGENTS.md) |
| The Docker image or its services | [capsule](https://github.com/orbelhq/capsule) | [`AGENTS.md`](https://github.com/orbelhq/capsule/blob/3.x/AGENTS.md) |
| The same in Rust, TypeScript or Kotlin | [rust-framework](https://github.com/orbelhq/rust-framework), [node-framework](https://github.com/orbelhq/node-framework), [kotlin-framework](https://github.com/orbelhq/kotlin-framework) | `AGENTS.md` in each repository |
| The documentation | [docs](https://github.com/orbelhq/docs) | [`README.md`](https://github.com/orbelhq/docs/blob/main/README.md) |
| The desktop app | [station](https://github.com/orbelhq/station) | [`AGENTS.md`](https://github.com/orbelhq/station/blob/0.x/AGENTS.md) |
| The global `orbel` command | [cli](https://github.com/orbelhq/cli) | [`AGENTS.md`](https://github.com/orbelhq/cli/blob/0.x/AGENTS.md) |

Every repository works the same way: fork it, branch from the default branch, run its single check command, then open a pull request that holds one commit in [Conventional Commits](https://www.conventionalcommits.org). A new feature starts as an issue titled `RFC: ...` on [php-framework](https://github.com/orbelhq/php-framework/issues). Each repository details its own steps in its `CONTRIBUTING.md` or `AGENTS.md`.

## Security Vulnerabilities

Please do not open a public issue for a security problem: follow the [security policy](https://github.com/orbelhq/.github/blob/main/SECURITY.md).

## License

Orbel is open source software licensed under the MIT license.
