# Parity of the skeletons

The [reference schema](../docs/architecture/REFERENCE-SCHEMA.md) says what the versions share and why they differ.

One line per concept, one column per repository. `check.py` says how a cell is written. A new concept enters here
first, with a `gap:` where a version does not have it yet.

| Concept | php | go | rust | node |
| --- | --- | --- | --- | --- |
| Rules of the agents | `AGENTS.md` | `AGENTS.md` | `AGENTS.md` | `AGENTS.md` |
| Pointers to the rules | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` |
| Skills: domain | `.ai/skills/orbel-domain/` | `.ai/skills/orbel-domain/` | `.ai/skills/orbel-domain/` | `.ai/skills/orbel-domain/` |
| Skills: data | `.ai/skills/orbel-data/` | `.ai/skills/orbel-data/` | `.ai/skills/orbel-data/` | `.ai/skills/orbel-data/` |
| Skills: endpoint, validation, sessions, testing, versioning, MCP | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` `.ai/skills/orbel-mcp/` | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` `.ai/skills/orbel-mcp/` | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` `.ai/skills/orbel-mcp/` | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` `.ai/skills/orbel-mcp/` |
| Skills: middleware, response | `.ai/skills/orbel-middleware/` `.ai/skills/orbel-response/` | `.ai/skills/orbel-middleware/` `.ai/skills/orbel-response/` | `.ai/skills/orbel-middleware/` `.ai/skills/orbel-response/` | `.ai/skills/orbel-middleware/` `.ai/skills/orbel-response/` |
| MCP server of the project | `.mcp.json` | `.mcp.json` | `.mcp.json` | `.mcp.json` |
| Hook before a commit | `.githooks/pre-commit` | `.githooks/pre-commit` | `.githooks/pre-commit` | `.githooks/pre-commit` |
| Hook before a push | `.githooks/pre-push` | `.githooks/pre-push` | `.githooks/pre-push` | `.githooks/pre-push` |
| Command that verifies everything | `composer.json` | `Makefile` | `xtask/` `.cargo/config.toml` | `package.json` `scripts/guard.sh` |
| Settings of the checks | `phpstan.neon.dist` `.php-cs-fixer.dist.php` gap: `phpunit.xml.dist` stays in 2.x, whose check reads it; 3.0 has none | `.golangci.yml` | `clippy.toml` `rustfmt.toml` `rust-toolchain.toml` | `eslint.config.ts` `tsconfig.json` `.prettierrc.json` `bunfig.toml` `tests/` |
| CI | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` |
| CI: parity | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` |
| Release | `.github/workflows/release.yml` | `.github/workflows/release.yml` | `.github/workflows/release.yml` | `.github/workflows/release.yml` |
| Protection of the branches and tags | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` |
| Updates and pull requests | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` |
| Logo of the README | `.github/art/` | `.github/art/` | `.github/art/` | `.github/art/` |
| Documents | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` |
| Contribution guide | `CONTRIBUTING.md` | `CONTRIBUTING.md` | `CONTRIBUTING.md` | `CONTRIBUTING.md` |
| Files of Git and the editors | `.gitignore` `.gitattributes` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` |
| Dependencies | `composer.json` idiom: a Composer project template commits no lock | `go.mod` `go.sum` | `Cargo.toml` `Cargo.lock` | `package.json` `bun.lock` |
| Settings | `.env.example` gap: `config/app.php` stays in 2.x; 3.0 has none | `.env.example` | `.env.example` | `.env.example` `.env.test` |
| Containers | `compose.yaml` `.dockerignore` `.devcontainer/` gap: 3.0 adds its `Dockerfile`, 2.x builds that of orbel/capsule | `compose.yaml` `Dockerfile` `.dockerignore` | `compose.yaml` `Dockerfile` `.dockerignore` | `compose.yaml` `Dockerfile` `.dockerignore` |
| Start of the API | `public/index.php` idiom: the web server runs this file | `cmd/api/` idiom: Go builds a command from cmd/ | `src/main.rs` `src/lib.rs` `build.rs` idiom: Cargo builds a binary from src/ | `src/main.ts` |
| Command orbel | `orbel` | `cmd/orbel/` | `src/bin/orbel.rs` | `src/orbel.ts` |
| What every domain shares, as typed code | gap: 3.0 has `bootstrap/app.php`, `routes/api.php` to remove | gap: the empty project has `bootstrap/app.go`, `routes/api.go` to remove | gap: the empty project has `src/bootstrap/app.rs`, `src/routes/api.rs` to remove | gap: the empty project has `bootstrap/app.ts`, `routes/api.ts` to remove |
| List of the domains, a line each | gap: 3.0 has `bootstrap/routes.php`, `routes/api.php` to remove | gap: the empty project has `bootstrap/routes.go`, `routes/api.go` to remove | gap: the empty project has `src/bootstrap/routes.rs` and `src/bootstrap.rs`, `src/routes/api.rs` and `src/context.rs` to remove | gap: the empty project has `bootstrap/routes.ts`, `routes/api.ts` to remove |
| Source of the domains, empty in a new project | gap: 3.0 has `src/.gitkeep` alone, `src/Users/` moves to `examples/flat/` | gap: the empty project has `internal/.gitkeep` alone, `internal/users/` moves to `examples/flat/` | gap: the empty project has none, `src/users.rs` and `src/users/` move to `examples/flat/` | gap: the empty project has none, `src/users/` moves to `examples/flat/` |
| Examples, out of a new project: a flat domain and one in layers | gap: 3.0 adds `examples/` | gap: the empty project adds `examples/`, checked by `scripts/examples.sh` | gap: the empty project adds `examples/`, checked by `xtask/` | gap: the empty project adds `examples/`, checked by `scripts/examples.sh` |
| Seeds, a file per domain | `database/seeds/` | `database/seeds/` | `src/database/seeds/` idiom: Cargo compiles src/ only | `database/seeds/` |
| Migrations | `database/migrations/` | `database/migrations/` | `database/migrations/` | `database/migrations/` |
| Files written by the API | `storage/` | `storage/` | `storage/` | `storage/` |
| Tests, in one folder with a file per domain | `tests/` | `tests/feature/` | `tests/feature/` `tests/` | `tests/feature/` `tests/` |
