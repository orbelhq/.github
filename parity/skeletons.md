# Parity of the skeletons

The [reference schema](../docs/architecture/REFERENCE-SCHEMA.md) says what the versions share and why they differ.

One line per concept, one column per repository. `check.py` says how a cell is written. A new concept enters here
first, with a `gap:` where a version does not have it yet.

| Concept | php | go | rust | node | kotlin |
| --- | --- | --- | --- | --- | --- |
| Rules of the agents | `AGENTS.md` | `AGENTS.md` | `AGENTS.md` | `AGENTS.md` | `AGENTS.md` |
| Pointers to the rules | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` |
| Skills: domain | `.ai/skills/orbel-domain/` | `.ai/skills/orbel-domain/` | `.ai/skills/orbel-domain/` | `.ai/skills/orbel-domain/` | `.ai/skills/orbel-domain/` |
| Skills: data | `.ai/skills/orbel-data/` | `.ai/skills/orbel-data/` | `.ai/skills/orbel-data/` | `.ai/skills/orbel-data/` | `.ai/skills/orbel-data/` |
| Skills: endpoint, validation, sessions, testing, versioning, MCP | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` `.ai/skills/orbel-mcp/` | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` `.ai/skills/orbel-mcp/` | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` `.ai/skills/orbel-mcp/` | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` `.ai/skills/orbel-mcp/` | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` gap: no `.ai/skills/orbel-mcp/`, as the core has no MCP server yet |
| Skills: middleware, response | `.ai/skills/orbel-middleware/` `.ai/skills/orbel-response/` | `.ai/skills/orbel-middleware/` `.ai/skills/orbel-response/` | `.ai/skills/orbel-middleware/` `.ai/skills/orbel-response/` | `.ai/skills/orbel-middleware/` `.ai/skills/orbel-response/` | `.ai/skills/orbel-middleware/` `.ai/skills/orbel-response/` |
| MCP server of the project | `.mcp.json` | `.mcp.json` | `.mcp.json` | `.mcp.json` | gap: no `.mcp.json`, as the core has no MCP server yet |
| Hook before a commit | `.githooks/pre-commit` | `.githooks/pre-commit` | `.githooks/pre-commit` | `.githooks/pre-commit` | `.githooks/pre-commit` |
| Hook before a push | `.githooks/pre-push` | `.githooks/pre-push` | `.githooks/pre-push` | `.githooks/pre-push` | `.githooks/pre-push` |
| Command that verifies everything | `composer.json` | `Makefile` | `xtask/` `.cargo/config.toml` | `package.json` | `gradlew` `gradlew.bat` `gradle/wrapper/` |
| Settings of the checks | `phpstan.neon.dist` `.php-cs-fixer.dist.php` | `.golangci.yml` | `clippy.toml` `rustfmt.toml` `rust-toolchain.toml` | `eslint.config.ts` `tsconfig.json` `.prettierrc.json` `tests/` | `.editorconfig` idiom: the Gradle plugin of Orbel brings the others |
| CI | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` |
| CI: parity | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | gap: `.github/workflows/parity.yml` comes with the first pull request that this table lets pass |
| Release | `.github/workflows/release.yml` | `.github/workflows/release.yml` | `.github/workflows/release.yml` | `.github/workflows/release.yml` | `.github/workflows/release.yml` |
| Protection of the branches and tags | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` |
| Updates and pull requests | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` |
| Logo of the README | `.github/art/` | `.github/art/` | `.github/art/` | `.github/art/` | `.github/art/` |
| Documents | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` |
| Contribution guide | `CONTRIBUTING.md` | `CONTRIBUTING.md` | `CONTRIBUTING.md` | `CONTRIBUTING.md` | `CONTRIBUTING.md` |
| Files of Git and the editors | `.gitignore` `.gitattributes` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.gitattributes` `.editorconfig` |
| Dependencies | `composer.json` idiom: a Composer project template commits no lock | `go.mod` `go.sum` | `Cargo.toml` `Cargo.lock` | `package.json` `package-lock.json` | `build.gradle.kts` `settings.gradle.kts` `gradle.properties` idiom: Gradle pins exact versions, without a lock |
| Settings | `.env.example` | `.env.example` | `.env.example` | `.env.example` `.env.test` | `.env.example` |
| Containers | `compose.yaml` `Dockerfile` `.dockerignore` `.devcontainer/` | `compose.yaml` `Dockerfile` `.dockerignore` | `compose.yaml` `Dockerfile` `.dockerignore` | `compose.yaml` `Dockerfile` `.dockerignore` | `compose.yaml` `Dockerfile` `.dockerignore` |
| Start of the API | `public/index.php` idiom: the web server runs this file | `cmd/api/` idiom: Go builds a command from cmd/ | `src/main.rs` `src/lib.rs` `build.rs` idiom: Cargo builds a binary from src/ | `src/main.ts` | `src/main/kotlin/Main.kt` |
| Command orbel | `orbel` | `cmd/orbel/` | `src/bin/orbel.rs` | `src/orbel.ts` | `orbel` |
| What every domain shares, as typed code | `bootstrap/app.php` | `bootstrap/app.go` | `src/bootstrap/app.rs` | `bootstrap/app.ts` | `bootstrap/App.kt` |
| List of the domains, a line each | `bootstrap/routes.php` | `bootstrap/routes.go` | `src/bootstrap/routes.rs` `src/bootstrap.rs` | `bootstrap/routes.ts` | `bootstrap/Routes.kt` |
| Source of the domains, empty in a new project | `src/.gitkeep` | `internal/.gitkeep` | idiom: Cargo reads `src/lib.rs`, and each domain is a module beside it | idiom: `src/main.ts` and `src/orbel.ts` keep the folder in Git | idiom: `src/main/kotlin/Main.kt` keeps the folder in Git |
| Examples, out of a new project: a flat domain and one in layers | `examples/` | `examples/` `scripts/examples.sh` | `examples/` `scripts/examples.sh` idiom: the pure `domain/` of `examples/layered/` derives its error with `thiserror`, from 0.1.0-alpha.7 | `examples/` `scripts/examples.sh` | `examples/` `scripts/examples.sh` |
| Seeds, a file per domain | `database/seeds/` | `database/seeds/` | `src/database/seeds/` idiom: Cargo compiles src/ only | `database/seeds/` | `database/seeds/` |
| Migrations | `database/migrations/` | `database/migrations/` | `src/database/migrations/` idiom: beside the seeds, which Cargo compiles in `src/`: one folder holds the database | `database/migrations/` | `database/migrations/` |
| Files written by the API | `storage/` | `storage/` | `storage/` | `storage/` | `storage/` |
| Tests, in one folder with a file per domain | `tests/` | `tests/` | `tests/feature/` `tests/` | `tests/feature/` `tests/` | `tests/feature/` `tests/` |
