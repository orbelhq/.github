# Log format of Orbel

What a project writes in its log, the same in every language. This page fixes the contract before a core codes it; the
[reference schema](REFERENCE-SCHEMA.md) says what else the versions share.

- One event is one line: a JSON object in UTF-8, on the standard error (stderr), ended by a line feed.
- The line is for the team that runs the project. No tracking service is required, and nothing is sent to Orbel.
- [log-line.schema.json](log-format/log-line.schema.json) checks a line, [valid.json](log-format/valid.json) holds lines
  that it accepts, and [invalid.json](log-format/invalid.json) lines that it refuses, each with the field it breaks.

```json
{"time": "2026-12-25T09:30:00.120Z", "level": "info", "message": "request served", "service": "Shop API", "environment": "production", "version": "1.4.0", "request_id": "0b8f6a52-6c1e-4f0e-9d53-3f1c2a7be904", "trace_id": "4bf92f3577b34da6a3ce929d0e0e4736", "method": "GET", "route": "/orders/{id}", "status": 200, "milliseconds": 12.4, "origin": null, "error": null, "fields": null}
```

## The fields

Every line holds every field, and no other. A field without a value is `null`, never left out: a forgotten request id is
thus told apart from a line that has none.

| Field | Value | `null` |
| --- | --- | --- |
| `time` | UTC, with three digits of milliseconds: `2026-12-25T09:30:00.120Z` | never |
| `level` | `debug`, `info`, `warning` or `error` | never |
| `message` | What happened, in one sentence of 500 characters at most, written by a developer | never |
| `service` | `APP_NAME` | never |
| `environment` | `APP_ENV` | never |
| `version` | `APP_VERSION`, the version of the project | never |
| `request_id` | The id of the request, see below | out of a request: the start, a command, a job |
| `trace_id` | The trace that the caller gave, see below | without a valid one |
| `method` | `GET`, `HEAD`, `POST`, `PUT`, `PATCH`, `DELETE`, `OPTIONS`, or `OTHER` for any other text | out of a request |
| `route` | The template of the route, see below | out of a request |
| `status` | The HTTP status of the answer | until it is known, and out of a request |
| `milliseconds` | The time that the answer took, a number from 0 | with `status`: both are given, or neither |
| `origin` | `orbel`, `product` or `unknown`, see below | when `level` is not `error` |
| `error` | The type of an error, its places in the code and its causes, see below | without an error to tell |
| `fields` | What the core or the project adds, see below | without any |

## The levels

`LOG_LEVEL` gives the lowest level written, and `ACCESS_LOG_LEVEL` the level of the line that each request writes.

| Level | For |
| --- | --- |
| `debug` | What helps to develop. A client that left before its answer is one |
| `info` | What normally happens: the start, a job done |
| `warning` | What is not expected, and lost nothing: a worker whose lease ended |
| `error` | What failed and that a person must look at. A refusal of the client's request, `4xx`, is not one |

## The id of a request

The header is `X-Request-Id`, in the request and in the answer.

1. **Receive.** The value is kept when the header is sent once and holds a UUID, `8-4-4-4-12`, or 32 hexadecimal
   characters, in either case. Nothing else passes: neither a phone number, nor a name, nor a line feed that would forge a line.
2. **Create.** Otherwise the core makes a random UUID (version 4). The request is not refused for it, and the refused
   value is never written, not even to say that it was refused.
3. **Send back.** Every answer carries the id in `X-Request-Id`, errors, `/health` and `/ready` included. A
   `problem+json` also gives it in `instance`: `urn:orbel:request:<id>`.
4. **Write.** Every line written during the request holds that id, those of the project included.

The id finds lines. It is chosen by the client: it proves nothing, grants nothing, and may be sent twice.

`trace_id` is the `trace-id` of the `traceparent` header of [W3C Trace Context](https://www.w3.org/TR/trace-context/):
32 hexadecimal characters in lower case, not all zeros. A header that is not valid counts for nothing, and the core creates
no trace.

## The route

The value comes from the router, never from the request.

- A route is its template with the names alone, version included: `/v1/orders/{id}`, without the type of `{id:int}`.
- The real address, `/orders/42`, is never written, nor its query.
- `unmatched` replaces the route of an unknown address, and of a request that is refused before the router found one. It has
  no slash, so no route can have that name.

## An error

`error` says where to look, at any level. It has four members, all of them required:

| Member | Value |
| --- | --- |
| `type` | The name of its type: `DivisionByZeroError` |
| `code` | The code that a database, the system or a library gave, such as `23505` or `ECONNREFUSED`, or `null` |
| `places` | The places in the code, `file:line` or `file:line:column`, the nearest first, 50 at most. Empty when the language gives none |
| `cause` | The error that caused it, with the same members, three deep at most, or `null` |

The text of the error is left out, for the reason [below](#what-is-never-written).

## The fields that are added

`fields` holds what a line needs besides its message, such as `{"order_id": 42}`: the project gives it to the logger,
and the core uses it for the name of a job or the database that does not answer.

- 20 at most. A name is in `snake_case`, and a value is a text of 500 characters at most, a number, a boolean or `null`:
  no list and no object.
- A name that announces what is never written is refused: `email`, `customer_phone`, `api_key`, `file_name`. So is a
  value that has its shape.
- A core that receives a field that it cannot write leaves that field out, writes the line, and never fails for it.

They are apart from the other fields, so that none of the project can replace `request_id` or `level`.

## What is never written

In no field, at no level, `debug` included, and by the core as by the project:

- a token, an API key, a session id, or an `Authorization` header;
- a password, or a secret of the settings such as `DATABASE_URL`;
- a cookie, received or sent;
- the content of a request: its body, its query, its headers, the value of a field; nor the body of an answer;
- a phone number, the name of a person, an email address or an IP address;
- the real address that was called.

A message is therefore a fixed sentence, and what changes from a line to the next goes in `fields`. Neither copies the
text of an error, which often quotes a value: a database says `Duplicate entry 'ada@example.com'`.

The closed list of fields leaves no place for a header, a body or an address. In `message`, in `fields` and in the
places of an error, the schema also refuses the shape of an email address, an IP address, a phone number, a full
address, a token, and a secret with its value. This is a net, not a proof: no schema recognises the name of a person,
`/users/ada` as a real address, or a secret without a shape. The review of the code that writes a line checks those.

## Where an error comes from

`origin` helps to choose where to look first. The core sets it, where it catches the error. The first rule that applies wins:

| Origin | Rule | Example |
| --- | --- | --- |
| `unknown` | Something out of the process failed: the database, the network, the disk | `error_of_unknown_origin` |
| `product` | The error left code of the project that the core had called: a handler, a job, a middleware, a check. Or the core stopped on a rule that the project broke, and names it | `error_of_the_product` |
| `orbel` | The core failed in its own work, while no code of the project ran: reading a request, finding a route, writing an answer | `error_of_orbel` |
| `unknown` | Everything else | `error_of_unknown_origin` |

- An error that starts inside the core while the project calls it, and that names no broken rule, is `unknown`: a wrong
  argument and a defect of Orbel look the same from there.
- When in doubt, the value is `unknown`. Neither `orbel` nor `product` is ever a guess.
- It is a first direction, not a verdict: a person who finds the cause has the last word.

## To check in each core

The [reference schema](REFERENCE-SCHEMA.md) already names `X-Request-Id`, `urn:orbel:request:<id>`, `LOG_LEVEL`,
`ACCESS_LOG_LEVEL`, and a line per request. This page keeps them. The code of the cores is in other repositories and was not
read to write it, so the change that brings the format to a core first compares:

- the names of the fields and of the levels that it writes today, and the breaks to list in its upgrade guide;
- the ids that it accepts and creates today;
- the values of `LOG_LEVEL` that it reads, `warn` or `warning`;
- whether the lines of the server and of the libraries go through the same format.
