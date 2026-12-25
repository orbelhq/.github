# Reference schema of Orbel

Orbel is one framework, written once in each language: PHP, Go, Rust, Node.js (TypeScript) and Kotlin, then C#. This
page is the canonical source of what the versions share. Whoever knows one version, a person or an AI agent, finds the same
concept, under the same name, at the same place in another.

- This page says **what is the same and why something differs**.
- [parity/cores.md](../../parity/cores.md) and [parity/skeletons.md](../../parity/skeletons.md) say **which file holds
  each concept**; the CI of the ten repositories checks them.
- [LOG-FORMAT.md](LOG-FORMAT.md) says **what a line of the log holds**, and what it never holds.
- A change starts here, then reaches every version. A difference that this page does not explain is a drift to fix.

## Principles

1. **One approach, four idioms.** The concepts, their names, the folders, the HTTP behaviour, the settings and the
   commands are the same. Case, files, visibility and types follow the language. Never write PHP in Go.
2. **API first.** No HTML view, no template, no `views`, `web` or `ui` folder. What faces the client is called `http`.
3. **The source is the business.** Each folder of the source of a project is a domain. The start, the middlewares and the
   list of the domains live out of it, in `bootstrap`.
4. **Explicit.** Everything the API serves is read from one file, `bootstrap/routes`. No discovery, no hidden
   registration.
5. **Few concepts.** An interface, an event or a second model exists only once a project has a use for it.
6. **A new project is empty.** It answers `/health` and `/ready`. The examples stay out of it, in `examples/`, and the CI
   checks them as projects. `orbel make resource` writes the code that `examples/flat` shows.
7. **Proven.** The limits below are errors of the check of each version, never advice.

## A request

```text
request ─► middlewares ─► route ─► input checked ─► controller or handler ─► service ─► table
                                       422                    │                 │
response ◄── {"data": ...} or problem+json ◄──────────────────┘                 └─► model and its rules
```

| Step | The same everywhere |
| --- | --- |
| Entry points before the middlewares | `GET /health`, `GET /ready`; `GET /docs` and `GET /openapi.json` in debug only. Any other method answers `405` with `Allow` |
| Ready | `503` while the database, or what the project adds with `app.checks(pingQueue)`, does not answer. The server does not start without them |
| A method without a route | `405`, or `204` to `OPTIONS`, with `Allow`, and `Accept-Patch` when the path has a `PATCH` |
| Input | Checked before the handler: `400` unreadable, `413` too large, `415` not JSON or not UTF-8, `422` with every wrong field |
| Success | `200`; `201` with `Location` only when the handler answers `Created`; `204` when it answers nothing |
| Body | `{"data": ...}`, with `meta` for a page |
| Error | `application/problem+json` (RFC 9457) |
| Unknown id | `404`, without a check in the handler |
| Database that cannot answer | `503`. With `Retry-After` when nothing changed: down, too many connections, a lock or a deadlock. Without it when the connection broke before the answer |
| Business refusal | `409`, thrown or returned by the model without naming HTTP |
| `If-Match` that no longer matches | `412`, compared by the core while the row is locked |
| `If-Match` sent to a route that declares the check, whose handler compares nothing | `500`, logged: never a success |
| Empty text in a body | A value, that every rule of the field checks: `422`. Only `null` and a field left out are nothing. In a query string, `?name=` is nothing |
| Client that left before its answer | Logged at the debug level, never an error of the server |
| Instance of a problem | `urn:orbel:request:<id>`, the id of `X-Request-Id` |

### What a client may write

About 900 requests, sent to the four languages at once, give the same answer but for the differences listed under
[Allowed differences](#allowed-differences).

| Of the request | The same everywhere |
| --- | --- |
| A key repeated in the query | A list takes all the values, `?tags=a&tags=b`. Any other field takes the last one. An empty value counts for nothing, and `[]` in a name means nothing |
| A number of the query | Written as in JSON: `7`, `-1.5`, `1e3`. Not `+1`, `01`, `.5`, nor with a space. An integer has no fraction and fits in 64 bits |
| A boolean of the query | `true` or `false`, nothing else |
| `page` and `per_page` | From 1 to 1000000000, and from 1 to 100. Any other answers `400`, before the fields of the query are read |
| A body | `400` when it is not JSON, holds a byte that is not UTF-8 or half a character, or is not an object. `[]` is no object, and `{"0": "a"}` no list |
| A text | `422` with a NUL character |
| An email address | A domain with a dot, without a name nor quotes: neither `ada@localhost` nor `Ada <ada@example.com>` |
| A parameter of the path | `404` when, once decoded, it is `.` or `..`, or holds `/`, `\` or a control character |
| `Host` | `421` when it is not one of the API, `400` when it is malformed or sent twice |
| An entry point | A slash at its end counts for nothing: `/health/` is `/health` |
| `Accept-Version: 1` on `/users` | Finds `/v1/users`, and the `Location` of what is created is `/v1/users/7` |
| `POST /mcp` | `-32700` when the body is not JSON; `-32600` when the `id` is neither a text nor an integer. A wrong argument is a result with `isError`, which the agent reads |
| `GET /openapi.json` | OpenAPI 3.1.0, the scheme `Session`, the schema `PageMeta`, no tags |

### What the core leaves out, on purpose

Each one is a choice, the same in every version. A project that needs one writes it in a middleware or a handler.

| Of HTTP | Choice | Reason |
| --- | --- | --- |
| `406 Not Acceptable` | Never answered: `Accept` is not read | There is one representation, JSON. RFC 9110 §12.4.1 lets a server send it whatever `Accept` says |
| `Last-Modified`, `If-Modified-Since` | Not sent, not read | `ETag` says more: a date is precise to the second, and two changes in one second would look the same |
| `Accept-Language` | Not read: the messages are in English | A client shows its own text, from the `type` of a problem and the names of the wrong fields |
| `Link` of a page (`first`, `prev`, `next`, `last`) | Not sent | `meta` already gives `page` and `last_page`, and a client keeps its filters in the address that it builds. `Link` only announces the end of a version |
| `PATCH` | `application/json` alone: the fields sent change, and `null` clears one that takes it. `application/merge-patch+json` and `application/json-patch+json` answer `415` with `Accept-Patch: application/json` | The body is checked by the rules of the route, field by field, which is less than what the two formats promise |
| Strong `ETag` of an aggregate | Its version alone | It is what a write compares. A release that writes other JSON for the same version keeps the tag: a client that revalidates gets `304` until the next change |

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

| Rule | Behaviour in the versions |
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

```text
bootstrap/
  app                 what every domain shares: middlewares, limits, the status of the errors, as typed code
  routes              one line per domain, per version
  middleware/         the technical middlewares of the project, when it has some
<source>/             the domains, and nothing else: empty in a new project
database/migrations/  SQL files, applied by `orbel migrate`
database/seeds/       rows for development, a file per domain, added by `orbel db seed`
storage/              files written by the API: the SQLite database, cache, uploads
tests/unit/           tests of the rules, without HTTP nor a database
tests/feature/        tests that call the API as a client does
Dockerfile            the image of development and of production
compose.yaml          the API, and its database when it needs a server
.env.example          every setting
```

There is no `config` folder. What changes with the server is an environment variable, read and checked at start into typed
objects of the core. What does not is typed code, in `bootstrap/app`. A setting of one domain is a read-only object that its
domain receives; no function reads a setting by its name from anywhere.

### A domain, flat: the default

One folder, with a file per role. A file whose role is empty does not exist.

```text
<source>/users/
  routes              the list of the routes
  controller          reads the request, calls one use case, shapes the answer (handler in Go and Rust)
  params              the input, with its rules
  response            the output
  service             the use cases, over the table
  user                the model and its business rules
  jobs                the work that runs later, each job by its name
```

### A domain, in layers: when its rules weigh more than its storage

```text
<source>/orders/
  domain/             entities, values, errors and ports: nothing of Orbel, of a database or of HTTP
  application/        the use cases, one each: no HTTP and no storage
  infrastructure/     the adapters of the ports: SQL, the clients of other APIs; and the jobs, which call a use case
  http/               the routes, the controller, the params and the responses
  module              binds each port to its adapter, gives the errors a status, declares the routes and the jobs
  service             only when another domain calls this one: the use cases that it may call, ready to use
```

Both forms live side by side in a project, and the check of each version holds both. The layers have these four names
everywhere. The routes, the params and the responses of a domain stay in it, whatever its form.

### In each language

| Place | PHP (PSR-4) | Go (`cmd/`, `internal/`) | Rust (Cargo) | Node.js (ESM) | Kotlin (Gradle) | C# (.NET) |
| --- | --- | --- | --- | --- | --- | --- |
| Start of the API | `public/index.php` | `cmd/api/main.go` | `src/main.rs` | `src/main.ts` | `src/main/kotlin/Main.kt` | `Program.cs` |
| What every domain shares | `bootstrap/app.php` | `bootstrap/app.go` | `src/bootstrap/app.rs` | `bootstrap/app.ts` | `bootstrap/App.kt` | `bootstrap/App.cs` |
| The list of the domains | `bootstrap/routes.php` | `bootstrap/routes.go` | `src/bootstrap/routes.rs` | `bootstrap/routes.ts` | `bootstrap/Routes.kt` | `bootstrap/Routes.cs` |
| Domain | `src/Users/` | `internal/users/` | `src/users.rs`, `src/users/` | `src/users/` | `users/` under its package | `src/Users/` |
| ↳ routes | `UserRoutes.php` | `routes.go` | `routes.rs` | `user.routes.ts` | `UserRoutes.kt` | `UserRoutes.cs` |
| ↳ entry | `UserController.php` | `handler.go` | `handlers.rs` | `user.controller.ts` | `UserController.kt` | `UserController.cs` |
| ↳ input | `CreateUserParams.php`, one file each | `params.go` | `params.rs` | `user.params.ts` | `UserParams.kt` | `CreateUserParams.cs`, one file each |
| ↳ output | `UserResponse.php` | `response.go` | `response.rs` | `user.response.ts` | `UserResponse.kt` | `UserResponse.cs` |
| ↳ use cases | `UserService.php` | `service.go` | `service.rs` | `user.service.ts` | `UserService.kt` | `UserService.cs` |
| ↳ model | `User.php` | `user.go` | `user.rs` | `user.ts` | `User.kt` | `User.cs` |
| ↳ jobs | `UserJobs.php` | `jobs.go` | `jobs.rs` | `user.jobs.ts` | `UserJobs.kt` | `UserJobs.cs` |
| Layers | `Domain/`, `Application/`, `Infrastructure/`, `Http/` | `domain/`, `application/`, `infrastructure/`, `http/` | the same, in lower case | the same, in lower case | the same, in lower case | as in PHP |
| Migrations | `database/migrations/` | `database/migrations/` | `src/database/migrations/` | `database/migrations/` | `database/migrations/` | `database/migrations/` |
| Seeds | `database/seeds/0001_users.php` | `database/seeds/users.go` | `src/database/seeds/users.rs` | `database/seeds/0001_users.ts` | `database/seeds/Users.kt` | `database/seeds/Users.cs` |
| Command `orbel` | `orbel` | `cmd/orbel/main.go` | `src/bin/orbel.rs` | `src/orbel.ts` | `orbel` | `orbel` |

C# is not written yet: its column says where it starts from.

## The tree of a core

One level of modules, with a declared graph and no cycle. The modules have the same names in every version; the case and the
visibility follow the language. The unit tests and `ARCHITECTURE.md` name the same modules as the source.

| Module | Holds | Never uses |
| --- | --- | --- |
| `Foundation` | The start, the life of a request, the worker. It alone wires the others | |
| `Http` | What the RFCs define: `ETag`, `Precondition`, `ProblemDetails`, `Created`, `Deprecation` | the database |
| `Routing` | Routes as values, their tree, the OpenAPI document | |
| `Validation` | The rules of an input | `Http` |
| `Codec` | JSON and dates, in PHP; the standard library or `serde` is the codec of the others | every other module |
| `Data`, called `store` in Go | Models, tables, `Page`, `PageRequest` | `Http` |
| `Database` | The connection, transactions, migrations | `Http` |
| `Domain` | The refusals of a business rule, without a status | every other module |
| `Idempotency` | The answer of a request that is sent twice, kept in the transaction of the write | |
| `Jobs` | The jobs recorded in the database, and the worker that runs them | `Http` |
| `Cache`, `Session`, `Throttle`, `Cors` | One concern each | |
| `Container`, `Config`, `Log`, `Filesystem`, `Mcp` | One concern each | |
| `Console` | The command `orbel`, its check and its generators, whose files are `Templates` | |
| `PHPStan`, or the linter of the language | The rules that no linter has | |
| `Testing` | The client of the tests | |

In Go and Rust, a module may be a file of the package or of the crate rather than a folder: `ARCHITECTURE.md` names the files
of each one, and Go declares which package uses which in `graph_test.go`.

A module is never called `utils`, `helpers` or `common`: its name says what it holds.

## The vocabulary

| Role | Canonical name | PHP | Go | Rust | Node.js |
| --- | --- | --- | --- | --- | --- |
| Actions of a controller | `list`, `show`, `create`, `update`, `delete`, then the verbs of the domain | same | `List`, `Show`... | same | same |
| Use cases | `list`, `find`, `create`, `update`, `delete`, then the verbs of the domain | same | `List`, `Find`... | same | same |
| Input | `CreateUserParams`, `UpdateUserParams`, `ListUsersParams` | same | `users.CreateParams` | `users::CreateParams` | same |
| Output | `UserResponse` | same | `users.Response` | same | same |
| Use cases of a domain | `UserService` | same | `users.Service` | same | same |
| Entry of a route | controller | `UserController` | `Handler` | free functions | `UserController` |

In Go, the package gives the noun: `users.Service`, not `users.UserService`.

## Roles: from the core to the project

| Concept | Core | In the project | Rule |
| --- | --- | --- | --- |
| Routing | routes, groups, versions, guards | `bootstrap/routes`, `routes` of a domain | Everything served is read there |
| Request and response | typed input, page, `Created`, problem | `controller`, `response` | The only files that know HTTP |
| Input | rules on the fields of a type | `params` | The type is the contract; the OpenAPI document and the MCP tools are read from it |
| Storage | the table of a model, in SQL: SQLite, PostgreSQL or MySQL | `service` | One engine, one code. A service opens its tables itself. A query of its own or the client of another API gets its own file |
| ORM | none; the connection of the open transaction | `service`, or `infrastructure` | The choice of the project. See [The ORM of a project](#the-orm-of-a-project) |
| Refusals | refused, not found, taken: errors without a status | `user`, `service` | The core answers `409`, `404` and `422` |
| Errors of a pure domain | `app.problems`: an error of the project, its status, `type` and `title` | `bootstrap/app`, or the module of the domain | The domain imports nothing of Orbel. In Go, a type (`ProblemOf`) or one error (`ProblemIs`) |
| Version of an aggregate | `Precondition.version`, `Response.etag`; the version itself for a use case that compares it, `IfMatchVersion` in Go | `controller` | Strong comparison: `412`, or `428` when the route requires `If-Match` |
| Request sent twice | `route.idempotent()`, experimental | `routes` | The key belongs to a client, a method and a path. `400` without it, `409` while the first one runs, with what is left of its lease in `Retry-After`, `422` with another body. A second answer says `Idempotent-Replayed: true`. The start fails without its table |
| Work that runs later | `enqueue`, `enqueueAt`, `cancel`, `reschedule`, `schedule`, `app.jobs(...)`, the worker | `jobs`; `service` enqueues; `bootstrap/routes` declares | Recorded in the transaction of the data that asks for it. See [Background jobs](#background-jobs) |
| Events | none | none | A domain calls the service of another one. What must follow a write, even after a failure, is a job |
| Security | sessions, throttle, CORS, hosts, proxies, limits, headers | `bootstrap/app`, `requireSession` on a group or a route | Safe by default; a project opens what it needs |
| Configuration | the settings read once at start, and the variables that a project adds | `.env`; the module reads those of its adapters | A wrong value stops the start |
| Dependencies | the constructors; in PHP, `app.services` and a container behind it | `bootstrap/app`, or the module of the domain | A class receives what it uses, and never looks it up. A missing port stops the build, or the worker in PHP |

## Boundaries

A project is a modular monolith. The boundaries go between the roles and between the domains, not between folders.

| From | May use | Never |
| --- | --- | --- |
| `routes` | `controller`, `params`, `response`, `service` to build it | the storage |
| `controller` | `service`, `params`, `response`, the model it answers | the storage |
| `service` | `params`, the model, the storage, the service of another domain | HTTP, `controller`, `response` |
| `jobs` | `service`, `params`, the model | the storage, HTTP, `controller`, `response` |
| `params`, model | themselves | every other role |
| `response` | the model | `service`, the storage |
| Another domain, seeds | the service, the params it takes and the model | `routes`, `controller`, `response`, `jobs` |
| `bootstrap/routes` | `routes` and `jobs`, or the module, of each domain | everything else |
| `bootstrap/app` | the core, `bootstrap/middleware`, the errors of the domains, and in Go and Rust the seeds, with the migrations in Rust | their `routes`, the storage |
| `bootstrap/middleware` | HTTP and the core | the storage, a domain beside its routes or its module |

In a domain in layers:

| From | May use | Never |
| --- | --- | --- |
| `domain` | itself and the values of the language | Orbel, a library, the storage, HTTP, every other layer |
| `application` | `domain` | `infrastructure`, `http`, the storage, HTTP |
| `infrastructure` | `domain`, `application`, the storage, the clients of other APIs, the `service` of another domain | `http` |
| `http` | `application`, `domain` | `infrastructure`, the storage |
| the module | every layer of its domain, the `service` of another domain | everything else of another domain |
| `service` | every layer of its domain but `http` | `http`, everything of another domain but its `service` |

A domain calls another one through its `service`, whatever the form of the two. A flat domain names it in the constructor
of its own service. In a domain in layers, a use case asks for a port, whose adapter calls that service. The `routes` or
the module builds it, `customers.NewService(app.Storage())` in Go; in PHP, the container gives `CustomerService`.

PHP lists the namespaces of the first line in `orbel.pure` of `phpstan.neon.dist`, as a namespace may have any name. In the
other versions the folder `domain` says it, so there is nothing to set.

Each version enforces it on the name of the file: PHPStan rules, `strictlint`, `orbel-check`, ESLint.

## Background jobs

A job is work that runs after the answer, now or at a later time, in another process: send a receipt, call another API. It
is a row of the database of the project, and nothing else has to be installed.

### What is guaranteed

| Guarantee | Meaning |
| --- | --- |
| Recorded with its data | `enqueue` writes in the open transaction: the data and the job are both kept, or neither is. Without an open transaction, the job is recorded alone |
| Not lost | Once its transaction is committed, a job stays in the table until it succeeds or a person deletes it. A crash of the API or of the worker loses none; the database keeps it as safely as any other row |
| Run at least once, so **maybe twice** | A worker that stops after the work and before it deletes the row leaves a job that runs again. So does a job longer than its lease, and its two runs may then overlap |
| Not before its time | It starts at its time or later, once a worker is free. Without load, less than 500 ms later: a worker waits for a job, the database answers at once, and `JOB_POLL_INTERVAL` is at its default or under |

A handler must therefore give the same result when it runs twice. It receives the id of the job, the same at each attempt:
it stores that id under a unique constraint in the transaction of its own write, or sends it as the idempotency key of the
API that it calls. The core opens no transaction around a handler, unless the handler asks for
[one that also ends the job](#the-effect-and-the-end-in-one-transaction).

A priority says which job a worker takes first, not which one ends first. No other order is guaranteed between two jobs,
and no time by which a job is done.

### Names

| Concept | Name |
| --- | --- |
| Module | `Jobs` |
| Tables | `orbel_jobs`, `orbel_job_schedules`, `orbel_job_workers` |
| Name of a job | The domain, a dot, the verb, in `snake_case`: `orders.send_receipt`, 100 characters at most. It is stored, so it is the same text in every language |
| Record a job | `enqueue(name, payload)`, `enqueue(name, payload, options)`, or `enqueueAt(name, payload, time)`, which is `enqueue` with the option `at` alone; the case follows the language |
| Change a job that waits | `cancel(name, key)`, `reschedule(name, key, time)` |
| End a job with its effect | `job.complete(work)`, in its handler |
| Declare a regular job | `schedule(name, cron, options)`, in the `jobs` of the domain |
| Declare the jobs | `app.jobs(...)` in `bootstrap/routes`, a line per domain, beside its routes: its handlers and its schedules. A name declared twice stops the start |
| Run them | the worker, `orbel jobs work` |

The options of `enqueue`, all of them optional:

| Option | Default | Meaning |
| --- | --- | --- |
| `at` | now | The time before which the job does not start |
| `key` | none | Its [unique key](#a-unique-key): 1 to 200 characters among the letters and digits of ASCII and `.`, `_`, `:`, `/`, `-` |
| `priority` | `normal` | `high`, `normal` or `low` |
| `max_attempts` | `JOB_MAX_ATTEMPTS` | Attempts before it is `failed`, from 1 |
| `retry_wait` | 30 seconds | The wait after its first failure, that doubles after each other one: from 1 second to 1 hour |
| `lease` | `JOB_LEASE` | The time that a worker holds it for an attempt, from 1 second |
| `expires_at` | none | The time from which no attempt starts |

`enqueue` writes the values in the row, defaults included: a setting that changes later does not touch a job already
recorded. It refuses, as an error of the program and before it writes, a name that is not declared, a payload over 65535
bytes, an option out of its bounds, and an `expires_at` that is not after `at`. A payload holds ids rather than copies of
the data, and never a secret: it is stored in clear. So is a key.

`enqueue` answers the `id` of the job, its `state`, and `created`: `false` when a job with the same key was already there.

In a domain in layers, a use case asks for a port, whose adapter enqueues.

### The tables

One migration of the project creates the three. A project that declares a job does not start without them, and one that
declares none does not need them.

`orbel_jobs` holds the jobs:

| Column | SQLite | PostgreSQL | MySQL | Holds |
| --- | --- | --- | --- | --- |
| `id` | `TEXT` | `CHAR(36)` | `CHAR(36)` | Primary key: a UUID given by the core, never used again |
| `name` | `TEXT` | `VARCHAR(100)` | `VARCHAR(100)` | The name of the job |
| `payload` | `TEXT` | `TEXT` | `TEXT` | A JSON object in UTF-8, 65535 bytes at most, the limit of `TEXT` in MySQL |
| `unique_key` | `TEXT` | `VARCHAR(200)` | `VARCHAR(200) CHARACTER SET ascii COLLATE ascii_bin` | Its key, `NULL` without one. The collation makes MySQL tell `a` from `A`, as the two others do |
| `state` | `TEXT` | `VARCHAR(10)` | `VARCHAR(10)` | `queued`, `running` or `failed` |
| `priority` | `INTEGER` | `SMALLINT` | `SMALLINT` | `1` for `high`, `2` for `normal`, `3` for `low` |
| `attempts` | `INTEGER` | `INTEGER` | `INTEGER` | Times that a worker took it, `0` at first |
| `max_attempts` | `INTEGER` | `INTEGER` | `INTEGER` | Attempts before it is `failed` |
| `retry_wait_ms` | `INTEGER` | `BIGINT` | `BIGINT` | The wait after its first failure, in milliseconds |
| `lease_ms` | `INTEGER` | `BIGINT` | `BIGINT` | How long a worker holds it, in milliseconds |
| `expires_at` | `INTEGER` | `BIGINT` | `BIGINT` | The time from which no attempt starts, `NULL` without one |
| `available_at` | `INTEGER` | `BIGINT` | `BIGINT` | When a worker may take it: its time, its next attempt or the end of its lease. `NULL` when `failed` |
| `lease_id` | `TEXT` | `CHAR(36)` | `CHAR(36)` | A new UUID at each attempt, that says which worker holds it. `NULL` unless `running` |
| `last_error` | `TEXT` | `TEXT` | `TEXT` | The message of the last failure, without its trace nor a NUL character, cut at 2000 characters. `NULL` before one |
| `created_at` | `INTEGER` | `BIGINT` | `BIGINT` | When it was recorded |

Every column but `unique_key`, `expires_at`, `available_at`, `lease_id` and `last_error` is `NOT NULL`. It has two indexes:

- `(priority, available_at, id)` finds the next job of each priority; the failed ones, whose `available_at` is `NULL`,
  never slow it down.
- `(name, unique_key)`, unique, holds one job by key. The three databases let any number of rows have a `NULL` key.

`orbel_job_schedules` holds a row for each [regular job](#regular-jobs), all of its columns `NOT NULL`:

| Column | SQLite | PostgreSQL | MySQL | Holds |
| --- | --- | --- | --- | --- |
| `name` | `TEXT` | `VARCHAR(100)` | `VARCHAR(100)` | Primary key: the name of the job |
| `cron` | `TEXT` | `VARCHAR(200)` | `VARCHAR(200)` | The expression that gave `next_at` |
| `time_zone` | `TEXT` | `VARCHAR(100)` | `VARCHAR(100)` | The time zone that gave `next_at` |
| `next_at` | `INTEGER` | `BIGINT` | `BIGINT` | The time of the next run |

`orbel_job_workers` holds a row for each [worker](#the-signs-of-life), all of its columns `NOT NULL`:

| Column | SQLite | PostgreSQL | MySQL | Holds |
| --- | --- | --- | --- | --- |
| `id` | `TEXT` | `CHAR(36)` | `CHAR(36)` | Primary key: a UUID that the worker takes when it starts |
| `started_at` | `INTEGER` | `BIGINT` | `BIGINT` | When it started |
| `seen_at` | `INTEGER` | `BIGINT` | `BIGINT` | Its last sign of life |
| `expected_by` | `INTEGER` | `BIGINT` | `BIGINT` | When its next sign of life is due at the latest |

A time is a whole number of milliseconds since 1970 in UTC. "Now" is the clock of the database, so that two servers whose
clocks differ agree on a lease.

### The states

```text
enqueue ─► queued ─► running ─► the row is deleted: done
             ▲          │
             ├──────────┤ failure or end of the lease, attempts left
             │          ▼
             └─────── failed      no attempt left, or expired
          orbel jobs retry
```

| From | To | When | What changes |
| --- | --- | --- | --- |
| none | `queued` | `enqueue`, or the time of a regular job | `attempts` is `0`, `available_at` is now or the time asked for |
| `queued` | `queued` | `reschedule` | `available_at` is the time asked for |
| `queued` | deleted | `cancel` | A log line at the `info` level says it |
| `queued`, or `running` whose lease ended | `running` | A worker takes it | `attempts` + 1, a new `lease_id`, `available_at` is now + `lease_ms` |
| `running` | deleted | The handler succeeds, or `job.complete` commits | A log line at the `info` level says it: the table keeps no history |
| `running` | `queued` | The handler fails, attempts left, and the next one starts before `expires_at` | `last_error`, no `lease_id`, `available_at` is now + the wait below |
| `running` | `failed` | The handler fails, or the lease ended, with `attempts` at `max_attempts` or over | `last_error`, no `lease_id`, `available_at` is `NULL`. Logged as an error |
| `queued` or `running` | `failed` | The job expired: a worker finds it at `expires_at` or after, or its next attempt would start then | The same; `last_error` is `the job expired`, after the message of the handler when it has just failed |
| `failed` | `queued` | `orbel jobs retry` | `attempts` is `0`, `available_at` is now, `expires_at` is `NULL`: the person who asks wants it to run |

### A unique key

A key belongs to a name: `orders.send_receipt` and `orders.cancel_unpaid` may both use `order:42`. A job holds its key as
long as its row exists, `running` and `failed` included; once it succeeds or is deleted, the key is free.

- `enqueue` with a key already held records nothing and changes nothing: neither the payload, nor the time, nor another
  option. It answers the `id` and the `state` of the job that is there, and `created` is `false`. The program thus sees a
  `failed` job that holds its key.
- `cancel` deletes a job that waits, and `reschedule` gives it another time, now when that time is past. A job that waits
  for its next attempt is waiting too, and keeps its `attempts`.
- The three write in the open transaction, as any `enqueue`: a rollback undoes them.

`cancel` and `reschedule` answer a value, never an error, and change nothing unless it is the first one:

| Answer | Meaning |
| --- | --- |
| `cancelled`, `rescheduled` | It was `queued`, and it is done |
| `running` | It has already started: it goes on, and may run again if it fails |
| `failed` | It has no attempt left: `orbel jobs retry` or `orbel jobs delete` decides |
| `not_found` | No job holds this key: never recorded, already succeeded, or deleted |
| `expires_first` | For `reschedule` alone: the time asked for is not before its `expires_at` |

The state answered is the one that decided, whatever a worker does meanwhile: [each database](#on-each-database) has its
way to hold the row.

### Retries

- The wait after failure number `n` is `retry_wait × 2^(n-1)`, one hour at most. By default: 30 s, 1 min, 2 min, 4 min...
  With the 10 attempts by default, a job outlives an outage of about three hours before it is `failed`.
- `expires_at` stops no handler: an attempt that started before it goes on, and may succeed after it.
- An attempt counts when the worker takes the job, not when it ends: a job that kills its worker each time ends up
  `failed` as well, with `the lease ended` as its `last_error`.
- A name that the worker does not know, or a payload that its handler cannot read, is a failure like another. A job that
  a new release enqueues thus waits for the workers of the old one to be replaced.
- A failed job stays in the table until `orbel jobs retry` or `orbel jobs delete`. Nothing deletes it by itself.

### The worker

A worker runs one job at a time; several processes run several. It repeats these steps:

1. Record the [regular jobs](#regular-jobs) whose time has come. Then read now and, for each of the three priorities, the
   first row whose `available_at` is not `NULL`, in the order of `available_at`, then `id`. Choose the row of the highest
   priority among those whose `available_at` is now or before.
   Without one, sleep until the earliest `available_at` or `next_at`, `JOB_POLL_INTERVAL` at most, and start again.
2. Take it with one `UPDATE`, whose `WHERE` holds the `id`, the `attempts` that were read, and `available_at` still now or
   before. One row changed: the job is its own. None: another worker was faster, or the job was cancelled or moved, so back
   to 1. A job that expired, or whose lease ended without an attempt left, becomes `failed` by an `UPDATE` with the same
   `WHERE`, and does not run.
3. Run the handler, out of any transaction of the worker.
4. Delete the row, or write the failure, `WHERE` the `id` and the `lease_id` are still its own. No row changed: the lease
   ended and the job is no longer its own, which is logged as a warning. After a `job.complete` that committed, there is
   nothing left to write.

Steps 1, 2 and 4 are each a transaction of their own, and each regular job of step 1 has its own too.

- **The order.** The priority comes first, then the time, then the `id`. It is strict: a `low` job waits as long as a
  higher one is due. Step 1 reads one row by priority through the index, however many jobs wait or are planned for later.
- **The wake.** The length of the sleep is counted from the now of the database that step 1 read, never from the clock of
  the server. A job planned in advance starts at its time; one recorded during the sleep is seen `JOB_POLL_INTERVAL`
  later at most, 250 ms by default. Both are under the 500 ms promised.
- **The lease.** It is not renewed: that of a job is longer than its longest run. A longer handler asks for a longer
  `lease`, or is split.
- **An outage.** When the database does not answer, the worker logs it and tries again after 1 second.
- **The stop.** When it is asked to stop, it takes no other job and gives the one in progress `SHUTDOWN_TIMEOUT`; a job cut
  there runs again at the end of its lease.

### The effect and the end in one transaction

By default, the handler writes, then the worker deletes the row: a crash between the two makes the job run again. A handler
whose effect is in the database of the project may end the job itself, with `job.complete(work)`:

1. The core opens a transaction and deletes the row, `WHERE` the `id` and the `lease_id` are still its own. No row changed:
   it rolls back, does not run `work`, and gives the handler an error that says that the lease ended.
2. It runs `work`, whose writes join the transaction, as do those of the services and of `enqueue`.
3. It commits: the effect and the end are both kept. When `work` fails, it rolls back both, and gives the error back to the
   handler: the attempt fails as any other.

The effect of `work` in this database is thus kept **once**, even when the job runs twice. What `work` does elsewhere is
not: the call of another API stays before `job.complete`, with the id of the job as its idempotency key, and never inside,
where it would hold the locks of the database.

A second `job.complete` in an attempt is an error of the program. A handler that fails after a `job.complete` that
committed does not run again: its error is logged, and the job is done. When the connection breaks during the commit, the
worker writes the failure as in step 4: it finds no row if the commit was kept, and the job runs again if it was not.

### Regular jobs

`schedule(name, cron, options)` stands in the `jobs` of a domain, beside the handler of the same name. Each time of the
expression records an ordinary job, whose payload is `{"scheduled_at": 1767225600000}`, the time planned. A name has one
schedule at most.

| Option | Default | Meaning |
| --- | --- | --- |
| `time_zone` | `UTC` | A name of the IANA database, such as `Europe/Paris`; no offset such as `+02:00` |
| `missed` | `once` | `once`, or `skip`: what becomes of a run whose time passed without a worker |
| `priority`, `max_attempts`, `retry_wait`, `lease` | those of `enqueue` | Given to each job that it records |

**The expression.** Five fields, separated by one space: minute (0-59), hour (0-23), day of the month (1-31), month (1-12)
and day of the week (0-6, 0 is Sunday). A field is `*`, a number, a range `1-5`, a step `*/15` or `0-30/10`, or a list of
these separated by commas. No name (`MON`), no `@daily`, no seconds. When neither of the two fields of the day begins with
`*`, a day that matches one of them is enough; otherwise it matches both. The whole is 200 characters at most.

These stop the start: an expression that is not written so, one whose day never exists (`0 0 30 2 *`), an unknown time
zone, a name without a handler, and a name with two schedules.

**The time zone.** The core computes the times from the data of the language or of the system, and never asks the
database: SQLite knows no zone by its name, and those of MySQL are to be loaded by hand. When the clocks change:

| Hour field | An hour that is skipped | An hour that comes twice |
| --- | --- | --- |
| Begins with `*` | Nothing runs for it | It runs both times |
| Any other | The run takes place once, as soon as the clocks have moved | It runs the first time only |

**One run, whatever the number of workers.** Every worker does this in step 1, for each row of `orbel_job_schedules` whose
`next_at` is now or before, in one transaction:

1. `UPDATE` the row with the first time after now as its `next_at`, `WHERE` the `name`, the `next_at` that was read, and the
   `cron` and `time_zone` that this worker declares. No row changed: another worker did it, or declares another expression;
   nothing more is written.
2. Record the job, available now. Both writes are kept, or neither is.

Each run is a job of its own: a run longer than the interval overlaps the next one when several workers are free.

**A missed run.** The time planned is the last one of the expression that is not after now, searched back from now rather
than one by one from `next_at`. It is missed when it is more than 60 seconds old.

- `once` records one job for it, however many times passed meanwhile.
- `skip` records none, and logs it at the `info` level. A worker alone and busy for more than a minute at the time planned
  makes it miss the run too: use `once`, or a second worker.
- A run that is not missed is recorded in both cases, once.

**A schedule that changes.** A worker that starts adds the rows that are missing, and gives those whose `cron` or
`time_zone` changed their new values. In both cases, `next_at` is the first time after now: a new schedule has missed
nothing. While two releases run, the last worker started decides, so a deployment ends with the start of the new ones. A
row that no code declares runs nothing; the migration that goes with the removal of a schedule deletes it.

### The signs of life

A worker writes its row of `orbel_job_workers` when it starts, every 10 seconds while it waits, in the transaction that
takes a job, and once the job has ended. `seen_at` is now, and `expected_by` is now + 30 seconds, plus `lease_ms` when it
takes a job: a handler may keep the whole process busy, so nothing is asked of the worker before the end of the lease.

- A worker is **late** once `expected_by` is past: it crashed, it is blocked, or it cannot reach the database.
- One that stops cleanly deletes its row. One that starts deletes the rows whose `expected_by` is more than a day old.
- The write inserts the row when it is missing, so a worker paused for more than a day comes back by itself.

A job is late once its `available_at` is past, in the state `queued`, or `running` with a lease that ended. Its age is now
minus `available_at`. `orbel jobs status` gives the signs of the workers and the age of the oldest late job: an age that
grows says that the workers are stopped, or too few.

### On each database

The rules need only a transaction, two indexes, an `UPDATE` that says how many rows it changed, and an `INSERT` that bears a
key already there. No version uses `SKIP LOCKED`, that SQLite lacks, nor `LISTEN`, that only PostgreSQL has.

| | SQLite | PostgreSQL | MySQL |
| --- | --- | --- | --- |
| Two workers take one job | One writer at a time: the second `UPDATE` finds `available_at` moved | The second waits for the row, then reads its `WHERE` again, at the default level `READ COMMITTED` | The second waits for the row, then reads its last committed version. The table is InnoDB |
| Now, in milliseconds | `CAST(strftime('%s', 'now') AS INTEGER) * 1000 + CAST(substr(strftime('%f', 'now'), 4) AS INTEGER)` | `CAST(FLOOR(EXTRACT(EPOCH FROM clock_timestamp()) * 1000) AS BIGINT)` | `TIMESTAMPDIFF(MICROSECOND, '1970-01-01', UTC_TIMESTAMP(3)) DIV 1000`, that the time zone of the session does not change |
| Next job | For each priority, `WHERE priority = ? AND available_at IS NOT NULL ORDER BY available_at, id LIMIT 1`, through the index | The same | The same |
| Two `enqueue` with one key | `INSERT ... ON CONFLICT (name, unique_key) DO UPDATE SET unique_key = excluded.unique_key`, then a read of the row in the same transaction | The same. The second waits for the transaction of the first; the conflict does not break its own transaction, as an error would | `INSERT ... ON DUPLICATE KEY UPDATE unique_key = unique_key`, then a read `FOR UPDATE`, as a plain one may show an older version. Never `INSERT IGNORE`, that hides other errors |
| `created` | The `id` read is the one just given | The same | The same: the number of rows changed depends on a flag of the connection |
| `cancel`, `reschedule` | The `DELETE` or the `UPDATE` first, `WHERE` the state is `queued` and, for `reschedule`, `expires_at` is `NULL` or after the time asked for: it locks the file, so the state read next is the one that decided | `SELECT ... FOR UPDATE` of the row, then the write | `SELECT ... FOR UPDATE` of the row, then the write |
| `job.complete` | The `DELETE` locks the file until the commit: `work` is short, as every other write waits | The `DELETE` locks the row: a worker that wants it after the lease waits, then finds it gone | As PostgreSQL. The tables that `work` writes are InnoDB too: another engine does not roll back |
| One run of a regular job | One writer at a time: the second `UPDATE` finds `next_at` moved | The second waits for the row, then reads its `WHERE` again | The second waits for the row, then reads its last committed version |
| Missing row of a schedule or a worker | `INSERT ... ON CONFLICT` on the primary key | The same | `INSERT ... ON DUPLICATE KEY UPDATE` |
| Limit | The API and its workers share the file, so one machine | none | none |

### Out of the scope

- Real time: no WebSocket, no server-sent events, no push to a client that waits for a job.
- Any service to install beside the database: no Redis, no message broker.
- Several queues, chains of jobs, and the result of a job. Each one enters this page with the first need.

## The ORM of a project

Orbel has no ORM, on purpose: its tables are enough for a model, and SQL for the rest. A project that wants an ORM installs
it and builds it itself. Orbel depends on none and has no adapter for one. It keeps the four promises below, the same in PHP,
Go, Rust, Node.js and Kotlin, and an ORM may live beside the tables of the core in one project.

### The connection of the open transaction

The module `Database` gives the connection of the open transaction, under the name `connection`, as the type that the
libraries of the language already take. What the ORM writes, what the core writes and what `enqueue` records are then all
kept, or none is.

| Language | What `connection` gives | Where the cause of an error is read |
| --- | --- | --- |
| PHP | The `PDO` of the worker | `getPrevious()` |
| Go | The `*sql.Tx` of `database/sql` | `errors.As`, through `Unwrap` |
| Rust | The connection of `sqlx`, borrowed from the transaction | `source()` |
| Node.js | The client of the driver that the core uses for this database | `cause` |
| Kotlin | The `java.sql.Connection` | `cause` |

- **Without an open transaction**, asking for it is an error of the program. The core never gives another connection in its
  place, whose writes would be kept alone. A read by the ORM opens a transaction too.
- **The core opens, commits and rolls back.** The ORM does none of the three, and does not close the connection. One that
  keeps its writes in memory sends them before the transaction ends. Its own nested transaction is a savepoint, or is not used.
- **It lasts as long as the transaction.** The object of the ORM that holds the connection, or the rows already read, is
  built for one transaction and never shared between two requests. What the ORM computes once from the models may be shared.
- **The ORM opens no connection of its own**, so `DATABASE_URL` and `DATABASE_MAX_CONNECTIONS` hold for the whole project.
- **`If-Match` still holds.** The use case receives the version, and compares it while the row is locked, on this
  connection.

**SQLite in Node.js gives no connection.** The core opens the file in a thread of its own, so that a slow query does not hold
the server, and an object of the driver does not leave its thread. Asking for `connection` there is the same error of the
program, with a message that names the database: an ORM in Node.js needs PostgreSQL or MySQL.

An ORM that takes only a pool, or only an address, cannot join the transaction: the project uses it to build its queries,
and runs them on `connection`, or chooses another one. SeaORM, in Rust, documents a pool of `sqlx` as its way in.

### The errors of the database

The core looks for the error of the driver in the whole chain of causes, not only in the error that it catches. The answer
is that of the same failure in a table of the core:

| Failure, wrapped or not | Answer |
| --- | --- |
| Down, too many connections, a lock or a deadlock | `503` with `Retry-After` |
| The connection broke before the answer | `503` without it |
| A unique constraint, or a foreign key | `409` |
| Any other, or an ORM that drops the cause | `500`, logged |

- `409` and not `422`: the constraint does not say which field of the request is wrong. Only a table of the core knows it,
  and answers the refusal `taken`, `422`. A service that knows the field throws `taken` itself.
- The core reads the type and the code of the error of the driver, never the text of a message, nor a type of an ORM.
- A project that catches an error of its ORM gives it back, or wraps it with its cause. The transaction is then rolled
  back: nothing more is written in it.
- "Not found" of an ORM is no failure of the database: the service turns it into the refusal of the core, for a `404`.
- The [log](LOG-FORMAT.md#what-is-never-written) holds no value of a query: the log of the queries of an ORM stays off in
  production.

### One rule for the migrations

**Only `orbel migrate` changes the tables, from the SQL files of `database/migrations/`.** It is so for the tables that the
ORM reads as for the others.

- The ORM never creates nor changes a table: its synchronisation at start is off, and its own command of migration is never
  run on a database. There is one history, the one that `orbel migrate status` shows.
- An ORM that writes the SQL of a change may be used for that: a person reads the SQL, then puts it in a file of
  `orbel make migration`. It is told to ignore the tables of Orbel, which it would otherwise drop.

### Its place in the code

An ORM is storage: the [boundaries](#boundaries) that hold for the tables of the core hold for it.

| Form of the domain | Queries of the ORM | Classes that it maps |
| --- | --- | --- |
| Flat | `service`, or a file of its own that `service` calls | The model, when the mapping only declares: attributes, tags, a schema. Otherwise a file of its own beside `service` |
| In layers | `infrastructure`, in the adapter of a port | `infrastructure`: the adapter turns them into the entities of `domain`, which imports no library |

- The ORM is set up once, in a file of the project beside `service` or in `infrastructure`, never in `bootstrap/app`. Several
  domains that use it each have their own.
- A class that queries by itself, by a method or when a relation is read, does not leave the storage: `service` answers a
  model whose data is already loaded. No query starts from `controller` or `response`, once the transaction has ended.
- A domain never maps the table of another one: it calls its `service`.

### What Orbel keeps for itself

These tables belong to the core, which alone reads and writes them, with its own SQL, whatever ORM the project has:

| Tables | Reached through |
| --- | --- |
| Sessions | the sessions of the core |
| Idempotency keys | `route.idempotent()` |
| Counters of the limits of requests | `throttle` |
| [Background jobs](#the-tables): `orbel_jobs`, `orbel_job_schedules`, `orbel_job_workers` | `enqueue` and the other calls of `Jobs`, `orbel jobs` |
| The history of the migrations | `orbel migrate`, `orbel migrate status` |

The ORM maps none of them, and no table of the project has a foreign key to them: their columns may change with a version
of the core. A project cannot ask Orbel to keep them through its ORM.

### To check in each core

The code of the cores is in other repositories and was not read to write this section. The change that brings it to a core
first compares the type of the connection that its driver has with the table above, and what it already recognises in a
wrapped error. It proves both by a test on each database that gives its connection, with an ORM as a dependency of
the tests alone.

## Settings

The same names everywhere. A version that lacks one says so in "State" below.

| Setting | Default | Role |
| --- | --- | --- |
| `APP_NAME`, `APP_VERSION` | `Orbel API`, `1.0.0` | Title and version of the OpenAPI document |
| `APP_ENV`, `APP_DEBUG` | `production`, `false` | Debug counts in `local`, `development` and `testing` only |
| `APP_HOSTS` | none | Hosts that the API answers, `421` to another |
| `HOST`, `PORT` | `127.0.0.1`, `8000` | Address of the API |
| `LOG_LEVEL` | `info`, `debug` in `.env.example` | Lowest level logged |
| `ACCESS_LOG_LEVEL` | `debug` | Level of the line that each request writes in the log |
| `DATABASE_URL` | `sqlite:storage/database.sqlite` | `sqlite:path`, `postgres://...`, `mysql://...` |
| `CACHE_PATH`, `UPLOAD_PATH` | folders of `storage/` | Where files are written |
| `SESSION_LIFETIME`, `SESSION_COOKIE` | `7200`, `false` | Sessions |
| `IDEMPOTENCY_LIFETIME` | `86400` | Seconds that the answer of an idempotent route is kept |
| `DATABASE_MAX_CONNECTIONS` | `25` | Open connections of a process; PHP opens one by worker, and does not read it |
| `READ_HEADER_TIMEOUT`, `READ_TIMEOUT`, `WRITE_TIMEOUT`, `IDLE_TIMEOUT` | `10`, `60`, `60`, `120` | Seconds that the server waits for a client; in PHP, FrankenPHP has its own |
| `SHUTDOWN_TIMEOUT` | `10` | Seconds that the requests in flight get when the API stops, and the job in progress when its worker does; in PHP, FrankenPHP decides, and what stops the worker |
| `JOB_LEASE` | `300` | Seconds that a worker holds a job, after which another one may take it; a job may have its own |
| `JOB_MAX_ATTEMPTS` | `10` | Attempts before a job is `failed`; a job may have its own |
| `JOB_POLL_INTERVAL` | `250` | Milliseconds, and not seconds, that a worker without a job sleeps at most before it looks again |
| `TRUSTED_PROXIES` | none | Proxies whose `X-Forwarded-For` is read |

The three settings of the jobs are whole numbers: from 1 for the first two, from 10 to 10000 for `JOB_POLL_INTERVAL`. Over
250, a job recorded while the workers sleep may start more than 500 ms after its time.

A limit of requests is code, in `bootstrap/app`: `throttle(60 requests, 1 minute)`.

## Commands

`orbel <words>`, the same words in every project, `--json` for a program:
`about`, `ai install`, `cache clear`, `cache prune`, `check`, `db reset`, `db seed`, `down`, `jobs delete`,
`jobs retry`, `jobs status`, `jobs work`, `list`, `logs`, `make api`, `make migration`, `make resource`, `make seed`, `mcp`,
`migrate`, `migrate status`, `openapi`, `routes`, `serve`, `up`, `version deprecate`, `version new`.

The answers of `--json` have the same keys:

| Command | Answer |
| --- | --- |
| `routes` | `{"routes": [{method, path, version, handler, summary, tool, input}]}`: `version` is `null` without one, `input` a JSON Schema |
| `list` | `{"version": "...", "commands": [{name, description}]}` |
| `make resource`, `make migration`, `make seed`, `version new`, `version deprecate` | `{"files": [...], "next": "..."}`; `make api` adds `skipped` and `refused` |
| `migrate`, `db reset` | `{"applied": [...]}`: the files of the migrations that it applied |
| `migrate status` | `{"migrations": [{name, applied_at}]}`: `applied_at` is `null` while pending |
| `about` | `database` is `sqlite`, `postgres` or `mysql` |
| `jobs status` | `{"queued": 3, "running": 1, "failed": 1, "oldest_late_ms": 1200, "workers": [{id, started_at, seen_at, late}], "failures": [{id, name, attempts, created_at, last_error}]}`: `oldest_late_ms` is the age of the oldest late job, `null` without one; `workers` holds the 100 seen last, and `late` is a boolean; `failures` holds the 100 failed jobs recorded last. The times are those of the tables, in milliseconds |
| `jobs retry`, `jobs delete` | `{"id": "..."}` |

A line that is not written well exits with `2`, a failure with `1`. `db seed` runs in one transaction: all the rows or none.

`db reset` erases the whole database, then applies the migrations again; `db seed` then fills it afresh. It erases the file
of SQLite, the open schema of PostgreSQL and the database of MySQL. It runs with `APP_ENV` at `local`, `development` or
`testing` only: any other value exits with `1` before it erases anything, and `production` is the default. It asks nothing,
takes no option that forces it, and is not a tool of `orbel mcp`.

The seeds concern the database, not the routes, and the core finds them. In PHP and Node.js, `db seed` runs every file of
`database/seeds/`, in the order of their numbers, as the migrations. A compiled language needs an import: in Go and Rust, a
line of `bootstrap/app` names each seed, in the order that they run. `make seed orders` writes the file, and that line where
there is one; the seed adds no row until its number is given.

`jobs work` runs until it is stopped, beside `serve` and never inside it, so it is not a tool of `orbel mcp`. `jobs retry <id>`
and `jobs delete <id>` take a failed job only: any other id exits with `1` and changes nothing.

A migration is applied by `orbel migrate`, never by the start of the API: several instances start at once, and a
deployment chooses when its tables change.

## Limits

Errors of the check, in the core and in the project, tests included. No exemption: the limits hold for what decides, and
leave out what only declares.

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

Three things are left out of a count, and the other limits still hold for them:

- The parameters of a constructor that only carries data: its body puts each one in a field, and computes nothing. In
  Go, a function that returns `T{...}`; one that returns `&T{...}`, or that takes a pointer, a function, an interface or a
  channel, receives dependencies, and its parameters count. In PHP, the empty constructor of a `readonly` class whose
  parameters are all promoted `public`; a `private` one is a dependency, and all of them count. Node.js counts them all. In
  Rust, the literal of a structure is enough, without a constructor.
- What Axum gives a handler of Rust, an `async fn` without `self`: `State`, `Path`, `Query`, `Json`, `Precondition`,
  `Request`, `Next` and the like. An extractor that the project writes counts.
- The lines of the list of routes that a function returns, unless a function is written inside the list. In Go, the
  `orbel.Routes{...}` at the end of a function, whose other lines count. In PHP, a function that only returns a list of
  `Route` and `Group`. In Node.js, the `return [...]` of a function whose written return type is `RouteList`, whose other
  lines count. In Rust, a function that answers `Routes` by one expression, without a branch, a closure or a block.

No parameter hides another one: PHP refuses a variadic parameter that is read by position, and Rust counts each element
of a tuple. The function given to `set_error_handler()` takes the four parameters that PHP gives it.

## Allowed differences

Each one has its reason in the language or its official tools. Any other is a drift.

| Difference | Reason |
| --- | --- |
| Case of files and names | PSR-4 in PHP, exported names in Go, `snake_case` in Rust, `camelCase` in TypeScript |
| `users.rs` beside `users/` in Rust | The module style of the 2018 edition; Clippy refuses `mod.rs` |
| `src/bootstrap/` and `src/database/`, migrations included, in Rust | Cargo looks for the code in `src/`, seeds included, and one folder holds the database |
| One class per file, so three params files, in PHP and C# | PSR-4 in PHP, the convention of .NET in C# |
| `user.service.ts` in Node.js, `service.go` in Go, `service.rs` in Rust | An editor shows the name of a file without its folder. In Go and Rust, the package or the module is the name that the code reads |
| `CreateUserParams` in PHP and Node.js, `users.CreateParams` in Go and Rust | The package or the module gives the noun |
| Handlers in Go and Rust, a controller in PHP and Node.js | `net/http` and Axum name them so; PHP and TypeScript group them in a class |
| Dependencies by the container in PHP, by hand elsewhere | PSR-11 autowiring is the idiom of PHP. In the other versions, the compiler or the type checker refuses a dependency that nobody gives, so none has a container |
| Path, query and body in one tagged struct in Go | A handler of Go takes one input; its tags say where each field comes from |
| The seeds: the files of a folder in PHP and Node.js, a line of `bootstrap/app` in Go and Rust | A compiled program holds only what its code names |
| `public/index.php` | The web server runs this file |
| The output read from the handler in PHP, Go and Rust, given on the route in Node.js (`returns(schema)`) | TypeScript erases its types. PHP has no generics: `returns(UserResponse::class)` says what a `Page` or a `Created` holds |
| Refusals: exceptions in PHP and Node.js, errors in Go, an enum in Rust | The error model of each language |
| The answer of an error of a pure domain: `app.problems` in PHP, Go and Node.js, `impl From<OrderError> for Problem` in Rust | The compiler checks the conversion, and asks for a status for each error. `Table::change` gives the error of the rule back, from 0.1.0-alpha.7. `app.problems` refuses an error listed twice, as the compiler does |
| `thiserror` in the `domain` of a Rust domain in layers | It is compiled away: it writes the `Display` and the `Error` of the enum, and leaves nothing in the program. By hand, the `match` of a `Display` passes the complexity of 5 with a few errors. The check allows it by its name, and no other crate |
| The databases, `POST /mcp` and `GET /docs` are features of the crate in Rust: `sqlite`, by default, `postgres`, `mysql`, `mcp`, `docs` | Cargo compiles a dependency whole, unless a feature leaves a part out |
| No `IDLE_TIMEOUT` in Rust: `READ_HEADER_TIMEOUT` also counts for the next request of a connection | Hyper has one timer for both |
| A task that a handler of Rust spawns is not in its transaction | A transaction follows its Tokio task |
| Go tests beside the code in the core | `go test` compiles them with their package |
| The root package `orbel` of Go holds `Foundation`, `Http`, `Routing`, `Session`, `Throttle`, `Cors`, `Idempotency`, `Log`, `Filesystem`, and the parts of `Config` and `Mcp` that know the app, a file or a few each | A package of Go is a boundary of imports. These modules share the request and the route: to split them takes a cycle or exported internals, as `net/http` keeps its server, its mux and its cookies together |
| `store` for `Data` in Go | The check refuses `data` as a name: it says nothing of what the package does |
| `orbeltest` for `Testing` in Go | `testing` is a package of the standard library, whose own are named so: `httptest` |
| `problem` out of `Http` in Go and Node.js, and `headers` too in Node.js | In Go, a handler imports it, and a service may not. In Node.js, `session`, `idempotency`, `mcp` and `throttle` use one or both, and `http` uses most of these modules: inside `http` they would make a cycle |
| The application in `http` in Node.js, and `docs`, the page of the routes, as a module | `foundation` is what needs the server of Node.js: the client of the tests calls the application without it. `http` serves the page, so inside `foundation` it would make a cycle |
| `table.update(id, params)` in PHP, Go and Node.js, `table.change(id, rule)` alone in Rust | Rust copies no field by its name at run time |
| A unique field: an attribute in PHP, a tag in Go, an option of the table in Node.js, the constraint alone in Rust | Where each language describes a model |
| An applied migration that changed stops `migrate` in Rust | sqlx compares its checksum |
| The size of a form in PHP is also that of `upload_max_filesize` and `post_max_size` | PHP reads the form before the code runs |
| No timeouts of the server in PHP, and no line for a client that left | The server that runs PHP has the timeouts, and PHP ends a script whose client left without an error |
| A worker of PHP starts while the database or a check fails; `GET /ready` tells | A server of PHP restarts its workers all along: one that refused to start would stop an API that runs |
| Without the table of the idempotency keys, or those of the jobs when one is declared, a worker of PHP does not start, and `GET /ready` answers `500` under PHP-FPM | PHP-FPM starts the API again for each request |
| Without the extension `pcntl`, `orbel jobs work` in PHP is cut at once when it is stopped, and its job runs again at the end of its lease | PHP reads the signals of the system through this extension, which Windows does not have |
| No mutation test in Node.js | StrykerJS has no official runner for `bun test`, and running every test for each mutant takes days |
| `bun test` runs the tests of the Node.js core, and `servers/` and `bun run node` run its server, its databases and `tests/http` on Node.js itself. A project uses Node.js alone | Bun is the toolchain of the core, Node.js runs the code |

## A minute to start

```bash
orbel new shop --lang=go         # php, go, node, rust or kotlin
cd shop && orbel migrate         # the tables, in SQLite
orbel serve                      # http://localhost:8000/health
orbel make resource Product name:string price:number
orbel migrate                    # the table of the products
orbel routes                     # the new routes, with their rules
orbel check                      # done when it passes
```

The types of a field: `string`, `integer`, `number`, `boolean`, `date`, `datetime`, `email`, `url` and `uuid`.

Then read `bootstrap/routes`, and follow one line down: `routes`, controller or handler, `service`, model.
An AI agent reads `AGENTS.md`, then the skill of its task in `.ai/skills/`.
| `401` without a challenge gets `WWW-Authenticate: Bearer` in PHP, Go and Node.js, and is a logged `500` in Rust | `Problem::unauthorized(challenge)` asks for it in Rust; only a problem built by hand can miss it |

Those of the bytes of a request come from the parsers, that Orbel does not write again:

| Difference | Reason |
| --- | --- |
| `null` for a field that may be left out is accepted in PHP | `?string $note = null` is how PHP writes an optional field |
| A list of a form with files is `tags[]` in PHP | PHP reads the form itself, and keeps one value of any other repeated name |
| `//v1/users` is `/v1/users` in PHP, `404` elsewhere; PHP answers `400` to `/v1/files/%2e%2e`, and `400` to an empty `Host` | PSR-7 joins the slashes, and FrankenPHP refuses the path first |
| A date is given back in UTC without its fraction in PHP | `DateTimeImmutable` is written by the core as `Z` |
| `1.0` and `1e2` are integers in the JSON of Node.js, and an integer beyond 2^53 is refused | JavaScript has one number type |
| `1e400` in a body is `400` in Rust, `422` elsewhere, and `-0` is no integer there | serde_json refuses it as it reads |
| A byte that is not UTF-8 in a query is replaced in Node.js and Rust, `422` in PHP and Go | The URL parsers of the two languages replace it |
| The grammar of `url`, `uuid` and of the rare email addresses and dates | Zod in Node.js, `url` and `time` in Rust, `net/url` in Go, `filter_var` in PHP |
| `OPTIONS` answers `200` in Rust once CORS is on, `204` elsewhere; `/mcp` names `OPTIONS` in its `Allow` | tower-http and Axum |
| The size of the headers, and the text of a `400` of the server itself | Each server has its limits, and answers before the code runs |

## Compatibility

No project runs on Orbel yet, so the cores follow this page by breaking what differs: the old name leaves with the
change, without an alias or a deprecated copy. The upgrade guide of each core lists the breaks. A skeleton
is a starting point: a project already created from it changes nothing.

## State

What a version still misses is written here, never hidden. An entry leaves with the pull request that fixes it.

The tree of this page, `bootstrap`, an empty source, `examples/`, the two forms of a domain and the modules of a core, is in
PHP 3.0, Go 2.0, Node.js 1.0 and Rust 1.0. "What a client may write" is in PHP 3.2, Go 2.2, Node.js 1.0 and Rust 1.0.

| Missing | Where |
| --- | --- |
| [Background jobs](#background-jobs): the module `Jobs`, its tables, its settings and the commands `orbel jobs` | a next version of PHP, Go, Rust, Node.js and Kotlin |
| [The ORM of a project](#the-orm-of-a-project): `connection`, and the errors of the database found under those of an ORM, not proven yet | a next version of PHP, Go, Rust and Kotlin |
| `orbel db reset`, `orbel make seed` and the seeds in `bootstrap/app` | a next version of Kotlin: `bootstrap/Routes.kt` declares the seeds until then |
| The [log format](LOG-FORMAT.md), its field `origin` included | a next version of PHP, Go, Rust, Node.js and Kotlin |
