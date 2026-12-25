"""The faults that the suite has to find: each one answers a request in place of a conforming application."""

import json
from dataclasses import replace

from fake_application import Request, problem, success, unauthorized

from application import EMAIL, LONGEST_TITLE, PASSWORD, USER


def without_header(reply, name):
    return replace(reply, headers={key: value for key, value in reply.headers.items() if key != name})


def is_sent_to(request, method, path):
    return (request.method, request.path) == (method, path)


def object_out_of_data(request, answer):
    reply = answer(request)

    return replace(reply, content=reply.content["data"]) if is_sent_to(request, "GET", "/v1/notes/1") else reply


def page_without_meta(request, answer):
    reply = answer(request)
    if not is_sent_to(request, "GET", "/v1/notes") or reply.status != 200:
        return reply

    return replace(reply, content={"data": reply.content["data"]})


def health_down(request, answer):
    return problem(503) if is_sent_to(request, "GET", "/health") else answer(request)


def page_out_of_bounds_accepted(request, answer):
    return answer(replace(request, query="") if request.query == "page=0" else request)


def unreadable_body_taken_for_wrong_fields(request, answer):
    reply = answer(request)

    return problem(422) if request.method == "POST" and reply.status == 400 else reply


def body_type_not_checked(request, answer):
    reply = answer(request)

    return problem(400) if reply.status == 415 else reply


def session_of_another_user(request, answer):
    reply = answer(request)
    if not is_sent_to(request, "GET", "/v1/me") or reply.status != 200:
        return reply

    return success({"data": {**USER, "id": USER["id"] + 1}})


def created_without_location(request, answer):
    return without_header(answer(request), "Location")


def refusal_without_allow(request, answer):
    return without_header(answer(request), "Allow")


def input_refused_at_its_limits(request, answer):
    if b"a" * LONGEST_TITLE in request.body:
        return problem(422, errors=[{"field": name} for name in ("title", "email", "priority")])

    return answer(request)


def problem_as_plain_json(request, answer):
    reply = answer(request)

    return replace(reply, headers={**reply.headers, "Content-Type": "application/json"})


def problem_of_another_request(request, answer):
    reply = answer(request)

    return replace(reply, headers={**reply.headers, "X-Request-Id": "another"})


def with_errors(request, answer, kept):
    reply = answer(request)
    if reply.status != 422:
        return reply

    return replace(reply, content={**reply.content, "errors": reply.content["errors"][kept]})


def first_wrong_field_only(request, answer):
    return with_errors(request, answer, slice(0, 1))


def first_wrong_field_left_out(request, answer):
    return with_errors(request, answer, slice(1, None))


def older_openapi(request, answer):
    reply = answer(request)
    if request.path != "/openapi.json" or reply.status != 200:
        return reply

    return replace(reply, content={**reply.content, "openapi": "3.0.3"})


def with_paths(request, answer, change):
    reply = answer(request)
    if request.path == "/openapi.json" and reply.status == 200:
        change(reply.content["paths"])

    return reply


def address_left_out(request, answer):
    return with_paths(request, answer, lambda paths: paths.pop("/v1/limited"))


def protection_left_out(request, answer):
    return with_paths(request, answer, lambda paths: paths["/v1/me"]["get"].pop("security"))


def description_open_to_any_method(request, answer):
    return answer(replace(request, method="GET") if request.path == "/openapi.json" else request)


def opening_request():
    return Request("POST", "/v1/sessions", body=json.dumps({"email": EMAIL, "password": PASSWORD}).encode())


def any_password_accepted(request, answer):
    return answer(opening_request() if is_sent_to(request, "POST", "/v1/sessions") else request)


def session_not_asked_for(request, answer):
    return success({"data": USER}) if is_sent_to(request, "GET", "/v1/me") else answer(request)


def renewed_session_kept(request, answer):
    return answer(opening_request() if is_sent_to(request, "POST", "/v1/sessions/renew") else request)


def closed_session_kept(request, answer):
    if not is_sent_to(request, "DELETE", "/v1/sessions/current"):
        return answer(request)

    asked = answer(replace(request, method="GET", path="/v1/me"))

    return replace(asked, status=204, content=None) if asked.status == 200 else unauthorized()


def limit_reached_at_once(request, answer):
    return problem(429, {"Retry-After": "60"}) if request.path == "/v1/limited" else answer(request)


def limit_never_reached(request, answer):
    return success({"data": {"answered": True}}) if request.path == "/v1/limited" else answer(request)
