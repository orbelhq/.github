# Parity of the cores

The [reference schema](../docs/architecture/REFERENCE-SCHEMA.md) says what the versions share and why they differ.

One line per concept, one column per repository. `check.py` says how a cell is written. A new module enters here
first, with a `gap:` where a version does not have it yet.

| Concept | php-framework | go-framework | rust-framework | node-framework | kotlin-framework |
| --- | --- | --- | --- | --- | --- |
| Rules of the agents | `AGENTS.md` | `AGENTS.md` | `AGENTS.md` | `AGENTS.md` | `AGENTS.md` |
| Pointers to the rules | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` | `CLAUDE.md` `.github/copilot-instructions.md` `.cursor/rules/project.mdc` |
| Hook before a commit | `.githooks/pre-commit` | `.githooks/pre-commit` | `.githooks/pre-commit` | `.githooks/pre-commit` | `.githooks/pre-commit` |
| Hook before a push | `.githooks/pre-push` | `.githooks/pre-push` | `.githooks/pre-push` | `.githooks/pre-push` | `.githooks/pre-push` |
| Command that verifies everything | `composer.json` | `Makefile` `scripts/` | `xtask/` `.cargo/config.toml` | `package.json` `scripts/` | `gradlew` `gradlew.bat` `gradle/wrapper/` `build.gradle.kts` `settings.gradle.kts` `gradle.properties` `scripts/` |
| Settings of the checks | `phpstan.neon.dist` `.php-cs-fixer.dist.php` `phpunit.xml.dist` `psalm-taint.xml` `infection.json5` `stubs/` `php-cs-fixer.php` | `.golangci.yml` | `clippy.toml` `rustfmt.toml` `rust-toolchain.toml` | `eslint.config.ts` `tsconfig.json` `.prettierrc.json` `bunfig.toml` `tests/` | `.editorconfig` `gradle-plugin/check/src/main/resources/` |
| Strict rules that no linter has | `src/PHPStan/` `extension.neon` | `internal/strictlint/` | `orbel-check/` | `eslint.config.ts` `src/eslint/` | `gradle-plugin/` idiom: a project gets them from the Gradle plugin, which also lays out its folders |
| CI | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` | `.github/workflows/ci.yml` |
| CI: parity | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` | `.github/workflows/parity.yml` |
| CI: mutation of the code | `.github/workflows/mutation.yml` | `.github/workflows/mutation.yml` | `.github/workflows/mutation.yml` `.cargo/mutants.toml` | idiom: no mutation test, as StrykerJS has no official runner for `bun test`, and running every test for each mutant takes days | gap: no mutation test yet |
| CI: duplicated code | `.github/jscpd/` | `.golangci.yml` | `tools/jscpd/` | `tools/jscpd/` | `tools/jscpd/` |
| Release | `.github/workflows/release.yml` | `.github/workflows/release.yml` | `.github/workflows/release.yml` | `.github/workflows/release.yml` | `.github/workflows/release.yml` |
| Protection of the branches and tags | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` | `.github/rulesets/` `.github/CODEOWNERS` |
| Updates and pull requests | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` | `.github/dependabot.yml` `.github/pull_request_template.md` |
| Issues and logo | `.github/ISSUE_TEMPLATE/` `.github/art/` | `.github/ISSUE_TEMPLATE/` `.github/art/` | `.github/art/` gap: the issues follow the template of the organisation, no `.github/ISSUE_TEMPLATE/` here | `.github/art/` gap: the issues follow the template of the organisation, no `.github/ISSUE_TEMPLATE/` here | `.github/art/` gap: the issues follow the template of the organisation, no `.github/ISSUE_TEMPLATE/` here |
| Documents | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` | `README.md` `CHANGELOG.md` `RELEASES.md` `SECURITY.md` `LICENSE` |
| Contribution guide | `CONTRIBUTING.md` | `CONTRIBUTING.md` | `CONTRIBUTING.md` | `CONTRIBUTING.md` | `CONTRIBUTING.md` |
| Architecture | `ARCHITECTURE.md` | `ARCHITECTURE.md` | `ARCHITECTURE.md` | `ARCHITECTURE.md` | `ARCHITECTURE.md` |
| Upgrade guide | `UPGRADE.md` | `UPGRADE.md` | `UPGRADE.md` | `UPGRADE.md` | `UPGRADE.md` |
| Guide | idiom: on orbelhq.com, from the repository docs | idiom: on orbelhq.com, from the repository docs | gap: the `README.md` of orbelhq/rust, until it is on orbelhq.com | gap: `docs/guide.md`, until it is on orbelhq.com | idiom: on orbelhq.com, from the repository docs |
| Files of Git and the editors | `.gitignore` `.gitattributes` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.editorconfig` | `.gitignore` `.gitattributes` `.editorconfig` |
| Dependencies | `composer.json` idiom: a Composer library commits no lock | `go.mod` `go.sum` | `Cargo.toml` `Cargo.lock` `orbel/Cargo.toml` `orbel/build.rs` idiom: each database is a feature of the crate, and `build.rs` refuses a build without one | `package.json` `bun.lock` | `gradle/libs.versions.toml` `gradle/publishing.gradle.kts` idiom: Gradle pins exact versions in its catalog, without a lock |
| Application and life of a request | `src/Foundation/` | `orbel*.go` `handler.go` `accesslog.go` `requestid.go` `probes.go` | `orbel/src/lib.rs` `orbel/src/app.rs` `orbel/src/api.rs` `orbel/src/outgoing.rs` `orbel/src/health.rs` | `src/index.ts` `src/http/` | `src/main/kotlin/com/orbelhq/orbel/foundation/` |
| Server | `src/Foundation/WorkerRunner.php` idiom: FrankenPHP is the server | `serve.go` | `orbel/src/server.rs` | `src/foundation/` | `src/main/kotlin/com/orbelhq/orbel/foundation/Server.kt` `src/main/kotlin/com/orbelhq/orbel/foundation/Connection.kt` |
| Dependency container | `src/Container/` idiom: PHP frameworks autowire by PSR-11 | idiom: Go passes its dependencies to constructors | idiom: Rust passes its dependencies as values | idiom: the modules of JavaScript are passed to constructors | idiom: Kotlin passes its dependencies to constructors |
| Input of a request | `src/Validation/` `src/Foundation/InputReader.php` | `input.go` `body.go` `request.go` `nullable/` | `orbel/src/extract.rs` `orbel/src/extract/` `orbel/src/input.rs` `orbel/src/input/` `orbel/src/handler.rs` | `src/http/` | `src/main/kotlin/com/orbelhq/orbel/validation/` `src/main/kotlin/com/orbelhq/orbel/routing/Arguments.kt` |
| Answers and pages | `src/Http/` | `response.go` `output.go` | `orbel/src/reply.rs` `orbel/src/page.rs` `orbel/src/reply/` | `src/http/` | `src/main/kotlin/com/orbelhq/orbel/routing/Answers.kt` `src/main/kotlin/com/orbelhq/orbel/data/Page.kt` |
| Headers, ETag and gzip | `src/Http/ETag.php` `src/Foundation/HttpSemantics.php` | `headers.go` `conditional.go` `gzip.go` | `orbel/src/conditional.rs` `orbel/src/gzip.rs` `orbel/src/conditional/` | `src/headers/` | `src/main/kotlin/com/orbelhq/orbel/http/` |
| Errors, RFC 9457 | `src/Http/ProblemDetails.php` | `problem/` `failure*.go` | `orbel/src/problem.rs` | `src/problem/` | `src/main/kotlin/com/orbelhq/orbel/http/HttpProblem.kt` `src/main/kotlin/com/orbelhq/orbel/foundation/Problems.kt` |
| Refusals of a business rule | `src/Domain/` | `domain/` | `orbel/src/domain.rs` | `src/domain/` | `src/main/kotlin/com/orbelhq/orbel/domain/` |
| Routing | `src/Routing/` | `route.go` `path.go` `tree.go` | `orbel/src/router.rs` `orbel/src/router/` | `src/routing/` | `src/main/kotlin/com/orbelhq/orbel/routing/` |
| Versions of the API | `src/Routing/` `src/Http/Deprecation.php` | `version.go` | `orbel/src/version.rs` `orbel/src/deprecation.rs` | `src/http/` | `src/main/kotlin/com/orbelhq/orbel/routing/Mount.kt` `src/main/kotlin/com/orbelhq/orbel/http/Deprecation.kt` |
| Validation | `src/Validation/` | `internal/validation/` | `orbel/src/input.rs` | `src/validation/` | `src/main/kotlin/com/orbelhq/orbel/validation/` |
| OpenAPI | `src/Routing/OpenApi.php` | `openapi.go` `jsonschema.go` | `orbel/src/openapi.rs` `orbel/src/openapi/` | `src/routing/openapi.ts` | `src/main/kotlin/com/orbelhq/orbel/routing/OpenApi.kt` `src/main/kotlin/com/orbelhq/orbel/routing/OpenApiParts.kt` |
| Page of the routes | `src/Foundation/ApiDocs.php` | `docs.go` `docs/` | `orbel/src/docs.rs` `orbel/src/docs/` | `src/docs/` | gap: no page yet, only `GET /openapi.json` |
| MCP | `src/Mcp/` | `mcp.go` `mcp_call.go` `internal/mcp/` | `orbel/src/mcp.rs` `orbel/src/mcp/` | `src/mcp/` | gap: no MCP server yet |
| CORS | `src/Cors/` | `cors.go` | `orbel/src/middleware.rs` | `src/cors/` | `src/main/kotlin/com/orbelhq/orbel/cors/` |
| Limit of requests | `src/Throttle/` | `throttle*.go` | `orbel/src/middleware/` | `src/throttle/` | `src/main/kotlin/com/orbelhq/orbel/throttle/` |
| Sessions | `src/Session/` | `session.go` `session_rotate.go` `session_account.go` `session_store.go` | `orbel/src/session.rs` `orbel/src/session/` `orbel/src/token.rs` | `src/session/` | `src/main/kotlin/com/orbelhq/orbel/session/` |
| Cache | `src/Cache/` | `cache/` | `orbel/src/cache.rs` `orbel/src/cache/` | `src/cache/` | `src/main/kotlin/com/orbelhq/orbel/cache/` |
| JSON and dates | `src/Codec/` | `response.go` idiom: `encoding/json` and `time` are the codec, and what they lack is with the answers | `orbel/src/date_time.rs` idiom: `serde` and `time` are the codec | `src/http/reply.ts` idiom: `JSON` and `Date` are the codec | `src/main/kotlin/com/orbelhq/orbel/codec/` |
| Request sent twice, `Idempotency-Key` | `src/Idempotency/` | `idempotency.go` `idempotency_store.go` | `orbel/src/idempotency.rs` `orbel/src/idempotency/` | `src/idempotency/` | `src/main/kotlin/com/orbelhq/orbel/idempotency/` |
| Tables of the models | `src/Data/` | `store/` | `orbel/src/storage.rs` `orbel/src/storage/` | `src/data/` | `src/main/kotlin/com/orbelhq/orbel/data/` |
| Database and migrations | `src/Database/` idiom: one PDO connection per worker, so no pool to limit | `database/` | `orbel/src/database.rs` `orbel/src/database/` `orbel/src/date_time.rs` idiom: a file for each feature of Cargo; sqlx reads a date of each database its own way | `src/database/` `src/postgres/` `src/mysql/` | `src/main/kotlin/com/orbelhq/orbel/database/` |
| Background jobs | gap: no `src/Jobs/` yet | gap: no `jobs/` yet | gap: no `orbel/src/jobs.rs` nor `orbel/src/jobs/` yet | gap: no `src/jobs/` yet | gap: no `src/main/kotlin/com/orbelhq/orbel/jobs/` yet |
| Files and uploads | `src/Filesystem/` | `upload.go` `internal/atomicfile/` | `orbel/src/file.rs` `orbel/src/upload.rs` `orbel/src/upload/` | `src/filesystem/` | `src/main/kotlin/com/orbelhq/orbel/filesystem/` gap: no upload yet |
| Settings of the environment | `src/Config/` | `config/` `config.go` | `orbel/src/config.rs` `orbel/src/config/` | `src/config/` | `src/main/kotlin/com/orbelhq/orbel/config/` |
| Trusted proxies | `src/Http/TrustedProxies.php` | `proxy.go` | `orbel/src/client.rs` | `src/config/` | `src/main/kotlin/com/orbelhq/orbel/config/TrustedProxies.kt` |
| Hosts of the API, `421` | `src/Foundation/Hosts.php` | `hosts.go` | `orbel/src/middleware/hosts.rs` | `src/foundation/listener.ts` | `src/main/kotlin/com/orbelhq/orbel/foundation/Arrival.kt` |
| Log | `src/Log/` | `accesslog.go` idiom: log/slog of the standard library | `orbel/src/outgoing.rs` idiom: tracing | `src/log/` | `src/main/kotlin/com/orbelhq/orbel/log/` |
| Command orbel | `src/Console/` `bin/orbel` | `console/` `internal/noun/` | `orbel-console/` | `src/console/` | `src/main/kotlin/com/orbelhq/orbel/console/` `src/main/resources/` |
| Client of the tests | `src/Testing/` | `orbeltest/` | `orbel/src/testing.rs` `orbel/src/testing/` | `src/testing/` | `src/main/kotlin/com/orbelhq/orbel/testing/` |
| Tests | `tests/` | `*_test.go` idiom: `go test` compiles a test with the package of its folder, whose private names it may use | `orbel/tests/` | `tests/` | `src/test/` |
| Tests on database servers | `server-tests/` `tests/Contracts/` | `servers/` | `orbel/tests/databases.rs` | `servers/` | `src/test/kotlin/com/orbelhq/orbel/testing/Databases.kt` idiom: the same tests run again on each server, which an environment variable names |
