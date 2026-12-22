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
| Logo of the README | `.github/art/` | `.github/art/` | gap: no logo | gap: no logo |
| Documents | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` | `README.md` `CHANGELOG.md` `LICENSE` |
| Contribution guide | `CONTRIBUTING.md` | gap: to write | gap: to write | gap: to write |
| Files of Git and the editors | `.gitignore` `.gitattributes` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` |
| Dependencies | `composer.json` idiom: a Composer project template commits no lock | `go.mod` `go.sum` | `Cargo.toml` `Cargo.lock` | `package.json` `bun.lock` |
| Settings | `.env.example` `config/app.php` | `.env.example` | `.env.example` | `.env.example` `.env.test` |
| Containers | `compose.yaml` `.dockerignore` `.devcontainer/` gap: the image comes from orbel/capsule, the other versions have a Dockerfile | `compose.yaml` `Dockerfile` `.dockerignore` | `compose.yaml` `Dockerfile` `.dockerignore` | `compose.yaml` `Dockerfile` `.dockerignore` |
| Start of the API | `public/index.php` idiom: the web server runs this file | `cmd/api/` idiom: Go builds a command from cmd/ | `src/main.rs` `src/lib.rs` `build.rs` idiom: Cargo builds a binary from src/ | `src/main.ts` `src/main.test.ts` |
| Command orbel | `orbel` | `cmd/orbel/` | `src/bin/orbel.rs` | `src/orbel.ts` `src/orbel.test.ts` |
| Middlewares and versions | `bootstrap/app.php` gap: the other versions declare them in routes/api | `routes/api.go` | `src/routes.rs` idiom: Cargo compiles src/ only, so the routes are in src/routes/ | `routes/api.ts` |
| Routes of a version, a file per domain | `routes/v1.php` gap: `routes/v1/users.php` takes the place of the function `$users`, as the generators of orbel/framework 2.1 write a domain | `routes/v1.go` gap: the function userRoutes takes the place of `routes/users.go`, with the four layers | `src/routes/v1.rs` gap: the function users takes the place of `src/routes/users.rs`, with the four layers | `routes/v1.ts` gap: the function usersRoutes takes the place of `routes/users.ts`, with the four layers |
| Domain: façade | `src/Users/Users.php` | gap: `internal/users/users.go` takes the place of `internal/users/service.go`, with the four layers | `src/users.rs` | `src/users/index.ts` `src/users/index.test.ts` |
| Domain: interface | `src/Users/Interface/` | gap: `internal/users/interfaces/`, as interface is a keyword of Go, takes the place of `internal/users/usersapi/`, with the four layers | `src/users/interface.rs` | `src/users/interface/` |
| Domain: application | `src/Users/Application/` | gap: `internal/users/application/` takes the place of `internal/users/params.go`, with the four layers | `src/users/application.rs` | gap: `src/users/application/` takes the place of `src/users/service.ts` `src/users/params.ts` and their tests, `src/users/*.test.ts`,, with the four layers |
| Domain: domain, the model, its rules and its errors | gap: `src/Users/Domain/` takes the place of `src/Users/User.php`, with the four layers | gap: `internal/users/domain/` takes the place of `internal/users/user.go`, with the four layers | gap: `src/users/domain.rs` comes with the four layers | gap: `src/users/domain/` takes the place of `src/users/user.ts` and its test, with the four layers |
| Domain: infrastructure, the access to its table | gap: `src/Users/Infrastructure/` comes with the four layers | gap: `internal/users/infrastructure/` comes with the four layers | gap: `src/users/infrastructure.rs` comes with the four layers | gap: `src/users/infrastructure/` comes with the four layers |
| Domain: rows of development | `database/seeds/` gap: the other versions keep them in the application layer | gap: `internal/users/application/seed.go` takes the place of `internal/users/seed.go`, with the four layers | gap: `src/users/application/seed.rs` takes the place of `src/users/seed.rs`, with the four layers | gap: `src/users/application/seed.ts` takes the place of `src/users/seed.ts`, with the four layers |
| Migrations | gap: `database/migrations/` to add, with the table of the users | `database/migrations/` | `database/migrations/` | `database/migrations/` |
| Files written by the API | `storage/` | `storage/` | `storage/` | gap: the other versions commit the empty folders `storage/` |
| Tests | `tests/` | `routes/*_test.go` idiom: Go keeps a test next to its code | `tests/` | `routes/*.test.ts` idiom: Bun runs the tests next to the code |
