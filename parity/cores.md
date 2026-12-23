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
| Settings of the checks | `phpstan.neon.dist` `.php-cs-fixer.dist.php` `phpunit.xml.dist` `psalm-taint.xml` `infection.json5` `stubs/` gap: 3.0 keeps the rules of PHP-CS-Fixer in `php-cs-fixer.php`, which `orbel check` reads in every project | `.golangci.yml` | `clippy.toml` `rustfmt.toml` `rust-toolchain.toml` | `eslint.config.ts` `tsconfig.json` `.prettierrc.json` `bunfig.toml` `tests/` |
| Strict rules that no linter has | `src/PHPStan/` `extension.neon` gap: the fixtures of 3.0 are in `tests/Fixtures/PHPStan/`, those of 2.x in `fixtures/PHPStan/` | `internal/strictlint/` | `orbel-check/` | `eslint.config.ts` `src/eslint/` |
| CI | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` |
| CI: parity | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` |
| CI: mutation of the code | `.github/workflows/mutation.yml` | `.github/workflows/mutation.yml` | `.github/workflows/mutation.yml` `.cargo/mutants.toml` | idiom: no mutation test, as StrykerJS has no official runner for `bun test`, and running every test for each mutant takes days |
| CI: duplicated code | `.github/jscpd/` | `.golangci.yml` | `tools/jscpd/` | `tools/jscpd/` |
| Release | `.github/workflows/release.yml` | `.github/workflows/release.yml` | `.github/workflows/release.yml` | `.github/workflows/release.yml` |
| Protection of the branches and tags | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` |
| Updates and pull requests | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` |
| Issues and logo | `.github/ISSUE_TEMPLATE/` `.github/art/` | `.github/ISSUE_TEMPLATE/` `.github/art/` | `.github/art/` gap: the issues follow the template of the organisation, no `.github/ISSUE_TEMPLATE/` here | `.github/art/` gap: the issues follow the template of the organisation, no `.github/ISSUE_TEMPLATE/` here |
| Documents | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` |
| Contribution guide | `CONTRIBUTING.md` | `CONTRIBUTING.md` | `CONTRIBUTING.md` | `CONTRIBUTING.md` |
| Architecture | `ARCHITECTURE.md` | `ARCHITECTURE.md` | `ARCHITECTURE.md` | `ARCHITECTURE.md` |
| Upgrade guide | `UPGRADE.md` | `UPGRADE.md` | `UPGRADE.md` | `UPGRADE.md` |
| Files of Git and the editors | `.gitignore` `.gitattributes` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` |
| Dependencies | `composer.json` idiom: a Composer library commits no lock | `go.mod` `go.sum` | `Cargo.toml` `Cargo.lock` `orbel/Cargo.toml` | `package.json` `bun.lock` |
| Application and life of a request | `src/Foundation/` | `orbel.go` `handler.go` `accesslog.go` `requestid.go` gap: 2.0 adds `probes.go`, 1.x has `typed.go` and `middleware.go` | `orbel/src/lib.rs` `orbel/src/app.rs` `orbel/src/api.rs` `orbel/src/outgoing.rs` `orbel/src/health.rs` | `src/index.ts` `src/http/` |
| Server | `src/Foundation/WorkerRunner.php` idiom: FrankenPHP is the server | `serve.go` | `orbel/src/server.rs` | gap: `src/foundation/`, until 0.1.0-alpha.5 `src/server/` |
| Dependency container | `src/Container/` idiom: PHP frameworks autowire by PSR-11 | idiom: Go passes its dependencies to constructors | idiom: Rust passes its dependencies as values | idiom: the modules of JavaScript are passed to constructors |
| Input of a request | `src/Validation/` gap: 2.x reads it in `src/Http/Input.php` | `input.go` `request.go` `nullable/` gap: 2.0 adds `body.go`, 1.x has `bind.go` and `bind_scalar.go` | `orbel/src/extract.rs` `orbel/src/extract/` `orbel/src/input.rs` `orbel/src/input/` `orbel/src/handler.rs` | `src/http/` |
| Answers and pages | `src/Http/` | `response.go` gap: 2.0 adds `output.go`, 1.x has `returns.go`; 1.x and 2.0 add `file_response.go` and the empty lists, `emptylists*.go` | `orbel/src/reply.rs` `orbel/src/page.rs` gap: 0.1.0-alpha.7 adds the `202`, `orbel/src/reply/accepted.rs` | `src/http/` |
| Headers, ETag and gzip | `src/Http/ETag.php` `src/Foundation/HttpSemantics.php` | `headers.go` `conditional.go` `gzip.go` gap: 1.x has `write_lock.go` and `match.go` to remove | `orbel/src/conditional.rs` `orbel/src/gzip.rs` gap: 0.1.0-alpha.7 adds `orbel/src/conditional/tag.rs` | `src/headers/` |
| Errors, RFC 9457 | `src/Http/ProblemDetails.php` | `problem/` gap: 2.0 adds `failure.go` | `orbel/src/problem.rs` | `src/problem/` |
| Refusals of a business rule | `src/Domain/` | gap: 2.0 has `domain/`, 1.x has `failure/` | `orbel/src/domain.rs` | `src/domain/` |
| Routing | `src/Routing/` | `tree.go` gap: 2.0 adds `route.go` and `path.go`, 1.x has `router.go` and `method.go` | `orbel/src/router.rs` `orbel/src/router/` | `src/routing/` |
| Versions of the API | `src/Routing/` gap: 3.0 announces the end of one in `src/Routing/Deprecation.php`, 2.x in `src/Routing/VersionPolicy.php` | gap: 2.0 has `version.go`, 1.x `deprecation.go` | `orbel/src/version.rs` `orbel/src/deprecation.rs` | `src/http/` |
| Validation | `src/Validation/` | `internal/validation/` | `orbel/src/input.rs` | `src/validation/` |
| OpenAPI | `src/Routing/OpenApi.php` | `openapi.go` `jsonschema.go` gap: 1.x and 2.0 add `openapi_operation.go` | `orbel/src/openapi.rs` `orbel/src/openapi/` | `src/openapi/` |
| Page of the routes | `src/Foundation/ApiDocs.php` | `docs.go` `docs/` | `orbel/src/docs.rs` `orbel/src/docs/` | `src/docs/` |
| MCP | `src/Mcp/` | `mcp.go` `mcp_call.go` `internal/mcp/` | `orbel/src/mcp.rs` `orbel/src/mcp/` | `src/mcp/` |
| CORS | `src/Cors/` | `cors.go` | `orbel/src/middleware.rs` | gap: `src/cors/`, until 0.1.0-alpha.5 `src/middleware/` |
| Limit of requests | `src/Throttle/` | `throttle.go` | `orbel/src/middleware/` | gap: `src/throttle/`, until 0.1.0-alpha.5 `src/middleware/` |
| Sessions | `src/Session/` | `session.go` `session_rotate.go` gap: 2.0 adds `session_account.go` and `session_store.go`, for the sessions of an account and the store of several instances | `orbel/src/session.rs` `orbel/src/session/` `orbel/src/token.rs` | gap: `src/session/`, until 0.1.0-alpha.5 `src/sessions/` |
| Cache | `src/Cache/` | `cache/` | `orbel/src/cache.rs` `orbel/src/cache/` | `src/cache/` |
| JSON and dates | gap: 3.0 has them in `src/Codec/`, 2.x in `src/Http/` | `response.go` idiom: `encoding/json` and `time` are the codec, and what they lack is with the answers | `orbel/src/date_time.rs` idiom: `serde` and `time` are the codec | `src/http/reply.ts` idiom: `JSON` and `Date` are the codec |
| Request sent twice, `Idempotency-Key` | gap: 3.0 adds `src/Idempotency/`, experimental | gap: 2.0 adds `idempotency.go` and `idempotency_store.go` | gap: to add in `orbel/src/idempotency.rs` and `orbel/src/idempotency/` | `src/idempotency/` |
| Tables of the models | `src/Data/` | `store/` | `orbel/src/storage.rs` `orbel/src/storage/` | gap: `src/data/`, until 0.1.0-alpha.5 `src/store/` |
| Database and migrations | `src/Database/` idiom: one PDO connection per worker, so no pool to limit | `database/` | `orbel/src/database.rs` `orbel/src/date_time.rs` idiom: sqlx reads a date of each database its own way | `src/database/` `src/postgres/` `src/mysql/` |
| Files and uploads | `src/Filesystem/` | `upload.go` `internal/atomicfile/` gap: 1.x and 2.0 add `upload_files.go` | `orbel/src/file.rs` `orbel/src/upload.rs` `orbel/src/upload/` | gap: `src/filesystem/`, until 0.1.0-alpha.5 `src/files/` |
| Settings of the environment | `src/Config/` | `config/` `config.go` gap: `config_database.go` of 1.x to remove | `orbel/src/config.rs` `orbel/src/config/` | `src/config/` |
| Trusted proxies | `src/Http/TrustedProxies.php` | `proxy.go` | `orbel/src/client.rs` | `src/config/` |
| Hosts of the API, `421` | `src/Foundation/Hosts.php` | `hosts.go` | `orbel/src/middleware/hosts.rs` | gap: `src/foundation/listener.ts`, until 0.1.0-alpha.5 `src/server/listener.ts` |
| Log | `src/Log/` | `accesslog.go` idiom: log/slog of the standard library | `orbel/src/outgoing.rs` idiom: tracing | `src/config/` |
| Command orbel | `src/Console/` `bin/orbel` | `console/` `internal/noun/` gap: `internal/jsonconv/` of 1.x to remove | `orbel-console/` | `src/console/` |
| Client of the tests | `src/Testing/` | `orbeltest/` | `orbel/src/testing.rs` `orbel/src/testing/` | `src/testing/` |
| Tests | `tests/` | `*_test.go` idiom: `go test` compiles a test with the package of its folder, whose private names it may use | `orbel/tests/` | `tests/` |
| Tests on database servers | `server-tests/` gap: 3.0 runs the same tests on SQLite, from `tests/Contracts/` | `servers/` | `orbel/tests/databases.rs` | `servers/` |
