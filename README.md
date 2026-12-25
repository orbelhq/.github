# orbelhq/.github

Default community files for every repository of the [orbelhq](https://github.com/orbelhq) organisation:
[code of conduct](CODE_OF_CONDUCT.md), [contribution guide](CONTRIBUTING.md), [security policy](SECURITY.md),
[support](SUPPORT.md), [issue template](.github/ISSUE_TEMPLATE/config.yml) and the [organisation profile](profile/README.md).
A repository that holds its own file of the same name uses that one instead.

## Log format

[docs/architecture/LOG-FORMAT.md](docs/architecture/LOG-FORMAT.md) fixes what every version writes in its log, with a JSON
Schema and examples. `.github/workflows/tests.yml` checks them, as these commands do, in a virtual environment of Python:

```bash
pip install --requirement tests/requirements.txt
python3 -m unittest discover --start-directory tests
```

## Parity

The cores share one design, and so do the skeletons: the same concepts, the same modules, the same layout. Only an
idiom or an official tool of a language makes a difference.

- [parity/cores.md](parity/cores.md) and [parity/skeletons.md](parity/skeletons.md) say where each version keeps each
  concept, and why a version differs: `idiom:` for good, `gap:` for a drift to fix.
- `parity/check.py` refuses a file that is in no concept, a file that is missing and an empty cell. The CI of each core
  and skeleton runs it through `.github/workflows/parity.yml`.
- `sh parity/check-all.sh` checks the default branch of the eight repositories.

A new module or folder starts here: add its line with a `gap:` for each version that does not have it yet, then open
the pull request of the version. Remove the `gap:` once the version has it.

The table compares the files, not the behaviour nor the public API: those are left to the review.
