# Parity of the skeletons

One line per concept, one column per repository. `check.py` says how a cell is written. A new concept enters here
first, with a `gap:` where a version does not have it yet.

| Concept | php | go | rust | node |
| --- | --- | --- | --- | --- |
| Rules of the agents | `AGENTS.md` | `AGENTS.md` | `AGENTS.md` | `AGENTS.md` |
| Pointers to the rules | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` |
| Skills: domain | `.ai/skills/orbel-domain/` | `.ai/skills/orbel-domain/` | `.ai/skills/orbel-domain/` | gap: named `.ai/skills/orbel-module/`, to rename orbel-domain |
| Skills: data | `.ai/skills/orbel-data/` | `.ai/skills/orbel-data/` | `.ai/skills/orbel-data/` | gap: named `.ai/skills/orbel-storage/`, to rename orbel-data |
| Skills: endpoint, validation, sessions, testing, versioning, MCP | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` `.ai/skills/orbel-mcp/` | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` `.ai/skills/orbel-mcp/` | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` `.ai/skills/orbel-mcp/` | `.ai/skills/orbel-endpoint/` `.ai/skills/orbel-validation/` `.ai/skills/orbel-sessions/` `.ai/skills/orbel-testing/` `.ai/skills/orbel-versioning/` `.ai/skills/orbel-mcp/` |
| Skills: middleware, response | `.ai/skills/orbel-middleware/` `.ai/skills/orbel-response/` | gap: skills to write | gap: skills to write | gap: skills to write |
| MCP server of the project | `.mcp.json` | `.mcp.json` | `.mcp.json` | `.mcp.json` |
| Hook before a commit | `.githooks/pre-commit` | `.githooks/pre-commit` | `.githooks/pre-commit` | `.githooks/pre-commit` |
| Hook before a push | `.githooks/pre-push` | `.githooks/pre-push` | `.githooks/pre-push` | `.githooks/pre-push` |
| Command that verifies everything | `composer.json` | `Makefile` | `xtask/` `.cargo/config.toml` | `package.json` `scripts/guard.sh` |
| Settings of the checks | `phpstan.neon.dist` `.php-cs-fixer.dist.php` `phpunit.xml.dist` | `.golangci.yml` | `clippy.toml` `rustfmt.toml` `rust-toolchain.toml` | `eslint.config.ts` `tsconfig.json` `.prettierrc.json` `bunfig.toml` `tests/` |
| CI | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` |
| CI: parity | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` |
| Release | `.github/workflows/release.yml` | `.github/workflows/release.yml` | gap: no release workflow yet | gap: no release workflow yet |
| Protection of the branches and tags | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` |
| Updates and pull requests | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` |
| Logo of the README | `.github/art/` | `.github/art/` | gap: `.github/art/` to add | gap: `.github/art/` to add |
| Documents | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` |
| Contribution guide | `CONTRIBUTING.md` | gap: `CONTRIBUTING.md` to write | gap: `CONTRIBUTING.md` to write | gap: `CONTRIBUTING.md` to write |
| Files of Git and the editors | `.gitignore` `.gitattributes` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` |
| Dependencies | `composer.json` idiom: a Composer project template commits no lock | `go.mod` `go.sum` | `Cargo.toml` `Cargo.lock` | `package.json` `bun.lock` |
| Settings | `.env.example` `config/app.php` | `.env.example` | `.env.example` | `.env.example` `.env.test` |
| Containers | `compose.yaml` `.dockerignore` `.devcontainer/` gap: the image comes from orbel/capsule, the other versions have a Dockerfile | `compose.yaml` `Dockerfile` `.dockerignore` | `compose.yaml` `Dockerfile` `.dockerignore` | `compose.yaml` `Dockerfile` `.dockerignore` |
| Start of the API | `public/index.php` idiom: the web server runs this file | `cmd/api/` idiom: Go builds a command from cmd/ | `src/main.rs` `src/lib.rs` `build.rs` idiom: Cargo builds a binary from src/ | `src/main.ts` |
| Command orbel | `orbel` | `cmd/orbel/` | `src/bin/orbel.rs` | `src/orbel.ts` |
| Middlewares and versions | `bootstrap/app.php` gap: the other versions declare them in routes/api | `routes/api.go` | `src/routes.rs` idiom: Cargo compiles src/ only, so the routes are in src/routes/ | `routes/api.ts` |
| Routes of a version, a file per domain | `routes/v1.php` gap: `routes/v1/users.php` is to come back, with the routes of the users | `routes/v1.go` `routes/users.go` | `src/routes/v1.rs` gap: the routes of a domain are to go back into its façade, `src/users.rs` | `routes/v1.ts` gap: `routes/users.ts` is to hold the routes of the users |
| Domain: façade | `src/Users/Users.php` | `internal/users/users.go` | `src/users.rs` | `src/users/index.ts` |
| Domain: interface | `src/Users/Interface/` | `internal/users/interfaces/` idiom: interface is a keyword of Go | `src/users/interface.rs` | `src/users/interface/` |
| Domain: application | `src/Users/Application/` | `internal/users/application/` | `src/users/application.rs` | `src/users/application/` |
| Domain: domain, the model, its rules and its errors | `src/Users/Domain/` | `internal/users/domain/` | `src/users/domain.rs` | `src/users/domain/` |
| Domain: infrastructure, the access to its table | `src/Users/Infrastructure/` | `internal/users/infrastructure/` | `src/users/infrastructure.rs` | `src/users/infrastructure/` |
| Domain: rows of development | `database/seeds/` gap: the other versions keep them in the application layer | `internal/users/application/seed.go` | `src/users/application/seed.rs` | `src/users/application/seed.ts` |
| Migrations | gap: `database/migrations/` to add, with the table of the users | `database/migrations/` | `database/migrations/` | `database/migrations/` |
| Files written by the API | `storage/` | `storage/` | `storage/` | gap: the other versions commit the empty folders `storage/` |
| Tests, a file per domain | `tests/` | `internal/users/users_test.go` `internal/users/database_test.go` `internal/users/helpers_test.go` `routes/api_test.go` idiom: Go keeps a test beside the code that it tests, so the tests of a domain are beside its façade | `tests/feature/` `tests/toolchain.rs` | `tests/` gap: `tests/feature/` and `tests/unit/` take the place of `routes/*.test.ts`, `src/*.test.ts` and `src/users/*.test.ts` |
