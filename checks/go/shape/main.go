// Command shape refuses the Go functions that are too long, too deep, or that have too many parameters.
//
// golangci-lint counts the blank lines and the context as well, cannot tell a function that creates a value, and does
// not see that a range or a closure is one more level.
package main

import (
	"errors"
	"fmt"
	"io/fs"
	"os"
	"strings"
)

func main() {
	if err := run(os.Args[1:]); err != nil {
		fmt.Fprintln(os.Stderr, err)
		os.Exit(1)
	}
}

func run(roots []string) error {
	var faults []string

	for _, root := range roots {
		found, err := inspect(os.DirFS(root))
		if err != nil {
			return err
		}

		faults = append(faults, found...)
	}

	if len(faults) > 0 {
		return errors.New(strings.Join(faults, "\n"))
	}

	return nil
}

func inspect(project fs.FS) ([]string, error) {
	var faults []string

	err := fs.WalkDir(project, ".", func(folder string, entry fs.DirEntry, err error) error {
		if err != nil || !entry.IsDir() {
			return err
		}

		if folder != "." && strings.HasPrefix(entry.Name(), ".") {
			return fs.SkipDir
		}

		found, err := inspectFolder(project, folder)
		faults = append(faults, found...)

		return err
	})

	return faults, err
}
