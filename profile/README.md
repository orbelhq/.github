<p align="center">
  <img src="https://raw.githubusercontent.com/orbelhq/.github/main/profile/logo.svg" width="120" alt="Orbel Logo">
</p>
<h3 align="center">Orbel Framework</h3>
<p align="center">
  <b>The API-first, strict RFC-compliant and DDD-friendly backend framework family.</b><br>
  Available in PHP, Go, Rust, Node.js/TypeScript, and Kotlin.
</p>

---

## About

Orbel is a personal/enterprise backend framework built for API-first headless architectures. It features zero HTML views, strict HTTP/RFC compliance (ETag, If-Match, 304, 412, 428, 405, 503, RFC 9457 Problem Details), and transactional idempotency.

- Simple by default: Clean, flat domains (src/<domain>/) for standard resources.
- DDD-friendly when complex: Optional layered domains (domain, application, infrastructure, http) with pure domains enforced by static analysis (orbel.pure).
- Polyglot consistency: The exact same mental model, route DSL, and error contracts across all supported languages, while remaining 100% idiomatic in each.

---

## Projects

| Language | Core Framework | Skeletons / Examples | Current Stable / Release |
| :--- | :--- | :--- | :--- |
| PHP | orbelhq/php-framework | orbelhq/php | v3.4.0 |
| Go | orbelhq/go-framework | orbelhq/go | v2.0.0 |
| Rust | orbelhq/rust-framework | orbelhq/rust | v1.0.0-rc |
| Node.js | orbelhq/node-framework | orbelhq/node | v1.0.0-rc |
| Kotlin | orbelhq/kotlin-framework | orbelhq/kotlin | v0.1.0-alpha |
| CLI & Tools | orbelhq/cli | orbelhq/homebrew-tap | Latest |

---

## Quick Start

Install the global Orbel CLI:
brew install orbelhq/tap/orbel

Create a new API project in your preferred language:
orbel new my-api --lang=php
cd my-api
orbel serve

---

## Contributing

Each framework repository runs strict static checks (orbel check) enforcing cyclomatic complexity limits, zero linter directives (//nolint), and strict domain purity. 

- PHP Core: github.com/orbelhq/php-framework (branch 3.x)
- Go Core: github.com/orbelhq/go-framework (branch 2.x)
- Cross-language Parity & Skeletons: parity/skeletons.md
