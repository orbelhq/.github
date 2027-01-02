# orbelhq/.github

The files that every repository of [Orbel](https://github.com/orbelhq) shares. GitHub shows them in a repository that
has no version of its own, so change them here only.

| File | What it is for |
| --- | --- |
| [Profile](profile/README.md) | Presents Orbel on the page of the organization |
| [Contributing](CONTRIBUTING.md) | Explains how to report a bug, share an idea or send a change |
| [Support](SUPPORT.md) | Says where to find help |
| [Security](SECURITY.md) | Says how to report a security problem in private |
| [Code of Conduct](CODE_OF_CONDUCT.md) | Sets how we treat each other |
| [Issue links](.github/ISSUE_TEMPLATE/config.yml) | Send every new issue to the same place |
| [Pull request template](.github/pull_request_template.md) | Gives the description of a new pull request its two titles |
| [Main branch](.github/workflows/advance-main.yml) | Moves `main` to the last commit of the version branch, until the next major version has a change of its own |
| [Branch cleanup](.github/workflows/delete-closed-branch.yml) | Deletes the branch of a pull request closed without a merge; each repository calls it |
| [Description cleanup](.github/workflows/remove-generated-line.yml) | Removes the line that Claude Code adds at the end of a description; each repository calls it |
| [Code owners](.github/CODEOWNERS) | Names the team that reviews the changes of this repository |
| [Shared checks](checks) | Hold the limits of the code, once for every repository |

## Shared Checks

A rule that a tool can measure is refused by the CI, in every repository, with a message that says what to do instead.
No repository can loosen a limit at home, and a comment that silences a tool is refused.

| File | What it is for |
| --- | --- |
| [no-bypass](checks/no-bypass) | Refuses, in the five languages, what would silence a check, and names that say nothing |
| [comments](checks/comments) | Refuses, in the five languages, a comment of more than two lines, or that repeats the code |
| [lines](checks/lines) | Refuses a line of more than 120 characters, or 100 in Rust, comments and texts included |
| [php/check](checks/php/check) | Runs every PHP check: style, size, types, dead code, copies, dependencies |
| [go/check](checks/go/check) | Runs every Go check: style, size, correctness, dead code, copies, dependencies |
| [rust/check](checks/rust/check) | Runs every Rust check: style, size, correctness, copies, dependencies |
| [node/check](checks/node/check) | Runs every Node.js check: style, types, size, dead code, copies, dependencies |
| [kotlin/check](checks/kotlin/check) | Runs every Kotlin check: style, size, correctness, compiler, copies, dependencies |
| [coverage](checks/coverage) | Runs the tests, in the five languages, and refuses a line of the code that no test runs |
| [before-stop](checks/before-stop) | Sends Claude Code back to work when it stops on a change that is not checked or not reviewed |
| [speed](checks/speed) | Refuses a server that answers 10 % slower than the version before |
| [php/speed](checks/php/speed) | Starts two versions of the PHP core, and compares them with `speed` |
| [copies/check](checks/copies/check) | Finds copied code, for the languages whose own tools do not |
| [common.yml](.github/workflows/common.yml) | The title of a pull request, and safe workflows |
| [php.yml](.github/workflows/php.yml) | `php/check`, then the tests on each supported PHP version |
| [release-php.yml](.github/workflows/release-php.yml) | Prepares a version of a PHP repository: archive, components, proof of origin, draft |
| [go.yml](.github/workflows/go.yml) | `go/check`, then the tests with the race detector |
| [rust.yml](.github/workflows/rust.yml) | `rust/check`, then the tests |
| [node.yml](.github/workflows/node.yml) | `node/check`, then the tests |
| [kotlin.yml](.github/workflows/kotlin.yml) | `kotlin/check`, then the tests |

A repository calls them from `.github/workflows/ci.yml`. It names a commit, never a branch, so that a mistake here
does not stop every repository at once. Dependabot proposes the next commit. This is the one of PHP; the
others call `go.yml`, `rust.yml`, `node.yml` or `kotlin.yml`.

```yaml
name: CI

on:
  pull_request:
    types: [opened, synchronize, reopened, edited]
  schedule:
    - cron: '23 3 * * *'

permissions: {}

concurrency:
  group: ci-${{ github.ref }}
  cancel-in-progress: true

jobs:
  common:
    name: Common
    permissions:
      contents: read
    uses: orbelhq/.github/.github/workflows/common.yml@<commit>

  php:
    name: PHP
    permissions:
      contents: read
    uses: orbelhq/.github/.github/workflows/php.yml@<commit>
```

The core of each language adds `with: { coverage: true }` to that last job: the CI then refuses a line of its code that
no test runs. On your machine, `checks/coverage php` does the same. It needs [PCOV](https://github.com/krakjoe/pcov) for
PHP, and [cargo-llvm-cov](https://github.com/taiki-e/cargo-llvm-cov) for Rust.

`php.yml` also takes `databases: true`: the tests then find an empty MySQL, PostgreSQL, Redis and Memcached.
`DATABASES` holds `sqlite:` and the addresses of the first two, separated by a space. Each account can create other
databases. `REDIS_URL` and `MEMCACHED_URL` hold the other two addresses. `node.yml` takes `databases: true` too, for
MySQL, PostgreSQL and `DATABASES` only.

With `conformance: <commit>`, `php.yml` also runs the common tests of the five cores, from that commit of
[conformance](https://github.com/orbelhq/conformance), on the witness in `tests/Witness`. It runs in FrankenPHP, which
already has some extensions, and receives the others from `composer.json`. `conformance-step` stops at a step of the
construction, and a core leaves out the tests that need the package `auth`. Two machines share the tests. The commit must
be `f27b521` or a later one. On your machine, `checks/php/conformance/run ../conformance 3` does them all. It needs
Docker, the ports 465 and 587 free from step 10, and the port 443 for the package `auth`.

From step 9, a job of its own loads the witness for 25 minutes and looks at its memory. The other jobs leave out this
check, `M10`. On your machine, `checks/php/conformance/run ../conformance M10` does it.

`node.yml` takes the same `conformance: <commit>` and `conformance-step`, for the witness in the folder `witness` of the
core. On your machine, `go run . -short -no-auth -no-container -step 3 ../node-framework/witness` does it, from the
folder of `conformance`. It does not do `M10` yet, and its lines do not count in the coverage.

Before a release, `checks/php/speed <folder of the version before>` compares it with the current folder. It sends the
calls of [witness.json](checks/speed/witness.json) to both, in turn, and refuses a call that takes 10 % more time in
three measures out of three. Each version runs its own witness, so a change of the witness counts too. It needs Docker.
No job of the CI runs it.

In `php.yml`, with `coverage: true` too, a line that only these common tests run counts as tested. On your machine, save
their coverage in a new folder with `checks/php/conformance/run ../conformance 3 . /tmp/coverage`, then give it to
`checks/coverage php . /tmp/coverage`. This run does not check the memory of the servers, because the measure takes
some: the other jobs do it, for a core.

A package, such as `auth`, adds `core: <commit>`: the same tests then run on the witness of
[php-framework](https://github.com/orbelhq/php-framework) at that commit, with the projects that the package has in its
own `tests/Witness`. Each of these projects has its own `composer.json`. Only the tests of `conformance-step` run, because
the core already passes the others. The coverage is the one of the package. `M10` is only for a core. On your machine,
`checks/php/conformance/run ../conformance 11 . /tmp/coverage ../php-framework` does it.

The core and its packages can use a library that is both in their `suggest` and in their `require-dev`: a project
installs it only for the feature that needs it. A project itself, of the type `project`, cannot.

Packagist publishes a tag as soon as it exists. A version therefore starts from the Actions page, without a tag, and a
person publishes the draft: GitHub then creates the tag. Each PHP repository has this `.github/workflows/release.yml` on
each branch of a major version, and `on: workflow_call` in its `ci.yml`:

```yaml
name: Release

on:
  workflow_dispatch:
    inputs:
      version:
        description: The version to prepare, such as 4.0.0-beta.1
        required: true
        type: string

permissions: {}

jobs:
  checks:
    name: Checks
    permissions:
      contents: read
    uses: $/.github/workflows/ci.yml

  release:
    name: Release
    needs: checks
    permissions:
      contents: write
      id-token: write
      attestations: write
    uses: orbelhq/.github/.github/workflows/release-php.yml@<commit>
    with:
      version: ${{ inputs.version }}
      branch: 4.x
```

To change a limit, change it here, with an example in [checks/tests](checks/tests) that the check must refuse.
