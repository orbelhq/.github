# Contributing to Orbel

Thank you for helping. This guide applies to every repository of the organisation that has no `CONTRIBUTING.md` of its own.

## Your first contribution

You need no access to the organisation: work on your own fork.

```bash
# 1. Fork the repository on GitHub, then:
git clone https://github.com/<you>/<repository>.git && cd <repository>
git switch -c fix/broken-link   # one branch per change, from the default branch

# 2. Work, then run the checks that the README names

# 3. One commit, then open the pull request against the default branch
git commit -m "docs: repair a broken link"
git push -u origin fix/broken-link
```

- One pull request holds one change, in one commit that follows
  [Conventional Commits](https://www.conventionalcommits.org).
- A bug or a question: open an issue on [php-framework](https://github.com/orbelhq/php-framework/issues), whatever the
  repository, and name the one concerned.
- A new feature starts there too, as an issue titled `RFC: ...`.
- Everyone who takes part follows the [Code of Conduct](CODE_OF_CONDUCT.md).
