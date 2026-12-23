# Parity of the cores

The [reference schema](../docs/architecture/REFERENCE-SCHEMA.md) says what the versions share and why they differ.

One line per concept, one column per repository. `check.py` says how a cell is written. A new module enters here
first, with a `gap:` where a version does not have it yet.

| Concept | php-framework | go-framework | rust-framework | node-framework |
| --- | --- | --- | --- | --- |
| Rules of the agents | `AGENTS.md` | `AGENTS.md` | `AGENTS.md` | `AGENTS.md` |
| Pointers to the rules | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` |
| Hook before a commit | `.githooks/pre-commit` | `.githooks/pre-commit` | `.githooks/pre-commit` | `.githooks/pre-commit` |
| Hook before a push | `.githooks/pre-push` | `.githooks/pre-push` | `.githooks/pre-push` | `.githooks/pre-push` |
| Command that verifies everything | `composer.json` | `Makefile` `scripts/` | `xtask/` `.cargo/config.toml` | `package.json` `scripts/` |
| Settings of the checks | `phpstan.neon.dist` `.php-cs-fixer.dist.php` `phpunit.xml.dist` `psalm-taint.xml` `infection.json5` `stubs/` | `.golangci.yml` | `clippy.toml` `rustfmt.toml` `rust-toolchain.toml` | `eslint.config.ts` `tsconfig.json` `.prettierrc.json` `bunfig.toml` `tests/` |
| Strict rules that no linter has | `src/PHPStan/` `extension.neon` `fixtures/PHPStan/` | `internal/strictlint/` | `orbel-check/` | `eslint.config.ts` gap: `src/eslint/` to add, the rules that the projects share |
| CI | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` |
| CI: parity | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` |
| CI: mutation of the code | `.github/workflows/mutation.yml` | `.github/workflows/mutation.yml` | gap: no mutation test | gap: no mutation test |
| CI: duplicated code | `.github/jscpd/` | `.golangci.yml` | gap: no check of duplicated code | gap: no check of duplicated code |
| Release | `.github/workflows/release.yml` | `.github/workflows/release.yml` | `.github/workflows/release.yml` | `.github/workflows/release.yml` |
| Protection of the branches and tags | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` |
| Updates and pull requests | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` |
| Issues and logo | `.github/ISSUE_TEMPLATE/` `.github/art/` | `.github/ISSUE_TEMPLATE/` `.github/art/` | `.github/art/` gap: the issues follow the template of the organisation, no `.github/ISSUE_TEMPLATE/` here | `.github/art/` gap: the issues follow the template of the organisation, no `.github/ISSUE_TEMPLATE/` here |
| Documents | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` |
| Contribution guide | `CONTRIBUTING.md` | `CONTRIBUTING.md` | `CONTRIBUTING.md` | `CONTRIBUTING.md` |
| Architecture | `ARCHITECTURE.md` | `ARCHITECTURE.md` | gap: a part of AGENTS.md, `ARCHITECTURE.md` to write | gap: a part of AGENTS.md, `ARCHITECTURE.md` to write |
| Upgrade guide | `UPGRADE.md` | `UPGRADE.md` | gap: `UPGRADE.md` to write with the first breaking release | gap: `UPGRADE.md` to write with the first breaking release |
| Files of Git and the editors | `.gitignore` `.gitattributes` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` |
| Dependencies | `composer.json` idiom: a Composer library commits no lock | `go.mod` `go.sum` | `Cargo.toml` `Cargo.lock` `orbel/Cargo.toml` | `package.json` `bun.lock` |
| Application and life of a request | `src/Foundation/` | `orbel.go` `handler.go` `typed.go` `middleware.go` `accesslog.go` `requestid.go` | `orbel/src/lib.rs` `orbel/src/app.rs` `orbel/src/api.rs` `orbel/src/outgoing.rs` | `src/index.ts` `src/http/` |
| Server | `src/Foundation/WorkerRunner.php` idiom: FrankenPHP is the server | `serve.go` | `orbel/src/server.rs` | `src/server/` |
| Dependency container | `src/Container/` idiom: PHP frameworks autowire by PSR-11 | idiom: Go passes its dependencies to constructors | idiom: Rust passes its dependencies as values | idiom: the modules of JavaScript are passed to constructors |
| Input of a request | `src/Http/Input.php` | `input.go` `bind.go` `bind_scalar.go` `request.go` `nullable/` | `orbel/src/extract.rs` `orbel/src/extract/` `orbel/src/input.rs` `orbel/src/input/` `orbel/src/handler.rs` | `src/http/` |
| Answers and pages | `src/Http/` | `response.go` `returns.go` | `orbel/src/reply.rs` `orbel/src/page.rs` | `src/http/` |
| Headers, ETag and gzip | `src/Http/ETag.php` `src/Foundation/HttpSemantics.php` | `headers.go` `conditional.go` `write_lock.go` `match.go` `gzip.go` | `orbel/src/conditional.rs` `orbel/src/gzip.rs` | `src/headers/` |
| Errors, RFC 9457 | `src/Http/ProblemDetails.php` | `problem/` | `orbel/src/problem.rs` | `src/problem/` |
| Refusals of a business rule | gap: `src/Domain/` to add, its errors name no status | gap: a refusal names `problem/` | idiom: an enum of the project, whose status an exhaustive match of the interface layer chooses | gap: `src/domain/` to add, its errors name no status |
| Routing | `src/Routing/` | `router.go` `tree.go` `method.go` | `orbel/src/router.rs` `orbel/src/router/` | `src/routing/` |
| Versions of the API | `src/Routing/VersionPolicy.php` | `deprecation.go` | `orbel/src/version.rs` `orbel/src/deprecation.rs` | `src/http/` |
| Validation | `src/Validation/` | `internal/validation/` | `orbel/src/input.rs` | `src/validation/` |
| OpenAPI | `src/Routing/OpenApi.php` | `openapi.go` `jsonschema.go` | `orbel/src/openapi.rs` `orbel/src/openapi/` | `src/openapi/` |
| Page of the routes | `src/Foundation/ApiDocs.php` | `docs.go` `docs/` | `orbel/src/docs.rs` `orbel/src/docs/` | `src/docs/` |
| MCP | `src/Mcp/` | `mcp.go` `mcp_call.go` `internal/mcp/` | `orbel/src/mcp.rs` `orbel/src/mcp/` | `src/mcp/` |
| CORS | `src/Cors/` | `cors.go` | `orbel/src/middleware.rs` | `src/middleware/` |
| Limit of requests | `src/Throttle/` | `throttle.go` | `orbel/src/middleware/` | `src/middleware/` |
| Sessions | `src/Session/` | `session.go` `session_rotate.go` | `orbel/src/session.rs` `orbel/src/session/` `orbel/src/token.rs` | `src/sessions/` |
| Cache | `src/Cache/` | `cache/` | `orbel/src/cache.rs` `orbel/src/cache/` | `src/cache/` |
| Tables of the models | `src/Data/` | `store/` | `orbel/src/storage.rs` `orbel/src/storage/` | `src/store/` |
| Database and migrations | `src/Database/` gap: no deadline when the database does not answer at start; the foreign keys of SQLite stay off, and a migration that leaves rows without their parent row is not refused; two `orbel migrate` at once can apply a file twice. idiom: one PDO connection per worker, so no pool to limit | `database/` | `orbel/src/database.rs` | `src/database/` `src/postgres/` `src/mysql/` |
| Files and uploads | `src/Filesystem/` | `upload.go` `internal/atomicfile/` | `orbel/src/file.rs` `orbel/src/upload.rs` `orbel/src/upload/` | `src/files/` |
| Settings of the environment | `src/Config/` | `config/` `config.go` `config_database.go` | `orbel/src/config.rs` `orbel/src/config/` | `src/config/` |
| Trusted proxies | `src/Http/TrustedProxies.php` | `proxy.go` | `orbel/src/client.rs` | `src/config/` |
| Hosts of the API, `421` | `src/Foundation/Hosts.php` | `hosts.go` | `orbel/src/middleware/hosts.rs` | `src/server/listener.ts` |
| Log | `src/Log/` | `accesslog.go` idiom: log/slog of the standard library | `orbel/src/outgoing.rs` idiom: tracing | `src/config/` |
| Command orbel | `src/Console/` `bin/orbel` | `console/` `internal/noun/` `internal/jsonconv/` | `orbel-console/` | `src/console/` |
| Client of the tests | `src/Testing/` | `orbeltest/` | `orbel/src/testing.rs` `orbel/src/testing/` | `src/testing/` |
| Tests | `tests/` | `*_test.go` idiom: `go test` compiles a test with the package of its folder, whose private names it may use | `orbel/tests/` | `tests/` |
| Tests on database servers | gap: `tests/Servers/` moves to `server-tests/`, out of the tests that `orbel check` runs | `servers/` | `orbel/tests/databases.rs` | `servers/` |
