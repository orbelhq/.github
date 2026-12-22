# Parity of the skeletons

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
| Settings of the checks | `phpstan.neon.dist` `.php-cs-fixer.dist.php` `phpunit.xml.dist` | `.golangci.yml` | `clippy.toml` `rustfmt.toml` `rust-toolchain.toml` | `eslint.config.ts` `tsconfig.json` `.prettierrc.json` `bunfig.toml` `tests/` |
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
| Settings | `.env.example` `config/app.php` | `.env.example` | `.env.example` | `.env.example` `.env.test` |
| Containers | `compose.yaml` `.dockerignore` `.devcontainer/` gap: the image comes from orbel/capsule, the other versions have a Dockerfile | `compose.yaml` `Dockerfile` `.dockerignore` | `compose.yaml` `Dockerfile` `.dockerignore` | `compose.yaml` `Dockerfile` `.dockerignore` |
| Start of the API | `public/index.php` idiom: the web server runs this file | `cmd/api/` idiom: Go builds a command from cmd/ | `src/main.rs` `src/lib.rs` `build.rs` idiom: Cargo builds a binary from src/ | `src/main.ts` |
| Command orbel | `orbel` | `cmd/orbel/` | `src/bin/orbel.rs` | `src/orbel.ts` |
| Middlewares | `bootstrap/app.php` gap: the other versions declare them in routes/api | `routes/api.go` | gap: `src/routes/api.rs`, `src/routes.rs` until the routes are in one file | `routes/api.ts` |
| Routes: one file, a line per domain in each version | gap: `routes/api.php`, `routes/v1.php` `routes/v1/users.php` until the routes are in one file | `routes/api.go` gap: `routes/v1.go` `routes/users.go` until the routes are in one file | gap: `src/routes/api.rs` `src/context.rs`, `src/routes/v1.rs` `src/routes/v1/users.rs` until the routes are in one file. Cargo compiles src/ only | `routes/api.ts` gap: `routes/v1.ts` `routes/v1/users.ts` until the routes are in one file |
| Domain: façade | `src/Users/Users.php` | `internal/users/users.go` | `src/users.rs` | `src/users/index.ts` |
| Domain: interface, its endpoints and their answers | `src/Users/Interface/` | `internal/users/interfaces/` idiom: interface is a keyword of Go | `src/users/interface.rs` gap: `src/users/interface/` holds the endpoints | `src/users/interface/` |
| Domain: application | `src/Users/Application/` | `internal/users/application/` | `src/users/application.rs` | `src/users/application/` |
| Domain: domain, the model, its rules and its errors | `src/Users/Domain/` | `internal/users/domain/` | `src/users/domain.rs` | `src/users/domain/` |
| Domain: infrastructure, the access to its table | `src/Users/Infrastructure/` | `internal/users/infrastructure/` | `src/users/infrastructure.rs` | `src/users/infrastructure/` |
| Seeds, a file per domain | `database/seeds/` | gap: `database/seeds/`, `internal/users/application/seed.go` until the move | gap: `src/database/` since Cargo compiles src/ only, `src/users/application/seed.rs` until the move | gap: `database/seeds/`, `src/users/application/seed.ts` until the move |
| Migrations | `database/migrations/` | `database/migrations/` | `database/migrations/` | `database/migrations/` |
| Files written by the API | `storage/` | `storage/` | `storage/` | `storage/` |
| Tests, in one folder with a file per domain | `tests/` | `tests/feature/` | `tests/feature/` `tests/` | `tests/feature/` `tests/unit/` `tests/` |
