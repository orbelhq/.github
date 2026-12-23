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
| Type of a parameter | In the path: `{name}` is text, `{id:int}` a positive integer, `{key:uuid}` a UUID. No type is guessed from a name |
| Value of a parameter | Decoded once, per segment. `/`, a control character, `.` and `..` are refused; so is `007` for an integer |
| Order | The path is resolved first, then the method: `405` with `Allow` when only the method is wrong |
| Precedence | A literal segment, then a parameter. Two parameters of different names or types at one place stop the start |
| Version | `/v1/users`, or `/users` with `Accept-Version: 1`. The header never changes a path that a route already matches |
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
| Another domain, seeds | the service and the model | `controller`, `params`, `response` |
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
| `TRUSTED_PROXIES` | none | Proxies whose `X-Forwarded-For` is read |

A limit of requests is code, in `routes/api`: `throttle(60 requests, 1 minute)`.

## Commands

`orbel <words>`, the same words in every project, `--json` for a program:
`about`, `ai install`, `cache clear`, `check`, `db seed`, `down`, `list`, `logs`, `make api`, `make migration`,
`make resource`, `mcp`, `migrate`, `migrate status`, `openapi`, `routes`, `serve`, `up`, `version deprecate`,
`version new`.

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
| The output read from the handler in PHP, Go and Rust, given on the route in Node.js (`returns(schema)`) | TypeScript erases its types |
| Refusals: exceptions in PHP and Node.js, errors in Go, an enum in Rust | The error model of each language |
| Go tests beside the code in the core | `go test` compiles them with their package |

## A minute to start

```bash
orbel new shop --lang=go         # php, go or node; Rust: clone orbelhq/rust
cd shop && orbel migrate         # the tables, in SQLite
orbel serve                      # http://localhost:8000/v1/users
orbel make resource Product name:string price:float
orbel migrate                    # the table of the products
orbel routes                     # the new routes, with their rules
orbel check                      # done when it passes
```

Then read `routes/api`, and follow one line down: `routes`, controller or handler, `service`, model.
An AI agent reads `AGENTS.md`, then the skill of its task in `.ai/skills/`.

## Compatibility

No project runs on Orbel yet, so the four cores follow this page by breaking what differs: the old name leaves with the
change, without an alias or a deprecated copy. The next release of the PHP and Go cores is therefore a major version, and
their upgrade guide lists each break. A skeleton is a starting point: a project already created from it changes nothing.

## State

What a version still misses is written here, never hidden. An entry leaves with the pull request that fixes it.

### Every version

The core of Node.js has these fixes, except the transaction; its skeleton follows with the next release of the core.

| Drift | Fix |
| --- | --- |
| Domains in four layers and a façade | The flat folder of this page, in the example and in `make resource` |
| Routes registered one by one on a router, guards on a route only | Routes as values and groups, with the rules of "Routing" |
| `If-Match` compared outside the write | In the core, while the row is locked |
| Unique value checked before the write | A constraint of the table, answered with `422` |
| No transaction over several tables, except in Rust | `transaction`, before any outbox |
| No `deactivate` in the example, except in Rust | The business rule, refused twice with `409` |
| Rows in JSON files, chosen by `STORAGE_DRIVER` | One SQL engine, SQLite by default |
| Limits of 3 / 8 / 1 and 2 / 4 parameters | The limits of this page |

### PHP

| Drift | Fix |
| --- | --- |
| Two `orbel migrate` at once apply the same file | One at a time |
| `DELETE` with rules: documented in the query, read in the body | The query |
| Rules as text, parsed on each request; `Orbel\Http\Input` given to the service | `Params`: a class whose properties carry their rules, compiled once |
| The schema of an answer guessed from comments and a sample | `UserResponse` with typed properties |
| `index`, `store`, `destroy`, `change`, `UserResource` | The names of the vocabulary |
| `POST` answers `201` by itself | `Created` |
| `bootstrap/app.php`, `config/app.php`, `routes/v1.php` and their loaders | `routes/api.php` receives the application |
| Dispatcher, validator and reflection rebuilt on each request | Once per worker |
| `DB_*`; no `APP_VERSION`, `CACHE_PATH`, `UPLOAD_PATH`; `LOG_LEVEL` is `debug` | The settings of this page |
| Commands with `:`; `make:controller`, `make:middleware`, `make:command`, `make:test` | Words; `make resource` only |
| No `GET /ready` | To add |

### Go

| Drift | Fix |
| --- | --- |
| Rules inside a nested struct ignored in silence | Checked, with the path of the field |
| The configuration of the tests keeps the database of the environment | Built from nothing |
| OpenAPI says `201` for each `POST` and `204` for each `DELETE` | `Created` and `None`, read from the handler |
| `Handler.Get`, `Returns(example)` | `Show`; the example on the fields |
| Input bound by hand; no date and no nested struct | `encoding/json` |
| `orbel check` refuses `OrderItem` and generated files | Whole names only; generated files allowed |
| Generators for the former layouts | They leave |
| No refusal without HTTP, no `GET /ready` | To add |

### Rust

| Drift | Fix |
| --- | --- |
| A cached value of an older type is an error, a session of an older type a `500` | A miss, and `401` |
| `Accept-Version` hides `/docs` and `/openapi.json` | The path first |
| A tool call runs the middlewares twice; the API is built twice | Once |
| `Users`, `CreateUser` | `UserService`, `CreateParams` |
| Migrations applied at start, `SESSION_PATH` | `orbel migrate`; sessions in the folder of the cache |
| No `about`, `list`, `check`, `serve`, `up`, `down`, `logs`; no `DATABASE_MAX_CONNECTIONS` | To add |

### Node.js

| Drift | Fix |
| --- | --- |
| Tests run on Bun only, except those of the database servers | On Node.js too |
| No `DATABASE_MAX_CONNECTIONS` | To add |
