# The witness application

Each core provides this small application, written with its own public API, and the suite of this folder sends it the same
requests. What every version answers comes from the [reference schema](../docs/architecture/REFERENCE-SCHEMA.md); this page
only adds what the suite needs to call.

## Settings

| Setting | Value | Reason |
| --- | --- | --- |
| `APP_NAME`, `APP_VERSION` | `Orbel contract`, `1.0.0` | Title and version of the OpenAPI document |
| `APP_ENV`, `APP_DEBUG` | `testing`, `true` | `GET /openapi.json` is served in debug only |
| `HOST`, `PORT` | `127.0.0.1`, `8000` | The address that the workflow calls by default |
| `DATABASE_URL` | A new SQLite database | The data below, and nothing else |
| `SESSION_LIFETIME`, `SESSION_COOKIE` | `7200`, `false` | The token goes in `Authorization`, not in a cookie |
| `TRUSTED_PROXIES`, `APP_HOSTS` | Not set | The suite calls the server directly |

Every other setting keeps its default. The application has no limit of requests but the one of `GET /v1/limited`.

## Data at the start

The migrations and the seeds run before the server starts. The password below is public: use it nowhere else, and never
expose the witness application to a network.

One user, whose password is stored as the core advises:

| `id` | `email` | Password |
| --- | --- | --- |
| 1 | `ada@example.com` | `correct horse battery staple` |

Three notes:

| `id` | `title` | `email` | `priority` |
| --- | --- | --- | --- |
| 1 | `Water the plants` | `ada@example.com` | 2 |
| 2 | `Call the bank` | `grace@example.com` | 5 |
| 3 | `Book the train` | `alan@example.com` | 1 |

## Addresses

The core gives `GET /health`, `GET /ready` and `GET /openapi.json`. The application declares these ones, and no other:

| Address | Session | Request | Success |
| --- | --- | --- | --- |
| `GET /v1/notes` | no | `page` and `per_page` | `200`, a page of notes in the order of `id`, with `meta` |
| `POST /v1/notes` | no | A note without its `id` | `201`, the note, with `Location: /v1/notes/<id>` |
| `GET /v1/notes/{id}` | no | `id`, a positive integer | `200`, the note |
| `POST /v1/sessions` | no | `{"email": "...", "password": "..."}` | `200`, `{"data": {"token": "..."}}` |
| `POST /v1/sessions/renew` | yes | No body | `200`, `{"data": {"token": "..."}}`: a new token, and the old one is refused |
| `DELETE /v1/sessions/current` | yes | No body | `204`, and the token is refused from then on |
| `GET /v1/me` | yes | | `200`, `{"data": {"id": 1, "email": "ada@example.com"}}` |
| `GET /v1/limited` | no | | `200`, `{"data": {"answered": true}}` |

A note is `{"id": 1, "title": "...", "email": "...", "priority": 2}`. All its fields are required:

| Field | Rule |
| --- | --- |
| `title` | A text of 1 to 100 characters |
| `email` | An email address |
| `priority` | An integer from 1 to 5 |

- An address with a session asks for `Authorization: Bearer <token>`. Without a valid token, it answers `401` with
  `WWW-Authenticate: Bearer`. So does `POST /v1/sessions` with a wrong email address or password.
- `GET /v1/limited` answers 3 requests in 60 seconds to a client, known by its IP address. The next one gets `429`, with
  the seconds to wait in `Retry-After`, from 1 to 60.
- Every refusal is a problem of RFC 9457, whose `instance` is `urn:orbel:request:<id>`, the id of `X-Request-Id`.

## What the suite decides

The reference schema does not settle these points. The first core that runs the suite confirms them, or changes them here
for every version:

- A request over the limit gets `Retry-After`.
- A renewed session refuses its old token at once.
- The member of a problem that lists the wrong fields has no agreed name: the suite only checks that the problem names each
  field.

## Differences between the languages

The suite holds every language to the same answers: it has no exception by language. The differences below are wanted, and
the reference schema gives the reason of each one under
[Allowed differences](../docs/architecture/REFERENCE-SCHEMA.md#allowed-differences). A client can see them, so they are
listed here, and the suite does not judge them:

| Request | Answers |
| --- | --- |
| `null` for a field that may be left out | Accepted in PHP, refused elsewhere. The witness application has no such field |
| `//v1/notes` | The same as `/v1/notes` in PHP, `404` elsewhere |
| `%2e%2e` as a parameter of the path, or an empty `Host` | `400` in PHP before the code runs |
| `1.0` or `1e2` for an integer in JSON | Accepted in Node.js, which also refuses an integer beyond 2^53 |
| `1e400` in a body | `400` in Rust, `422` elsewhere. `-0` is no integer in Rust |
| A byte that is not UTF-8 in a query | Replaced in Node.js and Rust, `422` in PHP and Go |
| A rare email address, URL, UUID or date | The grammar of the library of each language |
| A date with a fraction or an offset | Given back in UTC without its fraction in PHP |
| `OPTIONS` once CORS is on | `200` in Rust, `204` elsewhere |
| A list in a form with files | `tags[]` in PHP, `tags` elsewhere |
| Headers that are too large, a request that the server itself cannot read | The limits and the text of each server |
| `GET /ready` when the database is down at the start | `503` in PHP; the other servers do not start |
| A `401` that the project answers without a challenge | `500` in Rust, `WWW-Authenticate: Bearer` added in PHP, Go and Node.js |

What a version still misses is a gap to fix, not a wanted difference. The [table of the cores](../parity/cores.md) lists
the gaps: in Kotlin, `GET /docs`, `POST /mcp` and the uploads. The suite calls none of them.

A new difference enters the reference schema first, then this table. Until then, a core that differs fails the suite.
