# Contributing to Orbel

Thank you for helping! This guide applies to every repository of Orbel.

## How to Help

- **Ask a question, report a bug or share an idea.** Open an
  [issue on php-framework](https://github.com/orbelhq/php-framework/issues), whatever the language or the tool, and name
  the one concerned.
- **Fix a small thing,** such as a typo or a broken link. Open a pull request directly.
- **Send a bigger change.** Open an issue before you write the code, so that we agree on the design first.

For a security problem, never open a public issue: follow the
[security policy](https://github.com/orbelhq/.github/blob/main/SECURITY.md).

## Send a Change

You need no special access: you work on your own copy, called a fork, and we bring your change in from there.

1. Fork the repository on GitHub, then get your copy and keep a link to ours:

   ```bash
   git clone https://github.com/<you>/<repository>.git
   cd <repository>
   git remote add upstream https://github.com/orbelhq/<repository>.git
   git switch -c fix-broken-link
   ```

2. Make your change, and run the checks that the README names.
3. Commit it, then send it to your fork:

   ```bash
   git commit -s -m "docs: fix a broken link"
   git push -u origin fix-broken-link
   ```

4. Open a pull request against the default branch, and leave "Allow edits by maintainers" checked, so that we can help
   you finish it.

## After You Send It

A maintainer reads every pull request before it is merged. On your first one, the automatic checks may also wait until
a maintainer starts them: there is nothing for you to do.

- **We ask for a change.** Add it to the same commit, then send it again:

  ```bash
  git commit -a --amend --no-edit
  git push --force-with-lease
  ```

- **The repository moved on in the meantime.** Bring your branch up to date, with the name of the default branch:

  ```bash
  git fetch upstream
  git rebase upstream/<default-branch>
  git push --force-with-lease
  ```

## What We Expect

- The change is in its simplest form, and follows the official style of its language, without silencing a warning.
- A change of behavior comes with a test that fails without it.
- One pull request holds one change, in one commit that follows
  [Conventional Commits](https://www.conventionalcommits.org).
- Each commit is signed off with `git commit -s`: contributions are accepted under the
  [Developer Certificate of Origin](https://developercertificate.org).
- Everyone who takes part follows the
  [Code of Conduct](https://github.com/orbelhq/.github/blob/main/CODE_OF_CONDUCT.md).
