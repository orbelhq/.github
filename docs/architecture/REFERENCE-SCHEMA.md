# Reference schema of Orbel

Orbel is one framework, written once in each language: PHP, Go, Rust and Node.js (TypeScript). This page is the
canonical source of what the four versions share. Whoever knows one version, a person or an AI agent, finds the same
concept, under the same name, at the same place in another.

- This page says **what is the same and why something differs**.
- [parity/cores.md](../../parity/cores.md) and [parity/skeletons.md](../../parity/skeletons.md) say **which file holds
  each concept**; the CI of the eight repositories checks them.
- A change starts here, then reaches the four versions. A difference that this page does not explain is a drift to fix.

## Principles

1. **One approach, four idioms.** The concepts, their names, the folders, the HTTP behaviour, the settings and the
   commands are the same. Case, files, visibility and types follow the language. Never write PHP in Go.
2. **Explicit.** Everything the API serves is read from one file, `routes/api`. No discovery, no hidden registration.
3. **Few concepts.** An interface, an event or a second model exists only once a project has a use for it.
4. **The example is the generator.** `orbel make resource` writes the code that the example domain `users` shows.
5. **Proven.** The limits below are errors of the check of each version, never advice.

## A request

```text
request ─► middlewares ─► route ─► input checked ─► controller or handler ─► service ─► table
                                       422                    │                 │
response ◄── {"data": ...} or problem+json ◄──────────────────┘                 └─► model and its rules
```

| Step | The same everywhere |
| --- | --- |
| Entry points before the middlewares | `GET /health`, `GET /ready`; `GET /docs` and `GET /openapi.json` in debug only |
| Input | Checked before the handler: `400` unreadable, `413` too large, `415` not JSON, `422` with every wrong field |
| Success | `200`; `201` with `Location` only when the handler answers `Created`; `204` when it answers nothing |
| Body | `{"data": ...}`, with `meta` for a page |
| Error | `application/problem+json` (RFC 9457) |
| Unknown id | `404`, without a check in the handler |
| Database that cannot answer | `503`. With `Retry-After` when nothing changed: down, too many connections, a lock or a deadlock. Without it when the connection broke before the answer |
| Business refusal | `409`, thrown or returned by the model without naming HTTP |
| `If-Match` that no longer matches | `412`, compared by the core while the row is locked |

## Routing

**A route is a value**: a method, a path, a handler, then a short chain that says only what the types cannot say. A
domain returns one list of routes. A group is a prefix and its guards around a list: a guard is written once, and no
route inside can miss it.

```ts
return [
  route.get('/users').summary('List the users').query(ListParams).returns(pageOf(UserResponse)).handle(users.list),
  route.get('/users/{id:int}').summary('Show a user').returns(UserResponse).handle(users.show),
  route.group('/users/{id:int}').requireSession(sessions).routes((user) => [
    user.delete('').summary('Delete a user').handle(users.delete),
    user.post('/deactivate').summary('Deactivate a user').returns(UserResponse).handle(users.deactivate),
  ]),
];
```

| Rule | Behaviour in the four versions |
| --- | --- |
| Type of a parameter | In the path: `{name}` is text, `{id:int}` a positive integer, `{key:uuid}` a UUID. No type is guessed from a name. Rust writes `{id}`: the type of the handler says it |
| Value of a parameter | Decoded once, per segment. `/`, a control character, `.` and `..` are refused; so is `007` for an integer |
| Order | The path is resolved first, then the method: `405` with `Allow` when only the method is wrong |
| Precedence | A literal segment, then a parameter. Two parameters of different names or types at one place stop the start |
| Version | `/v1/users`, or `/users` with `Accept-Version: 1`. The header never changes a path that a route already matches |
| No version | `app.routes(...)` mounts routes at their own path, such as `/webhooks/stripe` |
| Slashes | One at the end is ignored; `//` is not collapsed |
| `HEAD`, `OPTIONS` | Answered by the core from the `GET` and from the routes of the path |
| Middlewares | On the application, a group or a route. The first declared is the outermost |
| Checked at start | A path declared twice or unreadable, a type of the path that the handler does not take, an unknown version |
| OpenAPI | Read from the routes: `operationId` from the method and the path, the guards as security schemes |

## The canonical tree of a project

A domain is one flat folder, with a file per role. A file whose role is empty does not exist.

```text
routes/api            the only file of routes: middlewares, one line per domain per version, seeds
<source>/users/
  routes              the list of the routes
  controller          reads the request, calls one use case, shapes the answer (handler in Go and Rust)
  params              the input, with its rules
  response            the output
  service             the use cases, over the table
  user                the model and its business rules
database/migrations/  SQL files, applied by `orbel migrate`
database/seeds/       rows for development, a file per domain
storage/              files written by the API: the SQLite database, cache, uploads
tests/feature/        tests that call the API as a client does
.env.example          every setting
```

| Place | PHP (PSR-4) | Go (`cmd/`, `internal/`) | Rust (Cargo) | Node.js (ESM) |
| --- | --- | --- | --- | --- |
| Routes of the API | `routes/api.php` | `routes/api.go` | `src/routes/api.rs` | `routes/api.ts` |
| Domain | `src/Users/` | `internal/users/` | `src/users.rs`, `src/users/` | `src/users/` |
| ↳ routes | `UserRoutes.php` | `routes.go` | `routes.rs` | `routes.ts` |
| ↳ entry | `UserController.php` | `handler.go` | `handlers.rs` | `controller.ts` |
| ↳ input | `CreateParams.php`, `UpdateParams.php`, `ListParams.php` | `params.go` | `params.rs` | `params.ts` |
| ↳ output | `UserResponse.php` | `response.go` | `response.rs` | `response.ts` |
| ↳ use cases | `UserService.php` | `service.go` | `service.rs` | `service.ts` |
| ↳ model | `User.php` | `user.go` | `user.rs` | `user.ts` |
| Seeds | `database/seeds/users.php` | `database/seeds/users.go` | `src/database/seeds/users.rs` | `database/seeds/users.ts` |
| Start of the API | `public/index.php` | `cmd/api/main.go` | `src/main.rs` | `src/main.ts` |
| Command `orbel` | `orbel` | `cmd/orbel/main.go` | `src/bin/orbel.rs` | `src/orbel.ts` |

## The vocabulary

| Role | Canonical name | PHP | Go | Rust | Node.js |
| --- | --- | --- | --- | --- | --- |
| Actions of a controller | `list`, `show`, `create`, `update`, `delete`, then the verbs of the domain | same | `List`, `Show`... | same | same |
| Use cases | `list`, `find`, `create`, `update`, `delete`, then the verbs of the domain | same | `List`, `Find`... | same | same |
| Input | `CreateParams`, `UpdateParams`, `ListParams` | same | same | same | same |
| Output | `UserResponse` | same | `users.Response` | same | same |
| Use cases of a domain | `UserService` | same | `users.Service` | same | same |
| Entry of a route | controller | `UserController` | `Handler` | free functions | `UserController` |

In Go, the package gives the noun: `users.Service`, not `users.UserService`.

## Roles: from the core to the project

| Concept | Core | In the project | Rule |
| --- | --- | --- | --- |
| Routing | routes, groups, versions, guards | `routes/api`, `routes` of a domain | Everything served is read there |
| Request and response | typed input, page, `Created`, problem | `controller`, `response` | The only files that know HTTP |
| Input | rules on the fields of a type | `params` | The type is the contract; the OpenAPI document and the MCP tools are read from it |
| Storage | the table of a model, in SQL: SQLite, PostgreSQL or MySQL | `service` | One engine, one code. A service opens its tables itself. A query of its own or the client of another API gets its own file |
| Refusals | refused, not found, taken: errors without a status | `user`, `service` | The core answers `409`, `404` and `422` |
| Events and outbox | none | none | A domain calls the service of another one. An outbox enters this page with the first need |
| Security | sessions, throttle, CORS, hosts, proxies, limits, headers | `routes/api`, `requireSession` on a group or a route | Safe by default; a project opens what it needs |
| Configuration | the settings read once at start | `.env` | A wrong value stops the start |

## Boundaries

A project is a modular monolith. The boundaries go between the roles and between the domains, not between folders.

| From | May use | Never |
| --- | --- | --- |
| `routes` | `controller`, `params`, `response`, `service` to build it | the storage |
| `controller` | `service`, `params`, `response`, the model it answers | the storage |
| `service` | `params`, the model, the storage, the service of another domain | HTTP, `controller`, `response` |
| `params`, model | themselves | every other role |
| `response` | the model | `service`, the storage |
| Another domain, seeds | the service, the params it takes and the model | `routes`, `controller`, `response` |
| `routes/api` | `routes` of each domain, the seeds | everything else |

Each version enforces it on the name of the file: PHPStan rules, `strictlint`, `orbel-check`, ESLint.

## Settings

The same names everywhere. A version that lacks one says so in "State" below.

| Setting | Default | Role |
| --- | --- | --- |
| `APP_NAME`, `APP_VERSION` | `Orbel API`, `1.0.0` | Title and version of the OpenAPI document |
| `APP_ENV`, `APP_DEBUG` | `production`, `false` | Debug counts in `local`, `development` and `testing` only |
| `APP_HOSTS` | none | Hosts that the API answers, `421` to another |
| `HOST`, `PORT` | `127.0.0.1`, `8000` | Address of the API |
| `LOG_LEVEL` | `info`, `debug` in `.env.example` | Lowest level logged |
| `DATABASE_URL` | `sqlite:storage/database.sqlite` | `sqlite:path`, `postgres://...`, `mysql://...` |
| `CACHE_PATH`, `UPLOAD_PATH` | folders of `storage/` | Where files are written |
| `SESSION_LIFETIME`, `SESSION_COOKIE` | `7200`, `false` | Sessions |
| `DATABASE_MAX_CONNECTIONS` | `25` | Open connections of a process; PHP opens one by worker, and does not read it |
| `TRUSTED_PROXIES` | none | Proxies whose `X-Forwarded-For` is read |

A limit of requests is code, in `routes/api`: `throttle(60 requests, 1 minute)`.

## Commands

`orbel <words>`, the same words in every project, `--json` for a program:
`about`, `ai install`, `cache clear`, `check`, `db seed`, `down`, `list`, `logs`, `make api`, `make migration`,
`make resource`, `mcp`, `migrate`, `migrate status`, `openapi`, `routes`, `serve`, `up`, `version deprecate`,
`version new`.

The answers of `--json` have the same keys:

| Command | Answer |
| --- | --- |
| `routes` | `{"routes": [{method, path, version, handler, summary, tool, input}]}`: `version` is `null` without one, `input` a JSON Schema |
| `list` | `{"version": "...", "commands": [{name, description}]}` |
| `make resource`, `make migration`, `version new`, `version deprecate` | `{"files": [...], "next": "..."}`; `make api` adds `skipped` and `refused` |
| `migrate status` | `{"migrations": [{name, applied_at}]}`: `applied_at` is `null` while pending |
| `about` | `database` is `sqlite`, `postgres` or `mysql` |

A line that is not written well exits with `2`, a failure with `1`. `db seed` runs in one transaction: all the rows or none.

A migration is applied by `orbel migrate`, never by the start of the API: several instances start at once, and a
deployment chooses when its tables change.

## Limits

Errors of the check, in the core and in the project, tests included. No exemption.

| Measure | Limit |
| --- | --- |
| Cyclomatic complexity of a function | 5 |
| Statements of a function | 12 |
| Lines of a function | 20 (a shorter one is welcome) |
| Nesting of blocks, closures included | 2 |
| Parameters of a function or a constructor | 3 |
| Lines of a file / characters of a line | 300 / 120 |
| `data`, `item`, `temp`, `helper`, `manager`, `util` in a name | 0 |

The receiver of Go, a leading `context.Context` and the `self` of Rust are not counted. *Clean Code* aims at two parameters
or fewer, avoids three and refuses more: past three, a type groups what goes together. Complexity, statements and lines of a
file are measures of the linters, not of the book.

## Allowed differences

Each one has its reason in the language or its official tools. Any other is a drift.

| Difference | Reason |
| --- | --- |
| Case of files and names | PSR-4 in PHP, exported names in Go, `snake_case` in Rust, `camelCase` in TypeScript |
| `users.rs` beside `users/` in Rust | The module style of the 2018 edition; Clippy refuses `mod.rs` |
| `src/routes/`, `src/database/seeds/` in Rust | Cargo compiles `src/` only |
| One class per file, so three params files, in PHP | PSR-4 |
| Handlers in Go and Rust, a controller in PHP and Node.js | `net/http` and Axum name them so; PHP and TypeScript group them in a class |
| Dependencies by the container in PHP, by hand elsewhere | PSR-11 autowiring is the idiom of PHP |
| Path, query and body in one tagged struct in Go | A handler of Go takes one input; its tags say where each field comes from |
| `public/index.php` | The web server runs this file |
| The output read from the handler in PHP, Go and Rust, given on the route in Node.js (`returns(schema)`) | TypeScript erases its types. PHP has no generics: `returns(UserResponse::class)` says what a `Page` or a `Created` holds |
| Refusals: exceptions in PHP and Node.js, errors in Go, an enum in Rust | The error model of each language |
| Go tests beside the code in the core | `go test` compiles them with their package |
| `table.update(id, params)` in PHP, Go and Node.js, `table.change(id, rule)` alone in Rust | Rust copies no field by its name at run time |
| A unique field: an attribute in PHP, a tag in Go, an option of the table in Node.js, the constraint alone in Rust | Where each language describes a model |
| An applied migration that changed stops `migrate` in Rust | sqlx compares its checksum |
| The size of a form in PHP is also that of `upload_max_filesize` and `post_max_size` | PHP reads the form before the code runs |
| No mutation test in Node.js | StrykerJS has no official runner for `bun test`, and running every test for each mutant takes days |
| `bun test` runs the tests of Node.js, and `servers/` those of its server and its databases on Node.js itself | Bun is the toolchain, Node.js runs the code |
| No Dockerfile in the PHP skeleton | The image is that of `orbel/capsule` |

## A minute to start

```bash
orbel new shop --lang=go         # php, go or node; Rust: clone orbelhq/rust
cd shop && orbel migrate         # the tables, in SQLite
orbel serve                      # http://localhost:8000/v1/users
orbel make resource Product name:string price:number
orbel migrate                    # the table of the products
orbel routes                     # the new routes, with their rules
orbel check                      # done when it passes
```

The types of a field: `string`, `integer`, `number`, `boolean`, `date`, `datetime`, `email`, `url` and `uuid`.

Then read `routes/api`, and follow one line down: `routes`, controller or handler, `service`, model.
An AI agent reads `AGENTS.md`, then the skill of its task in `.ai/skills/`.

## Compatibility

No project runs on Orbel yet, so the four cores follow this page by breaking what differs: the old name leaves with the
change, without an alias or a deprecated copy. The next release of the PHP and Go cores is therefore a major version, and
their upgrade guide lists each break. A skeleton is a starting point: a project already created from it changes nothing.

## State

What a version still misses is written here, never hidden. An entry leaves with the pull request that fixes it.

The four cores follow this page. So do the skeletons, that of Rust with the next release of its core on crates.io.

| Drift | Where | Fix |
| --- | --- | --- |
| The tests of a project run on SQLite only | Go, Rust | On the engine of `DATABASE_URL`, as PHP does |
| `Uploads` stores a file, without finding nor deleting it | PHP, Go | `locate` and `delete`, as in Rust and Node.js |
| A session starts without the name of its account, so all those of an account cannot end at once | PHP, Go | `start(account, values)` and `endAll(account)`, as in Rust and Node.js |
| Sessions in the database, for several instances of the API | PHP, Go | `DatabaseSessions`, as in Rust and Node.js |
| The revision 2026-07-28 of MCP | PHP, Go | Rust and Node.js speak it; the others speak those from 2024-11-05 to 2025-11-25 |
| Some processes that open a new SQLite file together fail with `database is locked` | PHP, Go, Rust | Ask again for the write-ahead log, as Node.js does |
