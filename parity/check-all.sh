#!/bin/sh
# Checks the default branch of every core and every skeleton against the tables: sh parity/check-all.sh
set -eu

tables=$(dirname "$0")
clones=$(mktemp -d)
trap 'rm -rf "$clones"' EXIT
status=0

for language in php go rust node kotlin; do
	for pair in "cores $language-framework" "skeletons $language"; do
		table=${pair% *}
		repository=${pair#* }
		git clone --quiet --depth 1 "https://github.com/orbelhq/$repository" "$clones/$repository"
		python3 "$tables/check.py" "$tables/$table.md" "$repository" "$clones/$repository" || status=1
	done
done

exit "$status"
