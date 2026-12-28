# Contributing to Orbel

Thank you for helping! This guide applies to every repository of Orbel that has no `CONTRIBUTING.md` of its own.

## How to Help

- **Ask a question, report a bug or share an idea.** Open an
  [issue on php-framework](https://github.com/orbelhq/php-framework/issues), whatever the language or the tool, and name
  the one concerned.
- **Fix a small thing,** such as a typo or a broken link. Open a pull request directly.
- **Send a bigger change.** Open an issue before you write the code, so that we agree on the design first.

For a security problem, never open a public issue: follow the
[security policy](https://github.com/orbelhq/.github/blob/main/SECURITY.md).

## Send a Change

1. Fork the repository on GitHub, then get your copy:

   ```bash
   git clone https://github.com/<you>/<repository>.git
   cd <repository>
   git switch -c fix-broken-link
   ```

2. Make your change, and run the checks that the README names.
3. Commit it, then send it to your fork:

   ```bash
   git commit -s -m "docs: fix a broken link"
   git push -u origin fix-broken-link
   ```

4. Open a pull request against the default branch.

## What We Expect

- One pull request holds one change, in one commit that follows
  [Conventional Commits](https://www.conventionalcommits.org).
- Each commit is signed off with `git commit -s`: contributions are accepted under the
  [Developer Certificate of Origin](https://developercertificate.org).
- Everyone who takes part follows the
  [Code of Conduct](https://github.com/orbelhq/.github/blob/main/CODE_OF_CONDUCT.md).
